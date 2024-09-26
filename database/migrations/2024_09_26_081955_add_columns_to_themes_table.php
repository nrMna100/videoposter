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
        Schema::table('themes', function (Blueprint $table) {
            $table->integer('departure_background_transparency')->default(100)->nullable();
            $table->integer('destination_background_transparency')->default(100)->nullable();
            $table->integer('date_background_transparency')->default(100)->nullable();
            $table->integer('price_background_transparency')->default(100)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('themes', function (Blueprint $table) {
            $table->dropColumn('departure_background_transparency');
            $table->dropColumn('destination_background_transparency');
            $table->dropColumn('date_background_transparency');
            $table->dropColumn('price_background_transparency');
        });
    }
};
