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
            $table->string('bg_color')->nullable();
            $table->string('text_color')->nullable();
            $table->string('border_color')->nullable();
            $table->foreignId('property_id')->nullable()->unique()->constrained()->onDelete('cascade');;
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
