<?php

namespace Database\Factories;

use App\Models\PropertyType;
use App\Models\Template;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Property>
 */
class PropertyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->word,
            'order' => $this->faker->numberBetween(1, 100),
            'property_type_id' => PropertyType::factory(),
            'template_id' => Template::factory(),
        ];
    }
}
