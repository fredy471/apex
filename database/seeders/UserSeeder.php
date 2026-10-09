<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::factory()->create([
            'first_name' => 'Admin',
            'last_name' => 'Apex',
            'email' => 'admin@example.com',
            'address' => '123 Admin Street',
            'phone' => '1234567890',
            'date_of_birth' => '1996-01-01',
            'password' => Hash::make('pass@1234'),
        ]);
        $admin->assignRole('admin');
    }
}
