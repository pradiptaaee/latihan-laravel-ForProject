<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class productFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->word(),
            'brand_id' => fake()->numberBetween(1,2),
            'category_id' => fake()->numberBetween(1,2),
            'price' => fake()->numberBetween(1000000, 20000000),
            'stock' => fake()->numberBetween(1, 100),
        ];
    }
}
