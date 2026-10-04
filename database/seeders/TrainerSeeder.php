<?php

namespace Database\Seeders;

use App\Models\Trainer;
use App\Models\User;
use App\Models\Student;
use Illuminate\Database\Seeder;

class TrainerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        User::factory()->count(3)->create()
            ->each(function (User $user) use ($admin) {
                $user->assignRole('trainer');
                Trainer::factory()->create([
                    'user_id' => $user->id,
                    'created_by' => $admin->id,
                    'speciality' => fake()->randomElement([
                        'Développement Web',
                        'Design Graphique',
                        'Marketing Digital',
                        'Gestion de projet',
                        'Bureautique',
                        'Data scientist',
                        'AI engenereing',
                    ]),

                ]);
            });
    }
}
