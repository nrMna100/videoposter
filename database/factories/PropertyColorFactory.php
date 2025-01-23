<?php

namespace Database\Factories;

use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PropertyColor>
 */
class PropertyColorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'bg_color' => $this->faker->hexColor, // Random background color
            'text_color' => $this->faker->hexColor, // Random text color
            'border_color' => $this->faker->hexColor, // Random border color
            'property_id' => Property::factory(), // Create a new Property
        ];
    }
}
