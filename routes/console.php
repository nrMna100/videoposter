<?php

use App\Models\Post;
use App\Models\Property;
use App\Models\PropertyColor;
use App\Models\PropertyData;
use App\Models\PropertyPosition;
use App\Models\PropertyType;
use App\Models\Template;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

//Artisan::command('inspire', function () {
//    $this->comment(Inspiring::quote());
//})->purpose('Display an inspiring quote')->hourly();

Artisan::command('post:show_template', function () {
   $this->info(Post::first()->template);
});

Artisan::command('post:show_property_data', function () {
   $this->info(Post::first()->property_data);
});

Artisan::command('template:show_posts', function () {
   $this->info(Template::first()->posts);
});

Artisan::command('template:show_properties', function () {
    $this->info(Template::first()->properties);
});

Artisan::command('property_type:show_properties', function () {
    $this->info(PropertyType::first()->properties);
});

Artisan::command('property:show_template', function () {
    $this->info(Property::first()->template);
});

Artisan::command('property:show_type', function () {
    $this->info(Property::first()->type);
});

Artisan::command('property:show_position', function () {
    $this->info(Property::first()->position);
});

Artisan::command('property:show_color', function () {
    $this->info(Property::first()->color);
});

Artisan::command('property:show_data', function () {
    $this->info(Property::first()->data);
});

Artisan::command('property_position:show_property', function () {
    $this->info(PropertyPosition::first()->property);
});

Artisan::command('property_color:show_property', function () {
    $this->info(PropertyColor::first()->property);
});

Artisan::command('property_data:show_property', function () {
    $this->info(PropertyData::first()->property);
});

Artisan::command('property_data:show_post', function () {
    $this->info(PropertyData::first()->post);
});

