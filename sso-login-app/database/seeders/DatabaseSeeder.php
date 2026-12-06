<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@ssologin.test'],
            [
                'name' => 'Admin Aplikasi',
                'password' => 'password123',
                'role' => 'admin',
            ]
        );
    }
}
