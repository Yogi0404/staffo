<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\OfficeLocation;
use App\Models\WorkShift;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class AttendanceController extends Controller
{
    private function getEmployee(): Employee
    {
        $employee = auth()->user()?->employee;

        abort_unless(
            $employee && $employee->employment_status === 'active',
            403,
            'Akun kamu belum terhubung dengan data karyawan aktif.'
        );

        return $employee;
    }

    private function getOfficeLocation(): OfficeLocation
    {
        $officeLocation = OfficeLocation::where('is_active', true)->first();

        abort_unless(
            $officeLocation,
            422,
            'Lokasi kantor belum diatur atau sedang tidak aktif.'
        );

        return $officeLocation;
    }

    private function getRegularSchedule(): WorkShift
    {
        $schedule = WorkShift::where('code', 'REGULER')
            ->where('is_active', true)
            ->first();

        abort_unless(
            $schedule,
            422,
            'Konfigurasi jam kerja reguler belum tersedia.'
        );

        return $schedule;
    }

    private function calculateDistance(
        float $latitude1,
        float $longitude1,
        float $latitude2,
        float $longitude2
    ): float {
        $earthRadius = 6371000;

        $latitudeDifference = deg2rad($latitude2 - $latitude1);
        $longitudeDifference = deg2rad($longitude2 - $longitude1);

        $a = sin($latitudeDifference / 2) ** 2
            + cos(deg2rad($latitude1))
            * cos(deg2rad($latitude2))
            * sin($longitudeDifference / 2) ** 2;

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    private function validateAttendanceRequest(Request $request): array
    {
        return $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'accuracy' => ['required', 'numeric', 'min:0', 'max:200'],
            'photo' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:3072',
            ],
        ], [
            'latitude.required' => 'Lokasi GPS belum berhasil didapatkan.',
            'longitude.required' => 'Lokasi GPS belum berhasil didapatkan.',
            'accuracy.max' => 'Akurasi GPS maksimal adalah 200 meter.',
            'photo.required' => 'Foto selfie wajib diambil.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 3 MB.',
        ]);
    }

    private function validateOfficeDistance(
        float $latitude,
        float $longitude,
        OfficeLocation $officeLocation
    ): void {
        $officeLatitude = (float) $officeLocation->latitude;
        $officeLongitude = (float) $officeLocation->longitude;
        $radius = (int) $officeLocation->radius_meters;

        $latitudeDifference = deg2rad($officeLatitude - $latitude);
        $longitudeDifference = deg2rad($officeLongitude - $longitude);

        $a = sin($latitudeDifference / 2) ** 2
            + cos(deg2rad($latitude))
            * cos(deg2rad($officeLatitude))
            * sin($longitudeDifference / 2) ** 2;

        $a = min(1, max(0, $a));

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        $distance = 6371000 * $c;

        Log::info('ATTENDANCE GPS DEBUG', [
            'office_id' => $officeLocation->id,
            'employee_latitude' => $latitude,
            'employee_longitude' => $longitude,
            'office_latitude' => $officeLatitude,
            'office_longitude' => $officeLongitude,
            'calculated_distance_meters' => round($distance, 2),
            'office_radius_meters' => $radius,
            'is_inside_office_radius' => $distance <= $radius,
        ]);

        if ($distance > $radius) {
            throw ValidationException::withMessages([
                'location' => sprintf(
                    'Kamu berada di luar area kantor. Jarak %.0f meter, sedangkan radius kantor %d meter.',
                    $distance,
                    $radius
                ),
            ]);
        }
    }

    /**
     * Halaman utama absensi.
     */
    public function index()
    {
        $employee = $this->getEmployee();

        $today = now()->toDateString();

        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('attendance_date', $today)
            ->first();

        $recentAttendances = Attendance::where('employee_id', $employee->id)
            ->latest('attendance_date')
            ->take(5)
            ->get();

        $officeLocation = OfficeLocation::where('is_active', true)->first();

        $workSchedule = WorkShift::where('code', 'REGULER')
            ->where('is_active', true)
            ->first();

        return view('employee.attendances.index', compact(
            'employee',
            'attendance',
            'recentAttendances',
            'officeLocation',
            'workSchedule'
        ));
    }

    /**
     * Halaman seluruh riwayat absensi.
     */
    public function history(Request $request)
    {
        $employee = $this->getEmployee();

        $query = Attendance::where('employee_id', $employee->id)
            ->orderByDesc('attendance_date');

        if ($request->filled('start_date')) {
            $query->whereDate('attendance_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('attendance_date', '<=', $request->end_date);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $attendances = $query->paginate(15)->withQueryString();

        return view('employee.attendances.history', compact(
            'employee',
            'attendances'
        ));
    }

    /**
     * Detail satu riwayat absensi.
     */
    public function historyDetail($attendance)
    {
        $employee = $this->getEmployee();

        $attendance = Attendance::where('employee_id', $employee->id)
            ->findOrFail($attendance);

        return view('employee.attendances.history-detail', compact(
            'employee',
            'attendance'
        ));
    }

    /**
     * Export CSV yang dapat dibuka menggunakan Microsoft Excel.
     */
    public function exportHistory(Request $request)
    {
        $employee = $this->getEmployee();

        $query = Attendance::where('employee_id', $employee->id)
            ->orderByDesc('attendance_date');

        if ($request->filled('start_date')) {
            $query->whereDate('attendance_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('attendance_date', '<=', $request->end_date);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $attendances = $query->get();

        $filename = 'riwayat-absensi-' . now()->format('YmdHis') . '.csv';

        return response()->streamDownload(function () use (
            $attendances,
            $employee
        ) {
            $output = fopen('php://output', 'w');

            // BOM agar karakter UTF-8 terbaca baik oleh Excel.
            fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($output, [
                'Kode Karyawan',
                'Nama Karyawan',
                'Tanggal',
                'Check In',
                'Check Out',
                'Durasi (Menit)',
                'Status',
                'Latitude Check In',
                'Longitude Check In',
                'Latitude Check Out',
                'Longitude Check Out',
            ], ';');

            foreach ($attendances as $item) {
                fputcsv($output, [
                    $employee->employee_code,
                    $employee->full_name,
                    $item->attendance_date?->format('d-m-Y'),
                    $item->check_in?->format('H:i:s') ?? '-',
                    $item->check_out?->format('H:i:s') ?? '-',
                    $item->work_duration ?? '-',
                    ucfirst($item->status),
                    $item->check_in_latitude ?? '-',
                    $item->check_in_longitude ?? '-',
                    $item->check_out_latitude ?? '-',
                    $item->check_out_longitude ?? '-',
                ], ';');
            }

            fclose($output);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Tampilan laporan untuk dicetak atau disimpan sebagai PDF.
     */
    public function exportHistoryPdf(Request $request)
    {
        $employee = $this->getEmployee();

        $query = Attendance::where('employee_id', $employee->id)
            ->orderByDesc('attendance_date');

        if ($request->filled('start_date')) {
            $query->whereDate('attendance_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('attendance_date', '<=', $request->end_date);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $attendances = $query->get();

        return view('employee.attendances.history-pdf', compact(
            'employee',
            'attendances'
        ));
    }

    /**
     * Proses check-in.
     */
    public function checkIn(Request $request)
    {
        $employee = $this->getEmployee();

        $today = now()->toDateString();

        $existingAttendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('attendance_date', $today)
            ->first();

        if ($existingAttendance) {
            return back()->withErrors([
                'attendance' => 'Kamu sudah melakukan absensi hari ini.',
            ]);
        }

        $validated = $this->validateAttendanceRequest($request);

        $officeLocation = $this->getOfficeLocation();

        $this->validateOfficeDistance(
            (float) $validated['latitude'],
            (float) $validated['longitude'],
            $officeLocation
        );

        $workSchedule = $this->getRegularSchedule();

        $now = now();

        $startTime = Carbon::parse(
            $today . ' ' . $workSchedule->start_time,
            config('app.timezone')
        );

        $lateLimit = $startTime->copy()
            ->addMinutes($workSchedule->late_tolerance);

        $status = $now->gt($lateLimit) ? 'late' : 'present';

        $photoPath = $request->file('photo')
            ->store('attendances', 'public');

        try {
            Attendance::create([
                'employee_id' => $employee->id,
                'employee_schedule_id' => null,
                'attendance_date' => $today,
                'check_in' => $now,
                'check_in_latitude' => $validated['latitude'],
                'check_in_longitude' => $validated['longitude'],
                'check_in_photo' => $photoPath,
                'status' => $status,
            ]);
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($photoPath);
            throw $e;
        }

        return redirect()
            ->route('employee.attendances.index')
            ->with(
                'success',
                $status === 'late'
                    ? 'Check-in berhasil. Kamu tercatat terlambat.'
                    : 'Check-in berhasil. Selamat bekerja!'
            );
    }

    /**
     * Proses check-out.
     */
    public function checkOut(Request $request)
    {
        $employee = $this->getEmployee();

        $today = now()->toDateString();

        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('attendance_date', $today)
            ->first();

        if (!$attendance) {
            return back()->withErrors([
                'attendance' => 'Kamu belum melakukan check-in hari ini.',
            ]);
        }

        if ($attendance->check_out) {
            return back()->withErrors([
                'attendance' => 'Kamu sudah melakukan check-out hari ini.',
            ]);
        }

        $workSchedule = $this->getRegularSchedule();

        $now = now();

        $checkoutAllowedAt = Carbon::parse(
            $today . ' ' . $workSchedule->end_time,
            config('app.timezone')
        );

        if ($now->lt($checkoutAllowedAt)) {
            throw ValidationException::withMessages([
                'attendance' => sprintf(
                    'Check-out belum diperbolehkan. Jam pulang perusahaan adalah pukul %s.',
                    $checkoutAllowedAt->format('H:i')
                ),
            ]);
        }

        $validated = $this->validateAttendanceRequest($request);

        $officeLocation = $this->getOfficeLocation();

        $this->validateOfficeDistance(
            (float) $validated['latitude'],
            (float) $validated['longitude'],
            $officeLocation
        );

        $workDuration = (int) $attendance->check_in->diffInMinutes($now);

        $photoPath = $request->file('photo')
            ->store('attendances', 'public');

        try {
            $attendance->update([
                'check_out' => $now,
                'check_out_latitude' => $validated['latitude'],
                'check_out_longitude' => $validated['longitude'],
                'check_out_photo' => $photoPath,
                'work_duration' => $workDuration,
            ]);
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($photoPath);
            throw $e;
        }

        return redirect()
            ->route('employee.attendances.index')
            ->with(
                'success',
                'Check-out berhasil. Terima kasih atas pekerjaan hari ini!'
            );
    }
}
