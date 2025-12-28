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
        $this->call(RolesAndPermissionsSeeder::class);
        $this->call(ProductSeeder::class);

        // 1. Admin (General Manager)
        $admin = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'المدير العام',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );
        $admin->assignRole('super_admin');

        // 2. Supervisor (Educational Supervisor)
        $supervisor = User::updateOrCreate(
            ['email' => 'super@example.com'],
            [
                'name' => 'المشرف التعليمي',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );
        $supervisor->assignRole('moderator');

        // 3. Student (Test Student)
        $student = User::updateOrCreate(
            ['email' => 'student@example.com'],
            [
                'name' => 'طالب تجريبي',
                'password' => bcrypt('password'),
                'points' => 500,
                'email_verified_at' => now(),
            ]
        );
        $student->assignRole('user');
    }
}
