<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Position;
use Illuminate\Database\Seeder;

class PositionSeeder extends Seeder
{
    public function run(): void
    {
        $positions = [
            // Human Resources
            ['department' => 'HRD', 'code' => 'HR-MGR', 'name' => 'HR Manager', 'level' => 3],
            ['department' => 'HRD', 'code' => 'HR-STAFF', 'name' => 'HR Staff', 'level' => 1],
            ['department' => 'HRD', 'code' => 'HR-REC', 'name' => 'Recruitment Specialist', 'level' => 2],

            // Information Technology
            ['department' => 'IT', 'code' => 'IT-MGR', 'name' => 'IT Manager', 'level' => 3],
            ['department' => 'IT', 'code' => 'IT-DEV', 'name' => 'Software Developer', 'level' => 1],
            ['department' => 'IT', 'code' => 'IT-DEV-SR', 'name' => 'Senior Developer', 'level' => 2],
            ['department' => 'IT', 'code' => 'IT-ADMIN', 'name' => 'System Administrator', 'level' => 2],

            // Finance
            ['department' => 'FIN', 'code' => 'FIN-MGR', 'name' => 'Finance Manager', 'level' => 3],
            ['department' => 'FIN', 'code' => 'FIN-STAFF', 'name' => 'Finance Staff', 'level' => 1],
            ['department' => 'FIN', 'code' => 'FIN-ACC', 'name' => 'Accountant', 'level' => 2],

            // Marketing
            ['department' => 'MKT', 'code' => 'MKT-MGR', 'name' => 'Marketing Manager', 'level' => 3],
            ['department' => 'MKT', 'code' => 'MKT-STAFF', 'name' => 'Marketing Specialist', 'level' => 1],

            // Sales
            ['department' => 'SLS', 'code' => 'SLS-MGR', 'name' => 'Sales Manager', 'level' => 3],
            ['department' => 'SLS', 'code' => 'SLS-EXEC', 'name' => 'Sales Executive', 'level' => 1],

            // Operations
            ['department' => 'OPS', 'code' => 'OPS-MGR', 'name' => 'Operations Manager', 'level' => 3],
            ['department' => 'OPS', 'code' => 'OPS-STAFF', 'name' => 'Operations Staff', 'level' => 1],

            // Customer Support
            ['department' => 'CS', 'code' => 'CS-MGR', 'name' => 'Customer Support Manager', 'level' => 3],
            ['department' => 'CS', 'code' => 'CS-STAFF', 'name' => 'Customer Support Staff', 'level' => 1],

            // Product & Design
            ['department' => 'PD', 'code' => 'PD-MGR', 'name' => 'Product Manager', 'level' => 3],
            ['department' => 'PD', 'code' => 'PD-DESIGN', 'name' => 'UI/UX Designer', 'level' => 1],
            ['department' => 'PD', 'code' => 'PD-ANALYST', 'name' => 'Business Analyst', 'level' => 2],
        ];

        foreach ($positions as $position) {
            $department = Department::where(
                'code',
                $position['department']
            )->firstOrFail();

            Position::updateOrCreate(
                ['code' => $position['code']],
                [
                    'department_id' => $department->id,
                    'name' => $position['name'],
                    'level' => $position['level'],
                    'is_active' => true,
                ]
            );
        }
    }
}