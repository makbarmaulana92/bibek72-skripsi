<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Menu>
 */
class MenuFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'name' => ucfirst(fake()->words(2, true)),
            'description' => fake()->paragraph(1),
            'price' => fake()->numberBetween(15, 80) * 1000,
            'image_path' => null,
            'is_available' => true,
        ];
    }
}
