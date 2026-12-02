<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\LeaveBalance;
use App\Models\LeaveType;

class LeaveBalanceAllocator
{
    /**
     * Membuat alokasi saldo cuti untuk satu karyawan.
     */
    public function allocateForEmployee(
        Employee $employee,
        ?int $year = null
    ): int {
        $year ??= now()->year;

        // Hanya karyawan aktif yang mendapatkan alokasi.
        if ($employee->employment_status !== 'active') {
            return 0;
        }

        // Ambil jenis cuti aktif yang menggunakan saldo
        // dan memiliki jatah default.
        $leaveTypes = LeaveType::query()
            ->where('is_active', true)
            ->where('deduct_from_balance', true)
            ->whereNotNull('default_days')
            ->get();

        $createdCount = 0;

        foreach ($leaveTypes as $leaveType) {

            // Buat saldo hanya jika belum tersedia.
            $balance = LeaveBalance::firstOrCreate(
                [
                    'employee_id' => $employee->id,
                    'leave_type_id' => $leaveType->id,
                    'year' => $year,
                ],
                [
                    'allocated_days' => $leaveType->default_days,
                    'used_days' => 0,
                    'remaining_days' => $leaveType->default_days,
                ]
            );

            if ($balance->wasRecentlyCreated) {
                $createdCount++;
            }
        }

        return $createdCount;
    }
}
