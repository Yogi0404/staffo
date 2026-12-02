<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name'     => 'Admin NexHRIS',
            'email'    => 'admin@nexhris.com',
            'password' => Hash::make('password123'),
            'role_id'  => 1, // ID 1 untuk Super Administrator
        ]);
    }
}