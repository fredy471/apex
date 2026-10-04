<?php

namespace Database\Factories;

use App\Models\TrainingSession;
use App\Models\training;
use App\Enums\TrainingSessionsStatus;
use App\Models\Trainer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TrainingSession>
 */
class TrainingSessionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = TrainingSession::class;

    public function definition(): array
    {
        $startDate = fake()->dateTimeBetween('+1 week', '+3 months');

        $endDate = (clone $startDate)->modify('+30 days');

        return [
            'training_id' => Training::factory(),
            'trainer_id' => Trainer::factory(),
            'start_date' => $startDate,
            'end_date' => $endDate,
            'max_participants' => fake()->numberBetween(10, 30),
            'status' => fake()->randomElement(
                array_column(TrainingSessionsStatus::cases(), 'value')
            ),
        ];
    }

    public function planifie(): static
    {
        $startDate = fake()->dateTimeBetween('+1 week', '+3 months');
        return $this->state([
            'start_date' => $startDate,
            'end_date' => (clone $startDate)->modify('+30 days'),
            'status' => TrainingSessionsStatus::PLANIFIE->value,
        ]);
    }

    public function enCours(): static
    {
        $startDate = fake()->dateTimeBetween('-20 days', '-1 day');
        return $this->state([
            'start_date' => $startDate,
            'end_date' => (clone $startDate)->modify('+30 days'),
            'status' => TrainingSessionsStatus::EN_COURS->value,
        ]);
    }

    public function terminee(): static
    {
        $endDate = fake()->dateTimeBetween('-3 months', '-1 day');
        return $this->state([
            'start_date' => (clone $endDate)->modify('-30 days'),
            'end_date' => $endDate,
            'status' => TrainingSessionsStatus::TERMINEE->value,
        ]);
    }

    public function ouverte(): static
    {
        $startDate = fake()->dateTimeBetween('+1 week', '+3 months');
        return $this->state([
            'start_date' => $startDate,
            'end_date' => (clone $startDate)->modify('+30 days'),
            'status' => TrainingSessionsStatus::OUVERTE->value,
        ]);
    }
}
