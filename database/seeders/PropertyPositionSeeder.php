<?php

namespace Database\Seeders;

use App\Models\PropertyPosition;
use Illuminate\Database\Seeder;

class PropertyPositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PropertyPosition::factory()
            ->count(5)
            ->create();
    }
}
