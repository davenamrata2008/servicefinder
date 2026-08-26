<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $username = env('ADMIN_SEEDER_USERNAME', 'Admin');
        $password = env('ADMIN_SEEDER_PASSWORD');

        if (blank($password)) {
            $this->command?->warn('Admin seeder skipped: set ADMIN_SEEDER_PASSWORD in .env to create the development admin.');

            return;
        }

        Admin::firstOrCreate(
            ['username' => $username],
            [
                'password' => Hash::make($password),
                'image' => 'images/admin-default.png'
            ]
        );
    }
}
