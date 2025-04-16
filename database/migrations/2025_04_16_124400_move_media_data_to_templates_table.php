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
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn('media_x1');
            $table->dropColumn('media_x2');
            $table->dropColumn('media_y1');
            $table->dropColumn('media_y2');
            $table->dropColumn('media_gravity');
        });
        Schema::table('templates', function (Blueprint $table) {
            $table->integer('media_x1')->nullable();
            $table->integer('media_x2')->nullable();
            $table->integer('media_y1')->nullable();
            $table->integer('media_y2')->nullable();
            $table->integer('media_gravity')->nullable();
            $table->integer('media_index')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('templates', function (Blueprint $table) {
            $table->dropColumn('media_x1');
            $table->dropColumn('media_x2');
            $table->dropColumn('media_y1');
            $table->dropColumn('media_y2');
            $table->dropColumn('media_gravity');
            $table->dropColumn('media_index');
        });
        Schema::table('posts', function (Blueprint $table) {
            $table->integer('media_x1')->nullable();
            $table->integer('media_x2')->nullable();
            $table->integer('media_y1')->nullable();
            $table->integer('media_y2')->nullable();
            $table->integer('media_gravity')->nullable();
        });
    }
};
