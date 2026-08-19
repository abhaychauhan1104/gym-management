<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AboutSetting;

class AboutSettingSeeder extends Seeder
{
    public function run(): void
    {
        AboutSetting::firstOrCreate([], [
            'story_title'          => 'WE ARE FITZONE',
            'story_text'           => 'Founded in 2014, FitZone has grown from a small local gym into one of the region\'s premier fitness destinations. Our commitment to excellence, innovation, and member satisfaction has driven every decision we\'ve made.',
            'story_text2'          => 'We believe fitness is not just about physical transformation — it\'s about building confidence, discipline, and a healthier, happier life. Our holistic approach combines elite training, nutrition guidance, and community support.',
            'mission_text'         => 'To empower every individual who walks through our doors with the resources, environment, and guidance needed to achieve their ultimate health and fitness goals.',
            'vision_text'          => 'To be the leading premium fitness brand recognized for transforming lifestyles, cultivating healthy habits, and building vibrant local communities.',
            'values_text'          => 'Integrity, continuous self-improvement, respect, and a passion for premium client success are the core foundations behind every class and program we run.',
            'established_year'     => '2014',
            'active_members_count' => 500,
            'expert_coaches_count' => 20,
            'equipment_count'      => 50,
            'experience_years'     => 10,
            'story_image'          => 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=600&auto=format&fit=crop',
            'is_active'            => true,
        ]);
    }
}
