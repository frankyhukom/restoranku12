<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Item>
 */
class ItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'category_id' => $this->faker->numberBetween(1, 2),
            'price' => $this->faker->randomFloat(2, 1000, 100000),
            'description' => $this->faker->text(),
            'img' => fake()->randomElement([
                'https://plus.unsplash.com/premium_photo-1668146927669-f2edf6e86f6f',
                'https://images.unsplash.com/photo-1652752731860-ef0cf518f13a',
                'https://images.unsplash.com/photo-1738681335816-8e0df0aa9824',
            ]),
            'is_active' => $this->faker->boolean(),
        ];
    }
}
