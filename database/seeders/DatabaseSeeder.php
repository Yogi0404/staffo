<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            DepartmentSeeder::class,
            PositionSeeder::class,
            AdminUserSeeder::class,
            LeaveTypeSeeder::class,
            EmployeeDummySeeder::class,
            AttendanceDummySeeder::class,
            NexhrisSalaryDummySeeder::class,
        ]);
    }
}