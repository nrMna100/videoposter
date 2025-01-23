<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\Template;
use Illuminate\Database\Seeder;

class TemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Template::factory()
            ->count(10)
            ->create()
            ->each(function ($template) {
                $template->posts()->saveMany(Post::factory()->count(5)->make());
            });
    }
}
