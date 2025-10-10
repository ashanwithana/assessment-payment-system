<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payment>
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
            'customer_id' => Customer::factory(),
            'date_time' => now(),
            'reference_no' => 'REF-' . fake()->unique()->regexify('[A-Z0-9]{10}'),
            'amount' => fake()->randomFloat(2, 10, 1000),
            'currency' => 'USD',
            'amount_usd' => fake()->randomFloat(2, 10, 1000),
            'processed' => false,
        ];
    }
}
