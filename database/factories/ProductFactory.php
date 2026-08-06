<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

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
            'name' => fake()->sentence(rand(3,4)),
            'sku' => fake()->unique()->bothify('SKU-#####'),
            'price' => fake()->numberBetween(100000, 5000000),
            'stock' => fake()->numberBetween(0, 200),
            'description' => fake()->optional(0.8)->paragraph(),
            'category_id' => Category::inRandomOrder()->value('id'),
        ];
    }
    public function outOfStock(): static{
        return $this->state(function(array $attributes){
            return [
                'stock' => 0,
            ];
        });
    }
}
