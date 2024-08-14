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

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('themes');
    }
};
