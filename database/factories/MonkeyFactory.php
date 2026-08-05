<?php

namespace Database\Factories;

use App\Models\Monkey;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Monkey>
 */
class MonkeyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'skill' =>fake()->numberBetween(0,100),
            'bio' =>fake()->realText(500)
        ];
    }
}
