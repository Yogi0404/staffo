<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\WorkShift;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;

class ManualAttendanceController extends Controller
{
    private function authorizeAdminOrHr(): void
    {
        $user = auth()->user();

        abort_unless(
            $user && (
                $user->hasRole('administrator') ||
                $user->hasRole('hr')
            ),
            403,
            'Kamu tidak memiliki izin untuk mengakses halaman ini.'
        );
    }

    /**
     * Daftar absensi manual.
     */

    public function index()
    {
        $this->authorizeAdminOrHr();

        $attendances = Attendance::with([
            'employee.department',
        ])
            ->where('notes', 'like', 'Absensi manual:%')
            ->latest('attendance_date')
            ->paginate(10);

        return view(
            'administrator.manual-attendances.index',
            compact('attendances')
        );
    }


    /**
     * Form tambah absensi manual.
     */
    public function create()
    {
        $this->authorizeAdminOrHr();

        $employees = Employee::where('employment_status', 'active')
            ->orderBy('full_name')
            ->get();

        return view(
            'administrator.manual-attendances.create',
            compact('employees')
        );
    }

    /**
     * Simpan absensi manual.
     */
    public function store(Request $request)
    {
        $this->authorizeAdminOrHr();

        $validated = $request->validate([
            'employee_id' => [
                'required',
                'exists:employees,id',
            ],
            'attendance_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
            'check_in' => [
                'required',
                'date_format:H:i',
            ],
            'check_out' => [
                'required',
                'date_format:H:i',
                'after:check_in',
            ],
            'manual_reason' => [
                'required',
                'string',
                'max:1000',
            ],
        ], [
            'employee_id.required' => 'Karyawan wajib dipilih.',
            'employee_id.exists' => 'Karyawan tidak ditemukan.',
            'attendance_date.required' => 'Tanggal absensi wajib diisi.',
            'attendance_date.before_or_equal' => 'Tanggal absensi tidak boleh di masa depan.',
            'check_in.required' => 'Jam masuk wajib diisi.',
            'check_out.required' => 'Jam pulang wajib diisi.',
            'check_out.after' => 'Jam pulang harus setelah jam masuk.',
            'manual_reason.required' => 'Alasan absensi manual wajib diisi.',
        ]);

        $employee = Employee::where('id', $validated['employee_id'])
            ->where('employment_status', 'active')
            ->first();

        if (!$employee) {
            throw ValidationException::withMessages([
                'employee_id' => 'Karyawan tidak aktif atau tidak ditemukan.',
            ]);
        }

        $existingAttendance = Attendance::where(
            'employee_id',
            $employee->id
        )
            ->whereDate('attendance_date', $validated['attendance_date'])
            ->exists();

        if ($existingAttendance) {
            throw ValidationException::withMessages([
                'employee_id' => 'Karyawan sudah memiliki catatan absensi pada tanggal tersebut.',
            ]);
        }

        $workSchedule = WorkShift::where('code', 'REGULER')
            ->where('is_active', true)
            ->first();

        if (!$workSchedule) {
            throw ValidationException::withMessages([
                'attendance_date' => 'Konfigurasi jam kerja reguler belum tersedia.',
            ]);
        }

        $date = $validated['attendance_date'];

        $checkIn = Carbon::createFromFormat(
            'Y-m-d H:i',
            $date . ' ' . $validated['check_in'],
            config('app.timezone')
        );

        $checkOut = Carbon::createFromFormat(
            'Y-m-d H:i',
            $date . ' ' . $validated['check_out'],
            config('app.timezone')
        );

        $startTime = Carbon::parse(
            $date . ' ' . $workSchedule->start_time,
            config('app.timezone')
        );

        $lateLimit = $startTime->copy()
            ->addMinutes($workSchedule->late_tolerance);

        $status = $checkIn->gt($lateLimit)
            ? 'late'
            : 'present';

        $elapsedMinutes = (int) $checkIn->diffInMinutes($checkOut);

        $workDuration = max(
            0,
            $elapsedMinutes - $workSchedule->break_duration
        );

        DB::transaction(function () use (
            $employee,
            $date,
            $checkIn,
            $checkOut,
            $status,
            $workDuration,
            $validated
        ) {
            Attendance::create([
                'employee_id' => $employee->id,
                'employee_schedule_id' => null,
                'attendance_date' => $date,
                'check_in' => $checkIn,
                'check_out' => $checkOut,
                'work_duration' => $workDuration,
                'status' => $status,
                'notes' => 'Absensi manual: ' . $validated['manual_reason'],
            ]);
        });

        return redirect()
            ->route('administrator.manual-attendances.index')
            ->with('success', 'Absensi manual berhasil ditambahkan.');
    }
}
