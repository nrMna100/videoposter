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
        Schema::create('property_data', function (Blueprint $table) {
            $table->id();
            $table->string('user_data')->nullable();
            $table->string('font_size')->nullable();
            $table->string('border_radius')->nullable();
            $table->foreignId('property_id')->nullable()->unique()->constrained()->onDelete('cascade');;
            $table->foreignId('post_id')->nullable()->unique()->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('property_data');
    }
};
