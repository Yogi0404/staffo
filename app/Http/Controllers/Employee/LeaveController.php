<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class LeaveController extends Controller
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
     * Halaman utama Leave Management.
     */
    public function index()
    {
        $employee = $this->getEmployee();

        $year = now()->year;

        $leaveBalances = LeaveBalance::with('leaveType')
            ->where('employee_id', $employee->id)
            ->where('year', $year)
            ->get();

        $leaveRequests = LeaveRequest::with([
            'leaveType',
            'approver',
        ])
            ->where('employee_id', $employee->id)
            ->latest()
            ->paginate(10);

        $pendingCount = LeaveRequest::where('employee_id', $employee->id)
            ->where('status', 'pending')
            ->count();

        $approvedCount = LeaveRequest::where('employee_id', $employee->id)
            ->where('status', 'approved')
            ->count();

        $rejectedCount = LeaveRequest::where('employee_id', $employee->id)
            ->where('status', 'rejected')
            ->count();

        return view('employee.leaves.index', compact(
            'employee',
            'leaveBalances',
            'leaveRequests',
            'pendingCount',
            'approvedCount',
            'rejectedCount',
            'year'
        ));
    }

    /**
     * Form pengajuan cuti.
     */
    public function create()
    {
        $employee = $this->getEmployee();

        $leaveTypes = LeaveType::where('is_active', true)
            ->orderBy('name')
            ->get();

        $leaveBalances = LeaveBalance::with('leaveType')
            ->where('employee_id', $employee->id)
            ->where('year', now()->year)
            ->get();

        return view('employee.leaves.create', compact(
            'employee',
            'leaveTypes',
            'leaveBalances'
        ));
    }

    /**
     * Menyimpan pengajuan cuti.
     */
    public function store(Request $request)
    {
        $employee = $this->getEmployee();

        $validated = $request->validate([
            'leave_type_id' => [
                'required',
                'exists:leave_types,id',
            ],
            'start_date' => [
                'required',
                'date',
                'after_or_equal:today',
            ],
            'end_date' => [
                'required',
                'date',
                'after_or_equal:start_date',
            ],
            'reason' => [
                'required',
                'string',
                'max:2000',
            ],
            'attachment' => [
                'nullable',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],
        ]);

        $leaveType = LeaveType::where('id', $validated['leave_type_id'])
            ->where('is_active', true)
            ->firstOrFail();

        $startDate = Carbon::parse($validated['start_date']);
        $endDate = Carbon::parse($validated['end_date']);

        // Saat ini pengajuan hanya boleh dalam satu tahun kalender.
        if ($startDate->year !== $endDate->year) {
            throw ValidationException::withMessages([
                'end_date' => 'Pengajuan cuti harus berada dalam tahun kalender yang sama.',
            ]);
        }

        // Lampiran wajib jika jenis cuti mengharuskannya.
        if ($leaveType->requires_attachment && !$request->hasFile('attachment')) {
            throw ValidationException::withMessages([
                'attachment' => 'Lampiran wajib disertakan untuk jenis cuti ini.',
            ]);
        }

        // Perhitungan sementara menggunakan hari kalender.
        $totalDays = $startDate->diffInDays($endDate) + 1;

        // Periksa saldo cuti jika jenis cuti mengurangi saldo.
        if ($leaveType->deduct_from_balance) {
            $balance = LeaveBalance::where('employee_id', $employee->id)
                ->where('leave_type_id', $leaveType->id)
                ->where('year', $startDate->year)
                ->first();

            if (!$balance) {
                throw ValidationException::withMessages([
                    'leave_type_id' => 'Saldo cuti untuk jenis ini belum tersedia. Hubungi HR.',
                ]);
            }

            if ($balance->remaining_days < $totalDays) {
                throw ValidationException::withMessages([
                    'end_date' => 'Saldo cuti tidak mencukupi untuk durasi pengajuan ini.',
                ]);
            }
        }

        // Cegah pengajuan yang tanggalnya bertabrakan.
        $overlappingRequest = LeaveRequest::where('employee_id', $employee->id)
            ->whereIn('status', ['pending', 'approved'])
            ->whereDate('start_date', '<=', $endDate->toDateString())
            ->whereDate('end_date', '>=', $startDate->toDateString())
            ->exists();

        if ($overlappingRequest) {
            throw ValidationException::withMessages([
                'start_date' => 'Tanggal pengajuan bertabrakan dengan pengajuan cuti lain yang masih pending atau sudah disetujui.',
            ]);
        }

        $attachmentPath = null;

        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store(
                'leave-attachments',
                'public'
            );
        }

        try {
            DB::transaction(function () use (
                $employee,
                $leaveType,
                $validated,
                $totalDays,
                $attachmentPath
            ) {
                LeaveRequest::create([
                    'employee_id' => $employee->id,
                    'leave_type_id' => $leaveType->id,
                    'start_date' => $validated['start_date'],
                    'end_date' => $validated['end_date'],
                    'total_days' => $totalDays,
                    'reason' => $validated['reason'],
                    'attachment' => $attachmentPath,
                    'status' => 'pending',
                ]);
            });
        } catch (\Throwable $exception) {
            if ($attachmentPath) {
                Storage::disk('public')->delete($attachmentPath);
            }

            throw $exception;
        }

        return redirect()
            ->route('employee.leaves.index')
            ->with('success', 'Pengajuan cuti berhasil dikirim dan menunggu persetujuan.');
    }

    /**
     * Membatalkan pengajuan cuti yang masih pending.
     */
    public function cancel(LeaveRequest $leaveRequest)
    {
        $employee = $this->getEmployee();

        abort_unless(
            $leaveRequest->employee_id === $employee->id,
            403,
            'Kamu tidak memiliki akses ke pengajuan ini.'
        );

        if ($leaveRequest->status !== 'pending') {
            return back()->with(
                'error',
                'Hanya pengajuan cuti berstatus pending yang dapat dibatalkan.'
            );
        }

        $leaveRequest->update([
            'status' => 'cancelled',
        ]);

        return redirect()
            ->route('employee.leaves.index')
            ->with('success', 'Pengajuan cuti berhasil dibatalkan.');
    }
}
