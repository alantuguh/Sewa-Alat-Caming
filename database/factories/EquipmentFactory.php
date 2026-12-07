<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Equipment>
 */
class EquipmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'name' => fake()->words(3, true),
            'description' => fake()->paragraph(),
            'image_path' => null,
            'total_stock' => fake()->numberBetween(4, 20),
            'daily_rate' => fake()->randomElement([15000, 20000, 25000, 30000, 40000, 50000, 75000]),
            'deposit_amount' => fake()->randomElement([20000, 25000, 30000, 50000, 100000]),
            'replacement_cost' => fake()->randomElement([150000, 250000, 350000, 500000, 800000]),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
