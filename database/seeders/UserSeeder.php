<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Satu user jobseeker manual
        User::create([
            'name' => 'user',
            'email' => 'user@example.com',
            'phone' => '08987654321',
            'password' => Hash::make('password'),
            'role' => 'jobseeker',
            'company_profile_id' => null,
        ]);

        // 10 user jobseeker dari factory
        
    }
}
