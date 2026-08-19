<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('about_settings', function (Blueprint $table) {
            $table->id();
            $table->string('story_title')->default('WE ARE FITZONE');
            $table->text('story_text')->nullable();
            $table->text('story_text2')->nullable();
            $table->text('mission_text')->nullable();
            $table->text('vision_text')->nullable();
            $table->text('values_text')->nullable();
            $table->string('established_year')->default('2014');
            $table->integer('active_members_count')->default(500);
            $table->integer('expert_coaches_count')->default(20);
            $table->integer('equipment_count')->default(50);
            $table->integer('experience_years')->default(10);
            $table->string('story_image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('about_settings');
    }
};
