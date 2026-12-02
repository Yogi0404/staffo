<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use RuntimeException;

class AttendanceDummySeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            /*
            |--------------------------------------------------------------------------
            | 1. Ambil 30 Karyawan Dummy
            |--------------------------------------------------------------------------
            */

            $employeeCodes = array_map(
                fn ($number) => sprintf('NX-%03d', $number),
                range(1, 30)
            );

            $employees = DB::table('employees')
                ->whereIn('employee_code', $employeeCodes)
                ->whereNotNull('user_id')
                ->orderBy('employee_code')
                ->get();

            if ($employees->count() !== 30) {
                throw new RuntimeException(
                    'Data karyawan dummy belum lengkap. Jalankan EmployeeDummySeeder terlebih dahulu.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 2. Buat Daftar Hari Kerja November 2026
            |--------------------------------------------------------------------------
            */

            $workingDates = [];

            $startDate = Carbon::create(2026, 11, 1);
            $endDate = Carbon::create(2026, 11, 30);

            while ($startDate->lte($endDate)) {

                // Senin sampai Jumat.
                if ($startDate->isWeekday()) {
                    $workingDates[] = $startDate->format('Y-m-d');
                }

                $startDate->addDay();
            }

            /*
            |--------------------------------------------------------------------------
            | 3. Kombinasi Karyawan dan Tanggal
            |--------------------------------------------------------------------------
            */

            $candidates = [];

            foreach ($workingDates as $date) {
                foreach ($employees as $employee) {

                    $candidates[] = [
                        'employee_id' => $employee->id,
                        'employee_code' => $employee->employee_code,
                        'date' => $date,
                    ];
                }
            }

            // Acak secara konsisten.
            mt_srand(202611);
            shuffle($candidates);

            // Ambil tepat 100 kombinasi unik.
            $selected = array_slice($candidates, 0, 100);

            /*
            |--------------------------------------------------------------------------
            | 4. Generate Data Attendance
            |--------------------------------------------------------------------------
            */

            foreach ($selected as $index => $item) {

                $number = $index + 1;

                /*
                |--------------------------------------------------------------------------
                | Variasi Status
                |--------------------------------------------------------------------------
                */

                if ($number % 13 === 0) {
                    $status = 'incomplete';
                } elseif ($number % 4 === 0) {
                    $status = 'late';
                } else {
                    $status = 'present';
                }

                /*
                |--------------------------------------------------------------------------
                | Variasi Jam Check-in
                |--------------------------------------------------------------------------
                */

                if ($status === 'late') {

                    // Terlambat: 08:20 sampai 08:59.
                    $checkInMinute = 20 + ($number % 40);

                    $checkInTime = sprintf(
                        '08:%02d:00',
                        $checkInMinute
                    );

                } else {

                    // Tepat waktu: 07:45 sampai 07:59.
                    $checkInMinute = 45 + ($number % 15);

                    $checkInTime = sprintf(
                        '07:%02d:00',
                        $checkInMinute
                    );
                }

                $checkIn = Carbon::parse(
                    $item['date'] . ' ' . $checkInTime
                );

                /*
                |--------------------------------------------------------------------------
                | Variasi Jam Check-out
                |--------------------------------------------------------------------------
                */

                if ($status === 'incomplete') {

                    // Belum melakukan checkout.
                    $checkOut = null;
                    $workDuration = null;

                } else {

                    // Checkout minimal 17:00 dan maksimal 17:45.
                    $checkOutMinute = $number % 46;

                    $checkOutTime = sprintf(
                        '17:%02d:00',
                        $checkOutMinute
                    );

                    $checkOut = Carbon::parse(
                        $item['date'] . ' ' . $checkOutTime
                    );

                    // Hitung durasi kerja dalam menit.
                    $workDuration = $checkIn->diffInMinutes(
                        $checkOut
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | Catatan Attendance
                |--------------------------------------------------------------------------
                */

                $notes = match ($status) {
                    'late' => 'Dummy attendance - terlambat',
                    'incomplete' => 'Dummy attendance - belum check-out',
                    default => 'Dummy attendance - hadir',
                };

                /*
                |--------------------------------------------------------------------------
                | 5. Simpan Attendance
                |--------------------------------------------------------------------------
                */

                DB::table('attendances')->updateOrInsert(

                    [
                        'employee_id' => $item['employee_id'],
                        'attendance_date' => $item['date'],
                    ],

                    [
                        'employee_schedule_id' => null,

                        'check_in' => $checkIn,
                        'check_out' => $checkOut,

                        // Tidak menggunakan koordinat GPS palsu.
                        'check_in_latitude' => null,
                        'check_in_longitude' => null,
                        'check_out_latitude' => null,
                        'check_out_longitude' => null,

                        // Tidak menggunakan foto palsu.
                        'check_in_photo' => null,
                        'check_out_photo' => null,

                        'work_duration' => $workDuration,

                        'status' => $status,
                        'notes' => $notes,

                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        });

        $this->command?->info(
            'Berhasil membuat/memperbarui 100 data attendance November 2026.'
        );

        $this->command?->info(
            'Jam checkout seluruh data yang lengkap adalah minimal pukul 17:00.'
        );
    }
}
