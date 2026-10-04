<?php

namespace Database\Seeders;

use App\Models\Training;
use App\Models\TrainingSession;
use Illuminate\Database\Seeder;
use App\Models\Trainer;

class TrainingSessionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $trainings = Training::all();
        $trainers = Trainer::all();

        foreach ($trainings as $training) {
            TrainingSession::factory()
                ->for($training)
                ->state([
                    'trainer_id'=> $trainers->random()->id,
                ])
                ->ouverte()
                ->create();

            TrainingSession::factory()
                ->for($training)
                ->state([
                    'trainer_id'=> $trainers->random()->id,
                ])
                ->terminee()
                ->create();

            TrainingSession::factory()
                ->for($training)
                ->state([
                    'trainer_id' =>$trainers->random()->id,
                ])
                ->planifie()
                ->create();
        }
    }
}
