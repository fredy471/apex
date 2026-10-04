<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            StudentSeeder::class,
            TrainerSeeder::class,
            TrainingSeeder::class,
            TrainingSessionSeeder::class,
            RegistrationRequestSeeder::class,
        ]);

        $this->call([
            RoleSeeder::class,
        ]);
    }
}
