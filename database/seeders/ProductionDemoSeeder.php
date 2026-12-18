<?php

namespace Database\Seeders;

use App\Enums\TrainingSessionsStatus;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class ProductionDemoSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('app.bootstrap_admin.email');
        $password = config('app.bootstrap_admin.password');

        if (! is_string($email) || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('Set a valid BOOTSTRAP_ADMIN_EMAIL before running this seeder.');
        }

        if (! is_string($password) || strlen($password) < 8) {
            throw new RuntimeException('Set a BOOTSTRAP_ADMIN_PASSWORD with at least 8 characters before running this seeder.');
        }

        DB::transaction(function () use ($email, $password): void {
            $this->call(RoleSeeder::class);

            $admin = User::query()->firstOrCreate(
                ['email' => $email],
                [
                    'first_name' => 'Admin',
                    'last_name' => 'Apex',
                    'phone' => '0000000000',
                    'address' => 'Apex Formation',
                    'date_of_birth' => '1990-01-01',
                    'email_verified_at' => now(),
                    'password' => Hash::make($password),
                ],
            );

            $admin->assignRole('admin');

            $trainings = app(TrainingSeeder::class)->seedFor($admin);

            foreach ($trainings as $training) {
                if ($training->trainingSessions()->available()->exists()) {
                    continue;
                }

                $training->trainingSessions()->create([
                    'trainer_id' => null,
                    'start_date' => now(),
                    'end_date' => now()->addDays(30),
                    'max_participants' => 20,
                    'status' => TrainingSessionsStatus::EN_COURS,
                ]);
            }
        });
    }
}
