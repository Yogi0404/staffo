<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Models\OvertimeRequest;
use App\Models\Payroll;
use App\Models\PayrollPeriod;
use App\Models\SystemNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ApprovalController extends Controller
{
    /**
     * Memastikan hanya Administrator yang dapat mengakses.
     */
    private function authorizeAdministrator(): void
    {
        abort_unless(
            auth()->check() &&
            auth()->user()->role?->slug === 'administrator',
            403,
            'Kamu tidak memiliki izin untuk mengakses halaman ini.'
        );
    }

    /**
     * Dashboard Approval Management.
     */
    public function index(Request $request)
    {
        $this->authorizeAdministrator();

        $pendingLeaveCount = LeaveRequest::where('status', 'pending')->count();

        $pendingOvertimeCount = OvertimeRequest::where('status', 'pending')->count();

        $pendingPayrollCount = PayrollPeriod::where('status', 'processing')->count();

        $totalPending = $pendingLeaveCount
            + $pendingOvertimeCount
            + $pendingPayrollCount;

        $pendingLeaveRequests = LeaveRequest::with([
            'employee',
            'leaveType'
        ])
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        $pendingOvertimeRequests = OvertimeRequest::with('employee')
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        $pendingPayrollPeriods = PayrollPeriod::where('status', 'processing')
            ->latest()
            ->take(5)
            ->get();

        $recentLeaveDecisions = LeaveRequest::with([
            'employee',
            'leaveType'
        ])
            ->whereIn('status', ['approved', 'rejected'])
            ->latest('updated_at')
            ->take(5)
            ->get();

        $recentOvertimeDecisions = OvertimeRequest::with('employee')
            ->whereIn('status', ['approved', 'rejected'])
            ->latest('updated_at')
            ->take(5)
            ->get();

        $recentPayrollPeriods = PayrollPeriod::whereIn(
            'status',
            ['approved', 'paid', 'closed']
        )
            ->latest('updated_at')
            ->take(5)
            ->get();

        return view('administrator.approvals.index', compact(
            'pendingLeaveCount',
            'pendingOvertimeCount',
            'pendingPayrollCount',
            'totalPending',
            'pendingLeaveRequests',
            'pendingOvertimeRequests',
            'pendingPayrollPeriods',
            'recentLeaveDecisions',
            'recentOvertimeDecisions',
            'recentPayrollPeriods'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | LEAVE APPROVAL
    |--------------------------------------------------------------------------
    */

    /**
     * Detail pengajuan cuti.
     */
    public function showLeave(LeaveRequest $leaveRequest)
    {
        $this->authorizeAdministrator();

        $leaveRequest->load([
            'employee.department',
            'employee.position',
            'leaveType'
        ]);

        $leaveBalance = LeaveBalance::where(
            'employee_id',
            $leaveRequest->employee_id
        )
            ->where('leave_type_id', $leaveRequest->leave_type_id)
            ->where('year', $leaveRequest->start_date->format('Y'))
            ->first();

        return view(
            'administrator.approvals.leave-detail',
            compact('leaveRequest', 'leaveBalance')
        );
    }

    /**
     * Proses persetujuan atau penolakan cuti.
     */
    public function decideLeave(
        Request $request,
        LeaveRequest $leaveRequest
    ) {
        $this->authorizeAdministrator();

        $validated = $request->validate([
            'status' => ['required', 'in:approved,rejected'],
            'approval_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($validated, $leaveRequest) {

            $lockedRequest = LeaveRequest::with([
                'employee',
                'leaveType'
            ])
                ->whereKey($leaveRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedRequest->status !== 'pending') {
                throw ValidationException::withMessages([
                    'status' => 'Permintaan cuti ini sudah pernah diproses.',
                ]);
            }

            if ($validated['status'] === 'approved') {

                $leaveType = $lockedRequest->leaveType;

                if ($leaveType && $leaveType->deduct_from_balance) {

                    $year = $lockedRequest->start_date->format('Y');

                    $balance = LeaveBalance::where(
                        'employee_id',
                        $lockedRequest->employee_id
                    )
                        ->where('leave_type_id', $lockedRequest->leave_type_id)
                        ->where('year', $year)
                        ->lockForUpdate()
                        ->first();

                    if (!$balance) {
                        throw ValidationException::withMessages([
                            'status' => 'Saldo cuti karyawan untuk tahun tersebut belum tersedia.',
                        ]);
                    }

                    if (
                        (float) $balance->remaining_days
                        < (float) $lockedRequest->total_days
                    ) {
                        throw ValidationException::withMessages([
                            'status' => 'Saldo cuti karyawan tidak mencukupi.',
                        ]);
                    }

                    $balance->used_days =
                        (float) $balance->used_days
                        + (float) $lockedRequest->total_days;

                    $balance->remaining_days =
                        (float) $balance->remaining_days
                        - (float) $lockedRequest->total_days;

                    $balance->save();
                }
            }

            $lockedRequest->update([
                'status' => $validated['status'],
                'approved_by' => auth()->id(),
                'approved_at' => now(),
                'approval_notes' => $validated['approval_notes'] ?? null,
            ]);

            // Notifikasi kepada karyawan.
            $employee = $lockedRequest->employee;

            if ($employee && $employee->user_id) {

                $isApproved = $validated['status'] === 'approved';

                $leaveTypeName = $lockedRequest->leaveType?->name
                    ?? 'Cuti';

                $startDate = $lockedRequest->start_date->format('d-m-Y');
                $endDate = $lockedRequest->end_date->format('d-m-Y');

                SystemNotification::create([
                    'title' => $isApproved
                        ? 'Pengajuan Cuti Disetujui'
                        : 'Pengajuan Cuti Ditolak',

                    'message' => sprintf(
                        'Pengajuan %s kamu untuk tanggal %s sampai %s telah %s oleh Administrator.',
                        $leaveTypeName,
                        $startDate,
                        $endDate,
                        $isApproved ? 'disetujui' : 'ditolak'
                    ),

                    'type' => $isApproved ? 'success' : 'danger',
                    'target_type' => 'user',
                    'target_role_id' => null,
                    'target_user_id' => $employee->user_id,
                    'created_by' => auth()->id(),
                    'expires_at' => null,
                ]);
            }
        });

        $message = $validated['status'] === 'approved'
            ? 'Permintaan cuti berhasil disetujui.'
            : 'Permintaan cuti berhasil ditolak.';

        return redirect()
            ->route('administrator.approvals.index')
            ->with('success', $message);
    }


    /*
    |--------------------------------------------------------------------------
    | OVERTIME APPROVAL
    |--------------------------------------------------------------------------
    */

    /**
     * Detail pengajuan lembur.
     */
    public function showOvertime(OvertimeRequest $overtimeRequest)
    {
        $this->authorizeAdministrator();

        $overtimeRequest->load([
            'employee.department',
            'employee.position'
        ]);

        return view(
            'administrator.approvals.overtime-detail',
            compact('overtimeRequest')
        );
    }

    /**
     * Proses persetujuan atau penolakan lembur.
     */
    public function decideOvertime(
        Request $request,
        OvertimeRequest $overtimeRequest
    ) {
        $this->authorizeAdministrator();

        $validated = $request->validate([
            'status' => ['required', 'in:approved,rejected'],
            'approval_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($validated, $overtimeRequest) {

            $lockedRequest = OvertimeRequest::with('employee')
                ->whereKey($overtimeRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedRequest->status !== 'pending') {
                throw ValidationException::withMessages([
                    'status' => 'Pengajuan lembur ini sudah pernah diproses.',
                ]);
            }

            $lockedRequest->update([
                'status' => $validated['status'],
                'approved_by' => auth()->id(),
                'approved_at' => now(),
                'approval_notes' => $validated['approval_notes'] ?? null,
            ]);

            // Notifikasi kepada karyawan.
            $employee = $lockedRequest->employee;

            if ($employee && $employee->user_id) {

                $isApproved = $validated['status'] === 'approved';

                $overtimeDate = $lockedRequest->overtime_date->format('d-m-Y');

                $startTime = substr($lockedRequest->start_time, 0, 5);
                $endTime = substr($lockedRequest->end_time, 0, 5);

                $totalMinutes = (int) $lockedRequest->total_minutes;

                $hours = intdiv($totalMinutes, 60);
                $minutes = $totalMinutes % 60;

                $duration = $hours . ' jam';

                if ($minutes > 0) {
                    $duration .= ' ' . $minutes . ' menit';
                }

                SystemNotification::create([
                    'title' => $isApproved
                        ? 'Pengajuan Lembur Disetujui'
                        : 'Pengajuan Lembur Ditolak',

                    'message' => sprintf(
                        'Pengajuan lembur kamu pada tanggal %s pukul %s - %s dengan durasi %s telah %s oleh Administrator.',
                        $overtimeDate,
                        $startTime,
                        $endTime,
                        $duration,
                        $isApproved ? 'disetujui' : 'ditolak'
                    ),

                    'type' => $isApproved ? 'success' : 'danger',
                    'target_type' => 'user',
                    'target_role_id' => null,
                    'target_user_id' => $employee->user_id,
                    'created_by' => auth()->id(),
                    'expires_at' => null,
                ]);
            }
        });

        $message = $validated['status'] === 'approved'
            ? 'Pengajuan lembur berhasil disetujui.'
            : 'Pengajuan lembur berhasil ditolak.';

        return redirect()
            ->route('administrator.approvals.index')
            ->with('success', $message);
    }


    /*
    |--------------------------------------------------------------------------
    | PAYROLL APPROVAL
    |--------------------------------------------------------------------------
    */

    /**
     * Menampilkan detail periode payroll.
     */
    public function showPayroll(PayrollPeriod $payrollPeriod)
    {
        $this->authorizeAdministrator();

        $payrolls = Payroll::with([
            'employee.department',
            'employee.position'
        ])
            ->where('payroll_period_id', $payrollPeriod->id)
            ->orderBy('id')
            ->get();

        $payrollSummary = [
            'total_employees' => $payrolls->count(),
            'total_basic_salary' => $payrolls->sum('basic_salary'),
            'total_earnings' => $payrolls->sum('total_earnings'),
            'total_deductions' => $payrolls->sum('total_deductions'),
            'total_gross_salary' => $payrolls->sum('gross_salary'),
            'total_net_salary' => $payrolls->sum('net_salary'),
        ];

        return view(
            'administrator.approvals.payroll-detail',
            compact('payrollPeriod', 'payrolls', 'payrollSummary')
        );
    }

    /**
     * Proses persetujuan atau pengembalian payroll ke draft.
     */
    public function decidePayroll(
        Request $request,
        PayrollPeriod $payrollPeriod
    ) {
        $this->authorizeAdministrator();

        $validated = $request->validate([
            'decision' => ['required', 'in:approved,draft'],
            'approval_notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'decision.required' => 'Keputusan payroll wajib dipilih.',
            'decision.in' => 'Keputusan payroll tidak valid.',
            'approval_notes.max' => 'Catatan maksimal 1.000 karakter.',
        ]);

        DB::transaction(function () use ($validated, $payrollPeriod) {

            $lockedPeriod = PayrollPeriod::whereKey($payrollPeriod->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedPeriod->status !== 'processing') {
                throw ValidationException::withMessages([
                    'decision' => 'Periode payroll ini sudah tidak menunggu persetujuan.',
                ]);
            }

            $payrollQuery = Payroll::where(
                'payroll_period_id',
                $lockedPeriod->id
            );

            $totalPayroll = (clone $payrollQuery)->count();

            if ($totalPayroll === 0) {
                throw ValidationException::withMessages([
                    'decision' => 'Belum ada data payroll pada periode ini.',
                ]);
            }

            if ($validated['decision'] === 'approved') {

                $calculatedPayroll = (clone $payrollQuery)
                    ->where('status', 'calculated')
                    ->count();

                if ($calculatedPayroll !== $totalPayroll) {
                    throw ValidationException::withMessages([
                        'decision' => 'Semua data payroll harus berstatus calculated sebelum periode dapat disetujui.',
                    ]);
                }

                // Ambil payroll beserta data karyawan.
                $payrolls = (clone $payrollQuery)
                    ->with('employee')
                    ->get();

                // Update seluruh payroll menjadi approved.
                $payrollQuery->where('status', 'calculated')
                    ->update([
                        'status' => 'approved',
                    ]);

                $lockedPeriod->update([
                    'status' => 'approved',
                    'approved_by' => auth()->id(),
                    'approved_at' => now(),
                    'notes' => $validated['approval_notes'] ?? $lockedPeriod->notes,
                ]);

                /*
                 * Kirim notifikasi kepada setiap karyawan.
                 */
                $notifiedUserIds = [];

                foreach ($payrolls as $payroll) {

                    $employee = $payroll->employee;

                    // Lewati jika employee atau akun login tidak ditemukan.
                    if (!$employee || !$employee->user_id) {
                        continue;
                    }

                    // Hindari notifikasi ganda untuk akun yang sama.
                    if (in_array(
                        $employee->user_id,
                        $notifiedUserIds
                    )) {
                        continue;
                    }

                    $notifiedUserIds[] = $employee->user_id;

                    $periodName = $lockedPeriod->name;

                    $startDate = $lockedPeriod->start_date->format('d-m-Y');
                    $endDate = $lockedPeriod->end_date->format('d-m-Y');

                    $paymentDate = $lockedPeriod->payment_date
                        ? $lockedPeriod->payment_date->format('d-m-Y')
                        : null;

                    $message = sprintf(
                        'Payroll kamu untuk periode %s (%s sampai %s) telah disetujui oleh Administrator.',
                        $periodName,
                        $startDate,
                        $endDate
                    );

                    if ($paymentDate) {
                        $message .= ' Jadwal pembayaran: ' . $paymentDate . '.';
                    }

                    SystemNotification::create([
                        'title' => 'Payroll Berhasil Disetujui',
                        'message' => $message,
                        'type' => 'success',
                        'target_type' => 'user',
                        'target_role_id' => null,
                        'target_user_id' => $employee->user_id,
                        'created_by' => auth()->id(),
                        'expires_at' => null,
                    ]);
                }

            } else {

                // Kembalikan periode payroll ke draft.
                $lockedPeriod->update([
                    'status' => 'draft',
                    'approved_by' => null,
                    'approved_at' => null,
                    'notes' => $validated['approval_notes'] ?? $lockedPeriod->notes,
                ]);

            }
        });

        $message = $validated['decision'] === 'approved'
            ? 'Periode payroll berhasil disetujui.'
            : 'Periode payroll berhasil dikembalikan ke draft untuk diperbaiki.';

        return redirect()
            ->route('administrator.approvals.index')
            ->with('success', $message);
    }
}
