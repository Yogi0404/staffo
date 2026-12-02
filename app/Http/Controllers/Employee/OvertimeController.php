<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\OvertimeRequest;
use App\Models\Role;
use App\Models\SystemNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class OvertimeController extends Controller
{
    /**
     * Mendapatkan data employee berdasarkan akun login.
     */
    private function getEmployee(): Employee
    {
        $employee = auth()->user()->employee;

        abort_unless(
            $employee && $employee->employment_status === 'active',
            403,
            'Data karyawan tidak ditemukan atau tidak aktif.'
        );

        return $employee;
    }

    /**
     * Halaman utama Overtime Management.
     */
    public function index()
    {
        $employee = $this->getEmployee();

        $overtimeRequests = OvertimeRequest::with('approver')
            ->where('employee_id', $employee->id)
            ->latest()
            ->paginate(10);

        $pendingCount = OvertimeRequest::where('employee_id', $employee->id)
            ->where('status', 'pending')
            ->count();

        $approvedCount = OvertimeRequest::where('employee_id', $employee->id)
            ->where('status', 'approved')
            ->count();

        $rejectedCount = OvertimeRequest::where('employee_id', $employee->id)
            ->where('status', 'rejected')
            ->count();

        $totalApprovedMinutes = OvertimeRequest::where(
            'employee_id',
            $employee->id
        )
            ->where('status', 'approved')
            ->sum('total_minutes');

        return view('employee.overtimes.index', compact(
            'employee',
            'overtimeRequests',
            'pendingCount',
            'approvedCount',
            'rejectedCount',
            'totalApprovedMinutes'
        ));
    }

    /**
     * Form pengajuan lembur.
     */
    public function create()
    {
        $employee = $this->getEmployee();

        return view('employee.overtimes.create', compact('employee'));
    }

    /**
     * Menyimpan pengajuan lembur sekaligus mengirim
     * notifikasi kepada seluruh Administrator.
     */
    public function store(Request $request)
    {
        $employee = $this->getEmployee();

        $validated = $request->validate([
            'overtime_date' => [
                'required',
                'date',
                'after_or_equal:today',
            ],
            'start_time' => [
                'required',
                'date_format:H:i',
            ],
            'end_time' => [
                'required',
                'date_format:H:i',
            ],
            'reason' => [
                'required',
                'string',
                'max:2000',
            ],
        ], [
            'overtime_date.required' => 'Tanggal lembur wajib diisi.',
            'overtime_date.after_or_equal' => 'Tanggal lembur tidak boleh sebelum hari ini.',
            'start_time.required' => 'Jam mulai lembur wajib diisi.',
            'end_time.required' => 'Jam selesai lembur wajib diisi.',
            'reason.required' => 'Alasan lembur wajib diisi.',
        ]);

        $startTime = Carbon::createFromFormat(
            'H:i',
            $validated['start_time']
        );

        $endTime = Carbon::createFromFormat(
            'H:i',
            $validated['end_time']
        );

        if ($endTime->lessThanOrEqualTo($startTime)) {
            throw ValidationException::withMessages([
                'end_time' => 'Jam selesai harus lebih besar dari jam mulai.',
            ]);
        }

        $totalMinutes = (int) $startTime->diffInMinutes($endTime);

        // Cegah pengajuan lembur dengan jadwal yang bertabrakan.
        $overlappingRequest = OvertimeRequest::where(
            'employee_id',
            $employee->id
        )
            ->whereDate('overtime_date', $validated['overtime_date'])
            ->whereIn('status', ['pending', 'approved'])
            ->where('start_time', '<', $validated['end_time'])
            ->where('end_time', '>', $validated['start_time'])
            ->exists();

        if ($overlappingRequest) {
            throw ValidationException::withMessages([
                'start_time' => 'Jadwal lembur bertabrakan dengan pengajuan lain yang masih pending atau sudah disetujui.',
            ]);
        }

        DB::transaction(function () use (
            $employee,
            $validated,
            $totalMinutes
        ) {
            // Cari role Administrator.
            $administratorRole = Role::where(
                'slug',
                'administrator'
            )->firstOrFail();

            // Simpan pengajuan lembur.
            $overtimeRequest = OvertimeRequest::create([
                'employee_id' => $employee->id,
                'overtime_date' => $validated['overtime_date'],
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
                'total_minutes' => $totalMinutes,
                'reason' => $validated['reason'],
                'status' => 'pending',
                'approved_by' => null,
                'approved_at' => null,
                'approval_notes' => null,
            ]);

            // Format informasi lembur.
            $formattedDate = Carbon::parse(
                $validated['overtime_date']
            )->format('d-m-Y');

            $hours = intdiv($totalMinutes, 60);
            $minutes = $totalMinutes % 60;

            $duration = $hours . ' jam';

            if ($minutes > 0) {
                $duration .= ' ' . $minutes . ' menit';
            }

            // Buat notifikasi untuk seluruh Administrator.
            SystemNotification::create([
                'title' => 'Pengajuan Lembur Baru',

                'message' => sprintf(
                    '%s mengajukan lembur pada tanggal %s, pukul %s - %s dengan durasi %s. Silakan periksa dan berikan keputusan terhadap pengajuan lembur ini.',
                    $employee->full_name,
                    $formattedDate,
                    $validated['start_time'],
                    $validated['end_time'],
                    $duration
                ),

                'type' => 'info',
                'target_type' => 'role',
                'target_role_id' => $administratorRole->id,
                'target_user_id' => null,
                'created_by' => auth()->id(),
                'expires_at' => null,
            ]);
        });

        return redirect()
            ->route('employee.overtimes.index')
            ->with(
                'success',
                'Pengajuan lembur berhasil dikirim dan notifikasi telah dikirim kepada Administrator.'
            );
    }

    /**
     * Membatalkan pengajuan lembur yang masih pending.
     */
    public function cancel(OvertimeRequest $overtimeRequest)
    {
        $employee = $this->getEmployee();

        abort_unless(
            $overtimeRequest->employee_id === $employee->id,
            403,
            'Kamu tidak memiliki akses ke pengajuan ini.'
        );

        DB::transaction(function () use ($overtimeRequest) {
            $lockedRequest = OvertimeRequest::whereKey(
                $overtimeRequest->id
            )
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedRequest->status !== 'pending') {
                throw ValidationException::withMessages([
                    'status' => 'Hanya pengajuan lembur berstatus pending yang dapat dibatalkan.',
                ]);
            }

            $lockedRequest->update([
                'status' => 'cancelled',
            ]);
        });

        return redirect()
            ->route('employee.overtimes.index')
            ->with('success', 'Pengajuan lembur berhasil dibatalkan.');
    }
}
