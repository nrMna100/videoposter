<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PropertyData>
 */
class PropertyDataFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_data' => $this->faker->text(100), // Random user data
            'font_size' => $this->faker->numberBetween(12, 24), // Random font size
            'border_radius' => $this->faker->numberBetween(0, 50), // Random border radius
            'property_id' => Property::factory(), // Create a new Property
            'post_id' => Post::factory(), // Create a new Post
        ];
    }
}
