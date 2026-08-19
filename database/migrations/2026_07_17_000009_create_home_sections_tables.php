<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hero_sections', function (Blueprint $table) {
            $table->id();
            $table->string('badge_text')->default('No.1 Fitness Center');
            $table->string('title_line1')->default('BUILD YOUR');
            $table->string('title_highlight')->default('PERFECT');
            $table->string('title_line2')->default('BODY');
            $table->text('subtitle')->nullable();
            $table->string('btn1_text')->default('Get Started');
            $table->string('btn1_link')->default('/membership');
            $table->string('btn2_text')->default('Learn More');
            $table->string('btn2_link')->default('/about');
            $table->string('stat1_num')->default('500+');
            $table->string('stat1_label')->default('Members');
            $table->string('stat2_num')->default('20+');
            $table->string('stat2_label')->default('Trainers');
            $table->string('stat3_num')->default('10+');
            $table->string('stat3_label')->default('Years');
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('about_sections', function (Blueprint $table) {
            $table->id();
            $table->string('subtitle')->default('About FitZone');
            $table->string('title_main')->default('WE ARE MORE THAN');
            $table->string('title_highlight')->default('A GYM');
            $table->text('description_1')->nullable();
            $table->text('description_2')->nullable();
            $table->string('badge_num')->default('10+');
            $table->string('badge_label')->default('Years of Excellence');
            $table->string('image')->nullable();
            $table->json('features')->nullable();
            $table->string('btn_text')->default('Learn More About Us');
            $table->string('btn_link')->default('/about');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('about_sections');
        Schema::dropIfExists('hero_sections');
    }
};
