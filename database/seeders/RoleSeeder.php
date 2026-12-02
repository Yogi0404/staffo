<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Super Administrator',
                'slug' => 'administrator',
                'description' => 'Memiliki akses penuh terhadap seluruh sistem HRIS.',
            ],
            [
                'name' => 'Human Resources',
                'slug' => 'hr',
                'description' => 'Mengelola administrasi dan data karyawan.',
            ],
            [
                'name' => 'Manager',
                'slug' => 'manager',
                'description' => 'Mengelola tim dan memberikan persetujuan.',
            ],
            [
                'name' => 'Employee',
                'slug' => 'employee',
                'description' => 'Pengguna dengan akses sebagai karyawan.',
            ],
            [
                'name' => 'Director',
                'slug' => 'director',
                'description' => 'Memantau kinerja dan laporan perusahaan.',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['slug' => $role['slug']],
                $role
            );
        }
    }
}