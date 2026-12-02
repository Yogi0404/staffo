<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\OvertimeRequest;
use App\Models\JobVacancy;
use App\Models\EmploymentContract;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Validasi role
        abort_unless(
            in_array(Auth::user()->role?->slug, ['hr', 'manager']),
            403
        );

        // Total karyawan aktif
        $totalEmployees = Employee::where(
            'employment_status',
            'active'
        )->count();

        // Total kehadiran hari ini
        $presentToday = Attendance::whereDate(
            'attendance_date',
            today()
        )
            ->whereIn('status', ['present', 'late'])
            ->count();

        // Pengajuan cuti menunggu persetujuan
        $pendingLeaveRequests = LeaveRequest::where(
            'status',
            'pending'
        )->count();

        // Pengajuan lembur menunggu persetujuan
        $pendingOvertimeRequests = OvertimeRequest::where(
            'status',
            'pending'
        )->count();

        // Lowongan pekerjaan aktif
        $activeVacancies = JobVacancy::where(
            'status',
            'published'
        )
            ->where(function ($query) {
                $query->whereNull('closing_date')
                    ->orWhereDate('closing_date', '>=', today());
            })
            ->count();

        // Kontrak yang akan berakhir dalam 30 hari
        $expiringContracts = EmploymentContract::where(
            'status',
            'active'
        )
            ->whereNotNull('end_date')
            ->whereBetween('end_date', [
                today(),
                today()->copy()->addDays(30)
            ])
            ->count();

        // Lima pengajuan cuti terbaru
        $latestLeaveRequests = LeaveRequest::with([
            'employee',
            'leaveType'
        ])
            ->latest()
            ->limit(5)
            ->get();

        // Lima pengajuan lembur terbaru
        $latestOvertimeRequests = OvertimeRequest::with([
            'employee'
        ])
            ->latest()
            ->limit(5)
            ->get();

        // Lima kontrak yang akan segera berakhir
        $latestExpiringContracts = EmploymentContract::with([
            'employee'
        ])
            ->where('status', 'active')
            ->whereNotNull('end_date')
            ->whereBetween('end_date', [
                today(),
                today()->copy()->addDays(30)
            ])
            ->orderBy('end_date')
            ->limit(5)
            ->get();

        return view('hr.dashboard', compact(
            'totalEmployees',
            'presentToday',
            'pendingLeaveRequests',
            'pendingOvertimeRequests',
            'activeVacancies',
            'expiringContracts',
            'latestLeaveRequests',
            'latestOvertimeRequests',
            'latestExpiringContracts'
        ));
    }
}
