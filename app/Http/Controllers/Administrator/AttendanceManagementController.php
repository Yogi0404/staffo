<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AttendanceManagementController extends Controller
{
    /**
     * Pilihan jumlah data per halaman yang diizinkan.
     */
    private const PER_PAGE_OPTIONS = [5, 10, 25, 50];

    private function authorizeAdministrator(): void
    {
        abort_unless(
            auth()->user()->hasRole('administrator'),
            403,
            'Kamu tidak memiliki izin untuk mengakses halaman ini.'
        );
    }

    public function index(Request $request)
    {
        $this->authorizeAdministrator();

        $search = $request->input('search');
        $status = $request->input('status');

        // Validasi tanggal pencarian.
        try {
            $selectedDate = Carbon::parse($request->input('date', now()->toDateString()))
                ->toDateString();
        } catch (\Throwable $e) {
            $selectedDate = now()->toDateString();
        }

        // Tanggal yang dikirim ke view selalu tanggal yang valid.
        $date = $selectedDate;

        // Jumlah data per halaman (5 / 10 / 25 / 50), default 10.
        $perPage = (int) $request->input('per_page', 10);

        if (! in_array($perPage, self::PER_PAGE_OPTIONS, true)) {
            $perPage = 10;
        }

        // Query utama untuk daftar kehadiran.
        $attendanceQuery = Attendance::with([
            'employee.department',
            'employee.position',
        ])
            ->whereDate('attendance_date', $selectedDate)
            ->whereHas('employee', function ($query) {
                $query->where('employment_status', 'active');
            })
            ->when($search, function ($query) use ($search) {
                $query->whereHas('employee', function ($employeeQuery) use ($search) {
                    $employeeQuery->where('full_name', 'like', "%{$search}%")
                        ->orWhere('employee_code', 'like', "%{$search}%");
                });
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            });

        $attendances = $attendanceQuery
            ->latest('check_in')
            ->paginate($perPage)
            ->withQueryString();

        // Total karyawan aktif.
        $totalEmployees = Employee::where('employment_status', 'active')
            ->count();

        // Query statistik hanya menghitung absensi karyawan aktif.
        $attendanceStatistics = Attendance::whereDate(
            'attendance_date',
            $selectedDate
        )
            ->whereHas('employee', function ($query) {
                $query->where('employment_status', 'active');
            });

        $totalPresent = (clone $attendanceStatistics)
            ->where('status', 'present')
            ->count();

        $totalLate = (clone $attendanceStatistics)
            ->where('status', 'late')
            ->count();

        $totalIncomplete = (clone $attendanceStatistics)
            ->where('status', 'incomplete')
            ->count();

        // Karyawan yang tercatat berstatus "absent" pada tanggal terpilih.
        $totalAbsentRecorded = (clone $attendanceStatistics)
            ->where('status', 'absent')
            ->count();

        // Jumlah karyawan aktif yang sudah memiliki catatan absensi.
        $totalRecorded = (clone $attendanceStatistics)
            ->distinct('employee_id')
            ->count('employee_id');

        // Hari kerja reguler: Senin sampai Jumat.
        $isWorkingDay = Carbon::parse($selectedDate)->isWeekday();

        // Karyawan aktif yang belum memiliki catatan absensi.
        $totalAbsent = $isWorkingDay
            ? max(0, $totalEmployees - $totalRecorded)
            : 0;

        return view('administrator.attendances.index', compact(
            'attendances',
            'date',
            'search',
            'status',
            'totalEmployees',
            'totalPresent',
            'totalLate',
            'totalIncomplete',
            'totalAbsentRecorded',
            'totalAbsent',
            'isWorkingDay'
        ));
    }
}