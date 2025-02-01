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
        Schema::create('property_colors', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('property_id');
            $table->string('bg_color')->nullable();
            $table->integer('bg_transparency')->nullable();
            $table->string('border_color')->nullable();
            $table->integer('border_transparency')->nullable();
            $table->string('font_color')->nullable();
            $table->integer('font_transparency')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('property_colors');
    }
};
