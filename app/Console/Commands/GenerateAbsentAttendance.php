<?php

namespace App\Console\Commands;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\LeaveRequest;
use Carbon\Carbon;
use Illuminate\Console\Command;

class GenerateAbsentAttendance extends Command
{
    protected $signature = 'attendance:generate-absent
                            {--force : Jalankan tanpa menunggu pukul 17.01 WIB}';

    protected $description = 'Generate otomatis status absent untuk karyawan yang tidak melakukan check-in';

    public function handle(): int
    {
        // Gunakan zona waktu Indonesia
        $now = Carbon::now('Asia/Jakarta');
        $today = $now->toDateString();

        $this->info('Memulai proses Auto Absent NEXHRIS...');
        $this->info("Tanggal: {$today}");
        $this->info('Waktu: ' . $now->format('H:i:s') . ' WIB');

        // Jangan proses hari Sabtu dan Minggu
        if ($now->isWeekend()) {
            $this->info('Hari ini merupakan hari libur akhir pekan.');

            return self::SUCCESS;
        }

        // Proses normal hanya boleh berjalan mulai 17.01 WIB
        $deadline = Carbon::parse(
            $today . ' 17:01:00',
            'Asia/Jakarta'
        );

        if (!$this->option('force') && $now->lt($deadline)) {
            $this->warn(
                'Auto Absent belum dijalankan. Proses dimulai pukul 17.01 WIB.'
            );

            return self::SUCCESS;
        }

        // Ambil karyawan yang sedang menjalani cuti dan sudah disetujui
        $employeesOnLeave = LeaveRequest::query()
            ->where('status', 'approved')
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->pluck('employee_id');

        // Ambil karyawan aktif yang sudah mulai bekerja
        $employees = Employee::query()
            ->where('employment_status', 'active')
            ->whereDate('hire_date', '<=', $today)
            ->whereNotIn('id', $employeesOnLeave)
            ->orderBy('id');

        $created = 0;
        $skipped = 0;

        $employees->chunkById(100, function ($employeeBatch) use (
            $today,
            &$created,
            &$skipped
        ) {
            foreach ($employeeBatch as $employee) {

                // Periksa apakah sudah memiliki catatan absensi hari ini
                $attendanceExists = Attendance::query()
                    ->where('employee_id', $employee->id)
                    ->whereDate('attendance_date', $today)
                    ->exists();

                if ($attendanceExists) {
                    $skipped++;

                    continue;
                }

                // Buat catatan absent otomatis
                Attendance::firstOrCreate(
                    [
                        'employee_id' => $employee->id,
                        'attendance_date' => $today,
                    ],
                    [
                        'employee_schedule_id' => null,
                        'check_in' => null,
                        'check_out' => null,
                        'work_duration' => null,
                        'status' => 'absent',
                        'notes' => 'Absent otomatis: karyawan tidak melakukan check-in sampai batas waktu 17.00 WIB.',
                    ]
                );

                $created++;

                $this->line(
                    "Absent dibuat: {$employee->full_name} ({$employee->employee_code})"
                );
            }
        });

        $this->newLine();

        $this->info('========== AUTO ABSENT SELESAI ==========');
        $this->info("Tanggal: {$today}");
        $this->info("Absent dibuat: {$created}");
        $this->info("Data dilewati: {$skipped}");

        return self::SUCCESS;
    }
}
