<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            [
                'code' => 'HRD',
                'name' => 'Human Resources',
                'description' => 'Mengelola sumber daya manusia perusahaan.',
            ],
            [
                'code' => 'IT',
                'name' => 'Information Technology',
                'description' => 'Mengelola teknologi dan infrastruktur sistem.',
            ],
            [
                'code' => 'FIN',
                'name' => 'Finance & Accounting',
                'description' => 'Mengelola keuangan dan akuntansi perusahaan.',
            ],
            [
                'code' => 'MKT',
                'name' => 'Marketing',
                'description' => 'Mengelola pemasaran dan strategi promosi.',
            ],
            [
                'code' => 'SLS',
                'name' => 'Sales',
                'description' => 'Mengelola penjualan dan hubungan pelanggan.',
            ],
            [
                'code' => 'OPS',
                'name' => 'Operations',
                'description' => 'Mengelola kegiatan operasional perusahaan.',
            ],
            [
                'code' => 'CS',
                'name' => 'Customer Support',
                'description' => 'Menangani kebutuhan dan keluhan pelanggan.',
            ],
            [
                'code' => 'PD',
                'name' => 'Product & Design',
                'description' => 'Mengelola pengembangan produk dan desain.',
            ],
        ];

        foreach ($departments as $department) {
            Department::updateOrCreate(
                ['code' => $department['code']],
                $department
            );
        }
    }
}