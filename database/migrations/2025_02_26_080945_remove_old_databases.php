<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::dropIfExists('products');
        Schema::dropIfExists('product_cities');
        Schema::dropIfExists('countries');
        Schema::dropIfExists('themes');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->integer('country_id')->nullable();
            $table->integer('theme_id')->nullable();
            $table->text('description')->nullable();
            $table->string('city_ru')->nullable();
            $table->string('city_kz')->nullable();
            $table->timestamps();
        });
        Schema::create('product_cities', function (Blueprint $table) {
            $table->id();
            $table->integer('product_id');
            $table->integer('order')->default(1);
            $table->string('name_ru')->nullable();
            $table->string('name_kz')->nullable();
            $table->integer('night_count')->nullable();
            $table->date('date')->nullable();
            $table->integer('cost')->nullable();
            $table->timestamps();
        });
        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->string('name_ru')->nullable();
            $table->string('name_kz')->nullable();
            $table->timestamps();
        });
        Schema::create('themes', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->nullable();
            $table->integer('template')->nullable();
            $table->string('name')->nullable();
            $table->string('title_color')->nullable();
            $table->string('description_color')->nullable();
            $table->string('departure_background')->nullable();
            $table->string('departure_color')->nullable();
            $table->string('destination_background')->nullable();
            $table->string('destination_color')->nullable();
            $table->string('date_background')->nullable();
            $table->string('date_color')->nullable();
            $table->string('price_background')->nullable();
            $table->string('price_color')->nullable();
            $table->integer('background_type')->nullable();
            $table->timestamps();
        });
    }
};
