<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


use App\Models\User;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;

class ManualTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Create Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'points' => 1000,
            ]
        );
        // Force update ID to 1 if needed, or just ensure points
        $admin->points = 1000;
        $admin->save();

        // 2. Create Standard User
        $user = User::firstOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Standard User',
                'password' => Hash::make('password'),
                'points' => 500,
            ]
        );
        $user->points = 500;
        $user->save();

        // 3. Create Products
        Product::truncate(); // Clear existing products for clean test

        Product::create([
            'name' => 'كتاب التفسير',
            'price_points' => 100,
            'stock' => 5,
        ]);

        Product::create([
            'name' => 'قسيمة شرائية',
            'price_points' => 600,
            'stock' => 1,
        ]);

        Product::create([
            'name' => 'ميدالية تحفيظ',
            'price_points' => 50,
            'stock' => 10,
        ]);

        $this->command->info('Manual Test Data Seeded Successfully!');
        $this->command->info('Admin: admin@example.com (1000 pts)');
        $this->command->info('User: user@example.com (500 pts)');
    }
}
