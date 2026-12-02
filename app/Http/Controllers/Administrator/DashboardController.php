<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\JobVacancy;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        abort_unless(
            in_array(Auth::user()->role?->slug, [
                'administrator',
                'director',
            ]),
            403
        );

        // Statistik utama
        $totalEmployees = Employee::where(
            'employment_status',
            'active'
        )->count();

        $totalDepartments = Department::where(
            'is_active',
            true
        )->count();

        $presentToday = Attendance::whereDate(
            'attendance_date',
            today()
        )->whereIn('status', ['present', 'late'])->count();

        $pendingRequests = LeaveRequest::where(
            'status',
            'pending'
        )->count();

        $activeVacancies = JobVacancy::where(
            'status',
            'published'
        )->where(function ($query) {
            $query->whereNull('closing_date')
                ->orWhereDate('closing_date', '>=', today());
        })->count();

        // Distribusi karyawan per departemen
        $departments = Department::withCount([
            'employees' => function ($query) {
                $query->where('employment_status', 'active');
            }
        ])
        ->where('is_active', true)
        ->get()
        ->map(function ($department) use ($totalEmployees) {
            $department->percentage = $totalEmployees > 0
                ? round(($department->employees_count / $totalEmployees) * 100)
                : 0;

            return $department;
        });

        // Karyawan terbaru
        $recentEmployees = Employee::with([
            'department',
            'position',
        ])
        ->latest()
        ->limit(5)
        ->get();

        return view('administrator.dashboard', compact(
            'totalEmployees',
            'totalDepartments',
            'presentToday',
            'pendingRequests',
            'activeVacancies',
            'departments',
            'recentEmployees'
        ));
    }
}