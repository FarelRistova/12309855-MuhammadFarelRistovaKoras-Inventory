<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::updateOrCreate(
            ['email' => 'admin@wikrama.sch.id'],
            [
                'name'     => 'Admin Wikrama',
                'password' => Hash::make('password123'),
                'role'     => 'admin',
            ]
        );

        // Staff
        User::updateOrCreate(
            ['email' => 'staff@wikrama.sch.id'],
            [
                'name'     => 'Operator Wikrama',
                'password' => Hash::make('password123'),
                'role'     => 'staff',
            ]
        );
    }
}