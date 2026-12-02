<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Models\Payroll;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Pastikan hanya role employee yang dapat mengakses
        abort_unless(
            Auth::user()->role?->slug === 'employee',
            403
        );

        // Ambil profil karyawan dari akun yang sedang login
        $employee = Auth::user()->employee;

        // Nilai default jika akun belum terhubung dengan data karyawan
        $totalAttendanceDays = 0;
        $presentDays = 0;
        $remainingLeaveDays = 0;
        $pendingLeaveRequests = 0;
        $recentAttendances = collect();
        $latestPayroll = null;

        if ($employee) {

            // Rentang tanggal bulan berjalan
            $startOfMonth = now()->startOfMonth();
            $endOfMonth = now()->endOfMonth();

            // Total hari yang memiliki catatan kehadiran bulan ini
            $totalAttendanceDays = Attendance::where(
                'employee_id',
                $employee->id
            )
                ->whereBetween('attendance_date', [
                    $startOfMonth->toDateString(),
                    $endOfMonth->toDateString()
                ])
                ->count();

            // Jumlah hari hadir, termasuk terlambat
            $presentDays = Attendance::where(
                'employee_id',
                $employee->id
            )
                ->whereBetween('attendance_date', [
                    $startOfMonth->toDateString(),
                    $endOfMonth->toDateString()
                ])
                ->whereIn('status', ['present', 'late'])
                ->count();

            // Total sisa cuti pada tahun berjalan
            $remainingLeaveDays = LeaveBalance::where(
                'employee_id',
                $employee->id
            )
                ->where('year', now()->year)
                ->sum('remaining_days');

            // Pengajuan cuti yang masih menunggu
            $pendingLeaveRequests = LeaveRequest::where(
                'employee_id',
                $employee->id
            )
                ->where('status', 'pending')
                ->count();

            // Lima riwayat kehadiran terakhir
            $recentAttendances = Attendance::where(
                'employee_id',
                $employee->id
            )
                ->orderByDesc('attendance_date')
                ->limit(5)
                ->get();

            // Slip gaji terbaru yang sudah disetujui atau dibayar
            $latestPayroll = Payroll::with('payrollPeriod')
                ->where('employee_id', $employee->id)
                ->whereIn('status', ['approved', 'paid'])
                ->whereHas('payrollPeriod', function ($query) {
                    $query->whereIn('status', ['approved', 'paid']);
                })
                ->latest()
                ->first();
        }

        return view('employee.dashboard', compact(
            'employee',
            'totalAttendanceDays',
            'presentDays',
            'remainingLeaveDays',
            'pendingLeaveRequests',
            'recentAttendances',
            'latestPayroll'
        ));
    }
}
