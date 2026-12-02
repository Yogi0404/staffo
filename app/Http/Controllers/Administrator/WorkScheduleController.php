<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use App\Models\WorkShift;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WorkScheduleController extends Controller
{
    private function authorizeAdministrator(): void
    {
        abort_unless(
            auth()->user()->hasRole('administrator'),
            403,
            'Kamu tidak memiliki izin untuk mengakses halaman ini.'
        );
    }

    public function index()
    {
        $this->authorizeAdministrator();

        // Ambil satu konfigurasi jam kerja reguler.
        $workSchedule = WorkShift::firstOrCreate(
            ['code' => 'REGULER'],
            [
                'name' => 'Jam Kerja Reguler',
                'start_time' => '08:00:00',
                'end_time' => '17:00:00',
                'break_duration' => 60,
                'late_tolerance' => 10,
                'is_overnight' => false,
                'is_active' => true,
            ]
        );

        return view(
            'administrator.work-schedules.index',
            compact('workSchedule')
        );
    }

    public function update(Request $request)
    {
        $this->authorizeAdministrator();

        $validated = $request->validate([
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'break_duration' => ['required', 'integer', 'min:0', 'max:180'],
            'late_tolerance' => ['required', 'integer', 'min:0', 'max:120'],
        ], [
            'start_time.required' => 'Jam masuk wajib diisi.',
            'end_time.required' => 'Jam pulang wajib diisi.',
            'end_time.after' => 'Jam pulang harus setelah jam masuk.',
            'break_duration.max' => 'Durasi istirahat maksimal 180 menit.',
            'late_tolerance.max' => 'Toleransi keterlambatan maksimal 120 menit.',
        ]);

        DB::transaction(function () use ($validated) {
            $workSchedule = WorkShift::firstOrCreate(
                ['code' => 'REGULER'],
                [
                    'name' => 'Jam Kerja Reguler',
                    'start_time' => '08:00:00',
                    'end_time' => '17:00:00',
                    'break_duration' => 60,
                    'late_tolerance' => 10,
                    'is_overnight' => false,
                    'is_active' => true,
                ]
            );

            $workSchedule->update($validated);
        });

        return redirect()
            ->route('administrator.work-schedules.index')
            ->with('success', 'Pengaturan jam kerja berhasil diperbarui.');
    }
}
