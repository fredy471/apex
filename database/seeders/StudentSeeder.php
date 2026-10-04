<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Student;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        User::factory()->count(17)->create()
            ->each(function (User $user) use ($admin) {
                 $user->assignRole('student');
                Student::factory()->create([
                    'user_id' => $user->id,
                    'created_by' => $admin->id,
                    'date_of_birth' => fake()->dateTimeBetween('-35 years','-18 years'),
                ]);
            });
    }
}
