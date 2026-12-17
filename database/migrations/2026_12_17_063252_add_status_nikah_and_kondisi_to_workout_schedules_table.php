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
        Schema::table('workout_schedules', function (Blueprint $table) {
            $table->enum('status_nikah', ['menikah', 'belum menikah'])->default('belum menikah')->after('description');
            $table->enum('kondisi', ['baik', 'sangat baik'])->default('baik')->after('status_nikah');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('workout_schedules', function (Blueprint $table) {
            $table->dropColumn(['status_nikah', 'kondisi']);
        });
    }
};
