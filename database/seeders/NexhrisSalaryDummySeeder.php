<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NexhrisSalaryDummySeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            $today = now()->toDateString();

            // =====================================================
            // 1. SALARY COMPONENTS
            // =====================================================

            $components = [
                [
                    'code' => 'GAJI_POKOK',
                    'name' => 'Gaji Pokok',
                    'type' => 'earning',
                    'calculation_type' => 'fixed',
                    'is_taxable' => true,
                    'description' => 'Gaji pokok bulanan karyawan.',
                ],
                [
                    'code' => 'TUNJ_JABATAN',
                    'name' => 'Tunjangan Jabatan',
                    'type' => 'earning',
                    'calculation_type' => 'fixed',
                    'is_taxable' => true,
                    'description' => 'Tunjangan berdasarkan jabatan karyawan.',
                ],
                [
                    'code' => 'TUNJ_TRANSPORT',
                    'name' => 'Tunjangan Transportasi',
                    'type' => 'earning',
                    'calculation_type' => 'fixed',
                    'is_taxable' => true,
                    'description' => 'Tunjangan transportasi bulanan.',
                ],
                [
                    'code' => 'TUNJ_MAKAN',
                    'name' => 'Tunjangan Makan',
                    'type' => 'earning',
                    'calculation_type' => 'fixed',
                    'is_taxable' => true,
                    'description' => 'Tunjangan makan bulanan.',
                ],
                [
                    'code' => 'TUNJ_KOMUNIKASI',
                    'name' => 'Tunjangan Komunikasi',
                    'type' => 'earning',
                    'calculation_type' => 'fixed',
                    'is_taxable' => true,
                    'description' => 'Tunjangan komunikasi dan internet.',
                ],
                [
                    'code' => 'BPJS_KESEHATAN',
                    'name' => 'BPJS Kesehatan',
                    'type' => 'deduction',
                    'calculation_type' => 'fixed',
                    'is_taxable' => false,
                    'description' => 'Simulasi potongan BPJS Kesehatan.',
                ],
                [
                    'code' => 'BPJS_TK',
                    'name' => 'BPJS Ketenagakerjaan',
                    'type' => 'deduction',
                    'calculation_type' => 'fixed',
                    'is_taxable' => false,
                    'description' => 'Simulasi potongan BPJS Ketenagakerjaan.',
                ],
                [
                    'code' => 'PPH21',
                    'name' => 'PPh 21',
                    'type' => 'deduction',
                    'calculation_type' => 'variable',
                    'is_taxable' => false,
                    'description' => 'Potongan pajak simulasi, bukan perhitungan pajak resmi.',
                ],
            ];

            $componentIds = [];

            foreach ($components as $component) {
                DB::table('salary_components')->updateOrInsert(
                    ['code' => $component['code']],
                    [
                        'name' => $component['name'],
                        'type' => $component['type'],
                        'calculation_type' => $component['calculation_type'],
                        'is_taxable' => $component['is_taxable'],
                        'is_active' => true,
                        'description' => $component['description'],
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );

                $componentIds[$component['code']] = DB::table('salary_components')
                    ->where('code', $component['code'])
                    ->value('id');
            }

            // =====================================================
            // 2. PAYROLL PERIOD NOVEMBER 2026
            // =====================================================

            $period = DB::table('payroll_periods')
                ->where('start_date', '2026-11-01')
                ->where('end_date', '2026-11-30')
                ->first();

            if (!$period) {
                $periodId = DB::table('payroll_periods')->insertGetId([
                    'name' => 'Payroll November 2026',
                    'start_date' => '2026-11-01',
                    'end_date' => '2026-11-30',
                    'payment_date' => '2026-11-30',
                    'status' => 'processing',
                    'notes' => 'Data dummy penggajian NEXHRIS November 2026.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                $periodId = $period->id;
            }

            // =====================================================
            // 3. AMBIL KARYAWAN AKTIF
            // =====================================================

            $employees = DB::table('employees')
                ->where('employment_status', 'active')
                ->orderBy('id')
                ->get();

            if ($employees->isEmpty()) {
                $this->command->warn('Tidak ditemukan karyawan aktif.');
                return;
            }

            $createdSettings = 0;
            $createdPayrolls = 0;

            // =====================================================
            // 4. SALARY SETTINGS DAN PAYROLL PER KARYAWAN
            // =====================================================

            foreach ($employees as $employee) {

                // Ambil jabatan dan departemen
                $position = $employee->position_id
                    ? DB::table('positions')
                        ->where('id', $employee->position_id)
                        ->value('name')
                    : null;

                $department = $employee->department_id
                    ? DB::table('departments')
                        ->where('id', $employee->department_id)
                        ->value('name')
                    : null;

                $positionText = strtolower($position ?? '');
                $departmentText = strtolower($department ?? '');

                // ---------------------------------------------
                // Gaji pokok berdasarkan jabatan/departemen
                // ---------------------------------------------

                $basicSalary = 5000000;

                if (
                    str_contains($positionText, 'director') ||
                    str_contains($positionText, 'direktur') ||
                    str_contains($departmentText, 'direksi')
                ) {
                    $basicSalary = 15000000;
                } elseif (
                    str_contains($positionText, 'manager') ||
                    str_contains($positionText, 'manajer')
                ) {
                    $basicSalary = 10000000;
                } elseif (
                    str_contains($positionText, 'supervisor') ||
                    str_contains($positionText, 'supervisor')
                ) {
                    $basicSalary = 7500000;
                } elseif (
                    str_contains($departmentText, 'information technology') ||
                    str_contains($departmentText, 'technology') ||
                    str_contains($departmentText, 'it')
                ) {
                    $basicSalary = 6500000;
                } elseif (
                    str_contains($departmentText, 'operations')
                ) {
                    $basicSalary = 5500000;
                } elseif (
                    str_contains($departmentText, 'marketing')
                ) {
                    $basicSalary = 5500000;
                } elseif (
                    str_contains($departmentText, 'human resource') ||
                    str_contains($departmentText, 'hr')
                ) {
                    $basicSalary = 6000000;
                }

                // Variasi nominal kecil berdasarkan ID
                // supaya data dummy tidak semuanya sama.
                $basicSalary += ($employee->id % 4) * 250000;

                // ---------------------------------------------
                // Tunjangan
                // ---------------------------------------------

                $positionAllowance = $basicSalary >= 10000000
                    ? 2000000
                    : ($basicSalary >= 6500000 ? 1000000 : 500000);

                $transportAllowance = 500000;
                $mealAllowance = 400000;
                $communicationAllowance = 250000;

                // ---------------------------------------------
                // Potongan
                // ---------------------------------------------

                $healthInsurance = 100000;
                $employmentInsurance = 150000;

                // PPh 21 simulasi sederhana.
                // Bukan perhitungan pajak resmi.
                $gross = $basicSalary
                    + $positionAllowance
                    + $transportAllowance
                    + $mealAllowance
                    + $communicationAllowance;

                $tax = $gross >= 10000000
                    ? 250000
                    : ($gross >= 7000000 ? 150000 : 75000);

                $salaryValues = [
                    'GAJI_POKOK' => $basicSalary,
                    'TUNJ_JABATAN' => $positionAllowance,
                    'TUNJ_TRANSPORT' => $transportAllowance,
                    'TUNJ_MAKAN' => $mealAllowance,
                    'TUNJ_KOMUNIKASI' => $communicationAllowance,
                    'BPJS_KESEHATAN' => $healthInsurance,
                    'BPJS_TK' => $employmentInsurance,
                    'PPH21' => $tax,
                ];

                // ---------------------------------------------
                // Simpan Salary Settings
                // ---------------------------------------------

                foreach ($salaryValues as $code => $amount) {

                    $componentId = $componentIds[$code];

                    $existingSetting = DB::table('employee_salary_components')
                        ->where('employee_id', $employee->id)
                        ->where('salary_component_id', $componentId)
                        ->where('effective_date', '2026-11-01')
                        ->first();

                    if ($existingSetting) {
                        DB::table('employee_salary_components')
                            ->where('id', $existingSetting->id)
                            ->update([
                                'amount' => $amount,
                                'is_active' => true,
                                'end_date' => null,
                                'updated_at' => now(),
                            ]);
                    } else {
                        DB::table('employee_salary_components')->insert([
                            'employee_id' => $employee->id,
                            'salary_component_id' => $componentId,
                            'amount' => $amount,
                            'effective_date' => '2026-11-01',
                            'end_date' => null,
                            'is_active' => true,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);

                        $createdSettings++;
                    }
                }

                // ---------------------------------------------
                // Cek apakah payroll sudah ada
                // ---------------------------------------------

                $existingPayroll = DB::table('payrolls')
                    ->where('payroll_period_id', $periodId)
                    ->where('employee_id', $employee->id)
                    ->first();

                if ($existingPayroll) {
                    $this->command->line(
                        "Payroll dilewati: {$employee->full_name}"
                    );

                    continue;
                }

                // ---------------------------------------------
                // Hitung total penggajian
                // ---------------------------------------------

                $totalEarnings = $positionAllowance
                    + $transportAllowance
                    + $mealAllowance
                    + $communicationAllowance;

                $totalDeductions = $healthInsurance
                    + $employmentInsurance
                    + $tax;

                $grossSalary = $basicSalary + $totalEarnings;
                $netSalary = $grossSalary - $totalDeductions;

                // ---------------------------------------------
                // Simpan Payroll
                // ---------------------------------------------

                $payrollId = DB::table('payrolls')->insertGetId([
                    'payroll_period_id' => $periodId,
                    'employee_id' => $employee->id,
                    'basic_salary' => $basicSalary,
                    'total_earnings' => $totalEarnings,
                    'total_deductions' => $totalDeductions,
                    'gross_salary' => $grossSalary,
                    'net_salary' => $netSalary,
                    'status' => 'calculated',
                    'processed_by' => null,
                    'processed_at' => now(),
                    'paid_at' => null,
                    'notes' => 'Payroll dummy NEXHRIS November 2026.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // ---------------------------------------------
                // Simpan Detail Payroll
                // ---------------------------------------------

                $detailValues = [
                    ['GAJI_POKOK', $basicSalary],
                    ['TUNJ_JABATAN', $positionAllowance],
                    ['TUNJ_TRANSPORT', $transportAllowance],
                    ['TUNJ_MAKAN', $mealAllowance],
                    ['TUNJ_KOMUNIKASI', $communicationAllowance],
                    ['BPJS_KESEHATAN', $healthInsurance],
                    ['BPJS_TK', $employmentInsurance],
                    ['PPH21', $tax],
                ];

                foreach ($detailValues as [$code, $amount]) {

                    $component = DB::table('salary_components')
                        ->where('id', $componentIds[$code])
                        ->first();

                    DB::table('payroll_details')->insert([
                        'payroll_id' => $payrollId,
                        'salary_component_id' => $component->id,
                        'component_name' => $component->name,
                        'type' => $component->type,
                        'amount' => $amount,
                        'description' => $component->description,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                $createdPayrolls++;

                $this->command->info(
                    "Payroll dibuat: {$employee->full_name} | Net: Rp "
                    . number_format($netSalary, 0, ',', '.')
                );
            }

            $this->command->newLine();
            $this->command->info('========== SEEDER SELESAI ==========');
            $this->command->info(
                'Komponen gaji: ' . count($components)
            );
            $this->command->info(
                'Karyawan aktif: ' . $employees->count()
            );
            $this->command->info(
                "Salary Settings baru: {$createdSettings}"
            );
            $this->command->info(
                "Payroll baru: {$createdPayrolls}"
            );
        });
    }
}
