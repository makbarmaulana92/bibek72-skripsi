<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\RestaurantTable;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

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
            'order_code' => 'ORD-'.now()->format('Ymd').'-'.strtoupper(Str::random(5)),
            'table_id' => RestaurantTable::factory(),
            'customer_name' => fake()->name(),
            'status' => OrderStatus::MenungguPembayaran,
            'total_amount' => fake()->numberBetween(30, 200) * 1000,
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
