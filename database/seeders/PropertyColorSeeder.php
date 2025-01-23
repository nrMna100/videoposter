<?php

namespace Database\Seeders;

use App\Models\PropertyColor;
use Illuminate\Database\Seeder;

class PropertyColorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PropertyColor::factory()
            ->count(5)
            ->create();
    }
}
