<?php

namespace Database\Factories;

use App\Enums\TableStatus;
use App\Models\RestaurantTable;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<RestaurantTable>
 */
class RestaurantTableFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'table_number' => 'Meja '.fake()->unique()->numberBetween(1, 99),
            'capacity' => fake()->randomElement([2, 4, 6, 8]),
            'qr_token' => Str::random(24),
            'status' => TableStatus::Tersedia,
        ];
    }
}
