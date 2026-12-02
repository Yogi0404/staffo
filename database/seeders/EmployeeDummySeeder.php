<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

class EmployeeDummySeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            /*
            |--------------------------------------------------------------------------
            | 1. Ambil Role
            |--------------------------------------------------------------------------
            */

            $roles = DB::table('roles')
                ->pluck('id', 'slug')
                ->toArray();

            $requiredRoles = [
                'administrator',
                'hr',
                'manager',
                'employee',
                'director',
            ];

            foreach ($requiredRoles as $role) {
                if (!isset($roles[$role])) {
                    throw new RuntimeException(
                        "Role {$role} belum tersedia. Jalankan RoleSeeder terlebih dahulu."
                    );
                }
            }

            /*
            |--------------------------------------------------------------------------
            | 2. Departemen
            |--------------------------------------------------------------------------
            */

            $departments = [
                'DIR' => 'Direksi',
                'HRD' => 'Human Resources',
                'IT' => 'Information Technology',
                'FIN' => 'Finance',
                'MKT' => 'Marketing',
                'OPS' => 'Operational',
                'ADM' => 'Administration',
            ];

            $departmentIds = [];

            foreach ($departments as $code => $name) {
                $existing = DB::table('departments')
                    ->where('code', $code)
                    ->first();

                if ($existing) {
                    $departmentIds[$code] = $existing->id;
                } else {
                    $departmentIds[$code] = DB::table('departments')
                        ->insertGetId([
                            'code' => $code,
                            'name' => $name,
                            'description' => "Departemen {$name} PT Nusa Karya Digital",
                            'is_active' => true,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | 3. Jabatan
            |--------------------------------------------------------------------------
            */

            $positions = [
                ['DIR-01', 'Direktur Utama', 'DIR', 10],
                ['ADM-01', 'Administrator Sistem', 'ADM', 8],
                ['HRD-01', 'HR Manager', 'HRD', 8],
                ['HRD-02', 'HR Staff', 'HRD', 5],
                ['IT-01', 'IT Manager', 'IT', 8],
                ['IT-02', 'Software Developer', 'IT', 5],
                ['IT-03', 'IT Support', 'IT', 4],
                ['FIN-01', 'Finance Manager', 'FIN', 8],
                ['FIN-02', 'Finance Staff', 'FIN', 5],
                ['MKT-01', 'Marketing Manager', 'MKT', 8],
                ['MKT-02', 'Digital Marketing Staff', 'MKT', 5],
                ['OPS-01', 'Operations Manager', 'OPS', 8],
                ['OPS-02', 'Operations Staff', 'OPS', 5],
            ];

            $positionIds = [];

            foreach ($positions as [$code, $name, $department, $level]) {
                $existing = DB::table('positions')
                    ->where('code', $code)
                    ->first();

                if ($existing) {
                    $positionIds[$code] = $existing->id;
                } else {
                    $positionIds[$code] = DB::table('positions')
                        ->insertGetId([
                            'department_id' => $departmentIds[$department],
                            'code' => $code,
                            'name' => $name,
                            'description' => "Jabatan {$name}",
                            'level' => $level,
                            'is_active' => true,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | 4. Data Dummy 30 Karyawan
            |--------------------------------------------------------------------------
            |
            | Format:
            | employee_code, nama, role, department, position,
            | supervisor, gender, tanggal lahir, telepon,
            | tanggal masuk, tipe pekerjaan.
            |
            */

            $employees = [
                // Administrator
                ['NX-001', 'Yogi Firman Firdaus', 'administrator', 'ADM', 'ADM-01', null, 'male', '2006-04-04', '081200000001', '2024-01-10', 'permanent'],

                // HR
                ['NX-002', 'Siti Nurhaliza', 'hr', 'HRD', 'HRD-01', 'NX-008', 'female', '1995-05-12', '081200000002', '2022-03-01', 'permanent'],
                ['NX-003', 'Rina Amelia', 'hr', 'HRD', 'HRD-02', 'NX-002', 'female', '1998-08-21', '081200000003', '2023-04-10', 'permanent'],

                // Managers
                ['NX-004', 'Andi Pratama', 'manager', 'IT', 'IT-01', 'NX-008', 'male', '1990-02-15', '081200000004', '2020-01-06', 'permanent'],
                ['NX-005', 'Budi Santoso', 'manager', 'FIN', 'FIN-01', 'NX-008', 'male', '1989-06-20', '081200000005', '2020-02-10', 'permanent'],
                ['NX-006', 'Dewi Lestari', 'manager', 'MKT', 'MKT-01', 'NX-008', 'female', '1992-11-11', '081200000006', '2021-01-04', 'permanent'],
                ['NX-007', 'Fajar Ramadhan', 'manager', 'OPS', 'OPS-01', 'NX-008', 'male', '1991-09-09', '081200000007', '2021-05-17', 'permanent'],

                // Director
                ['NX-008', 'Agus Setiawan', 'director', 'DIR', 'DIR-01', null, 'male', '1980-07-14', '081200000008', '2018-01-02', 'permanent'],

                // Employees - IT
                ['NX-009', 'Adrian Saputra', 'employee', 'IT', 'IT-02', 'NX-004', 'male', '2001-01-12', '081200000009', '2024-02-01', 'permanent'],
                ['NX-010', 'Rizky Maulana', 'employee', 'IT', 'IT-02', 'NX-004', 'male', '2000-03-22', '081200000010', '2024-03-04', 'permanent'],
                ['NX-011', 'Putri Anggraini', 'employee', 'IT', 'IT-02', 'NX-004', 'female', '2002-04-17', '081200000011', '2024-04-01', 'contract'],
                ['NX-012', 'Dimas Kurniawan', 'employee', 'IT', 'IT-03', 'NX-004', 'male', '2001-08-19', '081200000012', '2024-05-06', 'permanent'],
                ['NX-013', 'Nadia Safitri', 'employee', 'IT', 'IT-03', 'NX-004', 'female', '2002-10-25', '081200000013', '2024-06-03', 'internship'],

                // Employees - Finance
                ['NX-014', 'Maya Puspitasari', 'employee', 'FIN', 'FIN-02', 'NX-005', 'female', '2000-12-05', '081200000014', '2023-07-03', 'permanent'],
                ['NX-015', 'Rangga Firmansyah', 'employee', 'FIN', 'FIN-02', 'NX-005', 'male', '1999-06-16', '081200000015', '2023-08-01', 'permanent'],
                ['NX-016', 'Intan Permata', 'employee', 'FIN', 'FIN-02', 'NX-005', 'female', '2001-09-27', '081200000016', '2024-01-15', 'contract'],
                ['NX-017', 'Doni Hermawan', 'employee', 'FIN', 'FIN-02', 'NX-005', 'male', '2000-02-08', '081200000017', '2024-02-12', 'permanent'],

                // Employees - Marketing
                ['NX-018', 'Citra Maharani', 'employee', 'MKT', 'MKT-02', 'NX-006', 'female', '2001-07-19', '081200000018', '2023-09-04', 'permanent'],
                ['NX-019', 'Bagas Saputra', 'employee', 'MKT', 'MKT-02', 'NX-006', 'male', '2000-05-11', '081200000019', '2023-10-02', 'permanent'],
                ['NX-020', 'Vina Oktaviani', 'employee', 'MKT', 'MKT-02', 'NX-006', 'female', '2002-01-29', '081200000020', '2024-03-11', 'contract'],
                ['NX-021', 'Rafi Alfarizi', 'employee', 'MKT', 'MKT-02', 'NX-006', 'male', '2001-11-03', '081200000021', '2024-04-15', 'permanent'],

                // Employees - Operations
                ['NX-022', 'Ayu Wulandari', 'employee', 'OPS', 'OPS-02', 'NX-007', 'female', '2000-04-23', '081200000022', '2023-06-05', 'permanent'],
                ['NX-023', 'Ilham Maulana', 'employee', 'OPS', 'OPS-02', 'NX-007', 'male', '2001-02-14', '081200000023', '2023-07-10', 'permanent'],
                ['NX-024', 'Nanda Prakoso', 'employee', 'OPS', 'OPS-02', 'NX-007', 'male', '1999-12-30', '081200000024', '2023-08-14', 'permanent'],
                ['NX-025', 'Fitri Handayani', 'employee', 'OPS', 'OPS-02', 'NX-007', 'female', '2002-06-18', '081200000025', '2024-01-08', 'contract'],
                ['NX-026', 'Arif Nugroho', 'employee', 'OPS', 'OPS-02', 'NX-007', 'male', '2000-09-07', '081200000026', '2024-02-05', 'permanent'],
                ['NX-027', 'Lia Marlina', 'employee', 'OPS', 'OPS-02', 'NX-007', 'female', '2001-03-16', '081200000027', '2024-03-18', 'internship'],

                // Employees - HR
                ['NX-028', 'Dian Kartika', 'employee', 'HRD', 'HRD-02', 'NX-002', 'female', '2000-08-12', '081200000028', '2024-04-08', 'permanent'],
                ['NX-029', 'Fikri Hidayat', 'employee', 'HRD', 'HRD-02', 'NX-002', 'male', '2001-10-20', '081200000029', '2024-05-13', 'contract'],

                // Employees - Administration
                ['NX-030', 'Rudi Hartono', 'employee', 'ADM', 'ADM-01', 'NX-001', 'male', '1999-04-28', '081200000030', '2024-06-10', 'permanent'],
            ];

            /*
            |--------------------------------------------------------------------------
            | 5. Buat Akun dan Profil Karyawan
            |--------------------------------------------------------------------------
            */

            $password = Hash::make('Nexhris123!');
            $employeeIds = [];

            foreach ($employees as $data) {
                [
                    $code,
                    $name,
                    $role,
                    $department,
                    $position,
                    $supervisor,
                    $gender,
                    $birthDate,
                    $phone,
                    $hireDate,
                    $employmentType,
                ] = $data;

                $email = Str::slug($name, '.') . '@nexhris.test';

                $existingUser = DB::table('users')
                    ->where('email', $email)
                    ->first();

                if ($existingUser) {
                    $userId = $existingUser->id;

                    DB::table('users')
                        ->where('id', $userId)
                        ->update([
                            'name' => $name,
                            'role_id' => $roles[$role],
                            'password' => $password,
                            'updated_at' => now(),
                        ]);
                } else {
                    $userId = DB::table('users')->insertGetId([
                        'name' => $name,
                        'email' => $email,
                        'password' => $password,
                        'role_id' => $roles[$role],
                        'email_verified_at' => now(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                $existingEmployee = DB::table('employees')
                    ->where('employee_code', $code)
                    ->first();

                $employeeData = [
                    'user_id' => $userId,
                    'department_id' => $departmentIds[$department],
                    'position_id' => $positionIds[$position],
                    'employee_code' => $code,
                    'full_name' => $name,
                    'email' => $email,
                    'phone' => $phone,
                    'gender' => $gender,
                    'birth_date' => $birthDate,
                    'address' => "Jl. Contoh No. {$code}, Tangerang Selatan, Banten",
                    'hire_date' => $hireDate,
                    'employment_type' => $employmentType,
                    'employment_status' => 'active',
                    'updated_at' => now(),
                ];

                if ($existingEmployee) {
                    DB::table('employees')
                        ->where('id', $existingEmployee->id)
                        ->update($employeeData);

                    $employeeIds[$code] = $existingEmployee->id;
                } else {
                    $employeeData['created_at'] = now();

                    $employeeIds[$code] = DB::table('employees')
                        ->insertGetId($employeeData);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | 6. Hubungkan Supervisor
            |--------------------------------------------------------------------------
            */

            foreach ($employees as $data) {
                [$code, , , , , $supervisor] = $data;

                DB::table('employees')
                    ->where('id', $employeeIds[$code])
                    ->update([
                        'supervisor_id' => $supervisor
                            ? $employeeIds[$supervisor]
                            : null,
                        'updated_at' => now(),
                    ]);
            }
        });

        $this->command?->info('Berhasil membuat/memperbarui 30 akun dan profil karyawan NEXHRIS.');
        $this->command?->info('Password seluruh akun: Nexhris123!');
    }
}
