<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id' => (string) Str::uuid(),
            'name' => fake()->words(fake()->numberBetween(2, 4), true),
            'description' => fake()->paragraph(fake()->numberBetween(2, 4)),
            'price' => fake()->randomFloat(2, 5, 2500),
            'stock' => fake()->numberBetween(0, 500),
        ];
    }
}
