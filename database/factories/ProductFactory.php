<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Product>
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
            'name' => ucfirst($this->faker->words(mt_rand(2, 4), true)),
            'price' => $this->faker->randomFloat(2, 50, 10000),
            'category_id' => Category::query()->inRandomOrder()->value('id') ?? Category::factory(),
            'in_stock' => $this->faker->boolean(75),
            'rating' => $this->faker->randomFloat(1, 0, 5),
        ];
    }
}
