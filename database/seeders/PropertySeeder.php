<?php

namespace Database\Seeders;

use App\Models\Property;
use App\Models\PropertyColor;
use App\Models\PropertyData;
use App\Models\PropertyPosition;
use App\Models\PropertyType;
use App\Models\Template;
use Illuminate\Database\Seeder;

class PropertySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 5 PropertyTypes
        $propertyTypes = PropertyType::factory()->count(5)->create();

        // Create 5 Templates
        $templates = Template::factory()->count(5)->create();

        // For each PropertyType, create 10 Properties and assign a position
        $propertyTypes->each(function ($propertyType) use ($templates) {
            Property::factory()
                ->count(10)
                ->create([
                    'property_type_id' => $propertyType->id,
                    'template_id' => $templates->random()->id, // Assign a random Template
                ])
                ->each(function ($property) {
                    // Create related PropertyPosition, PropertyColor, and PropertyData
                    PropertyPosition::factory()->create(['property_id' => $property->id]);
                    PropertyColor::factory()->create(['property_id' => $property->id]);
                    PropertyData::factory()->create(['property_id' => $property->id]);
                });
        });
    }
}
