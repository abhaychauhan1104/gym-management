<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('workout_schedules', function (Blueprint $table) {
            $table->id();
            $table->string('day_of_week'); // e.g. Monday
            $table->string('workout_name'); // e.g. Chest & Triceps
            $table->text('workout_description')->nullable(); // Exercise breakdown
            $table->string('duration')->default('1 Hour');
            $table->string('time_slot')->default('08:00 AM - 09:00 AM');
            $table->string('trainer_name')->default('Head Coach Mike');
            $table->integer('sort_order')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workout_schedules');
    }
};
