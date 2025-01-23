<?php

namespace Database\Factories;

use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PropertyPosition>
 */
class PropertyPositionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'x' => $this->faker->randomFloat(2, 0, 100),
            'y' => $this->faker->randomFloat(2, 0, 100),
            'z' => $this->faker->randomFloat(2, 0, 100),
            'property_id' => Property::factory(),
        ];
    }
}
