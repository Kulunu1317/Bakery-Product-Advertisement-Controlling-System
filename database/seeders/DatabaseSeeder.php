<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate([
            'email' => 'admin@gmail.com',
        ], [
            'name' => 'System Admin',
            'phone' => '0000000000',
            'role' => 'admin',
            'is_customer' => false,
            'approval_status' => 'approved',
            'approved_at' => now(),
            'password' => Hash::make('11111111'),
        ]);
    }
}
