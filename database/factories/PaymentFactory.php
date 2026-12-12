<?php

namespace Database\Factories;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'amount' => fake()->randomNumber(5),
            'status' => PaymentStatus::EN_ATTENTE,
            'payment_method' => PaymentMethod::MOBILE_MONEY,
            'reference' => (string) Str::uuid(),
            'payment_date' => today(),
        ];
    }
}
