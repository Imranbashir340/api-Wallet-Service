<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Wallet;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'wallet_id' => Wallet::factory(),
            'type' => $this->faker->randomElement(['deposit', 'withdrawal', 'transfer_debit', 'transfer_credit']),
            'amount' => $this->faker->numberBetween(100, 10000),
            'idempotency_key' => $this->faker->uuid(),
        ];
    }
}
