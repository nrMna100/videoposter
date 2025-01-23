<?php

namespace Database\Seeders;

use App\Models\PropertyData;
use Illuminate\Database\Seeder;

class PropertyDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PropertyData::factory()
            ->count(5)
            ->create();
    }
}
