<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_number' => 'YMW-'.fake()->unique()->numerify('######'),
            'user_id' => User::factory(),
            'shipping_address' => fake()->address(),
            'total_amount' => fake()->randomFloat(2, 50000, 5000000),
            'status' => 'pending',
            'payment_method' => 'transfer_bank',
            'payment_status' => 'unpaid',
        ];
    }

    /**
     * Set status pesanan.
     */
    public function withStatus(string $status): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => $status,
            'payment_status' => Order::derivePaymentStatus($status),
        ]);
    }
}
