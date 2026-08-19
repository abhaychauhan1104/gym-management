<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;
use App\Models\Service;
use App\Models\MembershipPlan;
use App\Models\Testimonial;
use App\Models\Trainer;
use App\Models\Gallery;
use App\Models\User;
use App\Models\AdminLogin;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Default Admin User (Users table)
        User::updateOrCreate(
            ['email' => 'admin@fitzone.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('admin123'),
            ]
        );

        // Default Admin User (admin_login table)
        AdminLogin::updateOrCreate(
            ['email' => 'admin@fitzone.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('admin123'),
            ]
        );

        // Default Settings
        $settings = [
            'site_name'     => 'FitZone Gym',
            'site_email'    => 'info@fitzone.com',
            'site_phone'    => '+1 (800) 123-4567',
            'site_address'  => '123 Fitness Avenue, Muscle City, NY 10001',
            'opening_hours' => 'Mon–Fri: 5AM–11PM | Sat–Sun: 6AM–10PM',
            'about_text'    => 'FitZone is a premium fitness destination where science meets passion.',
            'facebook_url'  => 'https://facebook.com',
            'instagram_url' => 'https://instagram.com',
            'twitter_url'   => 'https://twitter.com',
            'youtube_url'   => 'https://youtube.com',
        ];
        foreach ($settings as $key => $value) {
            Setting::set($key, $value);
        }

        // Services
        $services = [
            ['Personal Training', 'fas fa-user-friends', 'Individualized coaching plans tailored to your specific goals, body type, and fitness level.', 1],
            ['Strength Training', 'fas fa-dumbbell', 'Build muscular strength and endurance with elite free weight and machine guidance.', 2],
            ['Cardio', 'fas fa-running', 'High energy cardiovascular workouts designed to improve oxygen delivery and burn fat.', 3],
            ['CrossFit', 'fas fa-fire-alt', 'High-intensity functional conditioning designed to build raw athletic capability.', 4],
            ['Yoga', 'fas fa-spa', 'Cultivate mindfulness, deep core strength, and total joint flexibility.', 5],
            ['Nutrition', 'fas fa-apple-alt', 'Customized dietary plans and tracking to complement your physical training.', 6],
        ];
        foreach ($services as $s) {
            Service::updateOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($s[0])],
                [
                    'name'              => $s[0],
                    'icon'              => $s[1],
                    'short_description' => $s[2],
                    'is_active'         => true,
                    'sort_order'        => $s[3],
                ]
            );
        }

        // Membership Plans
        $plans = [
            ['Basic', 'Monthly', 999, "Access to Gym Floor\nLocker Room Access\n2 Group Classes/Week\nBasic Equipment", false, 1],
            ['Standard', 'Monthly', 1999, "Unlimited Gym Access\nAll Group Classes\n1 PT Session/Week\nNutrition Guidance\nSauna Access\nApp Tracking", true, 2],
            ['Premium', 'Monthly', 3999, "VIP 24/7 Access\nUnlimited Classes\n4 PT Sessions/Week\nCustom Meal Plan\nSauna & Pool\nPriority Booking\nGuest Passes", false, 3],
        ];
        foreach ($plans as $p) {
            MembershipPlan::updateOrCreate(
                ['name' => $p[0]],
                [
                    'duration'    => $p[1],
                    'price'       => $p[2],
                    'features'    => $p[3],
                    'is_featured' => $p[4],
                    'is_active'   => true,
                    'sort_order'  => $p[5],
                ]
            );
        }

        // Trainers
        $trainers = [
            [
                'John Carter', 
                'Head Coach & Bodybuilding', 
                '10 Years', 
                'https://images.unsplash.com/photo-1567013127542-490d757e51fc?q=80&w=600&auto=format&fit=crop',
                'https://facebook.com/johncarter',
                'https://instagram.com/johncarter',
                'https://twitter.com/johncarter'
            ],
            [
                'Sarah Williams', 
                'Yoga & Wellness Coach', 
                '7 Years', 
                'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?q=80&w=600&auto=format&fit=crop',
                'https://facebook.com/sarahwilliams',
                'https://instagram.com/sarahwilliams',
                'https://twitter.com/sarahwilliams'
            ],
            [
                'Mike Johnson', 
                'CrossFit Specialist', 
                '8 Years', 
                'https://images.unsplash.com/photo-1568602471122-7832951cc4c5?q=80&w=600&auto=format&fit=crop',
                null,
                'https://instagram.com/mikejohnson',
                'https://twitter.com/mikejohnson'
            ],
            [
                'Emily Davis', 
                'Cardio & HIIT Expert', 
                '5 Years', 
                'https://images.unsplash.com/photo-1517841905240-472988babdf9?q=80&w=600&auto=format&fit=crop',
                'https://facebook.com/emilydavis',
                'https://instagram.com/emilydavis',
                null
            ],
        ];
        foreach ($trainers as $i => $t) {
            Trainer::updateOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($t[0])],
                [
                    'name'        => $t[0],
                    'designation' => $t[1],
                    'experience'  => $t[2],
                    'photo'       => $t[3],
                    'facebook'    => $t[4],
                    'instagram'   => $t[5],
                    'twitter'     => $t[6],
                    'is_active'   => true,
                    'sort_order'  => $i + 1,
                ]
            );
        }

        // Testimonials
        $testimonials = [
            ['James Rodriguez', 'Lost 30 lbs in 3 months! The trainers are incredible. Personalized programs made all the difference.', 5, 'Member since 2 Years'],
            ['Amanda Chen', 'FitZone transformed my life. The community is amazing and facilities are world-class!', 5, 'Yoga Enthusiast'],
            ['Mike Thompson', 'As a competitive bodybuilder, this gym has everything I need. Top-tier equipment and coaching!', 5, 'Competitive Athlete'],
        ];
        foreach ($testimonials as $i => $t) {
            Testimonial::updateOrCreate(
                ['name' => $t[0]],
                [
                    'message'     => $t[1],
                    'rating'      => $t[2],
                    'designation' => $t[3],
                    'is_active'   => true,
                    'sort_order'  => $i + 1,
                ]
            );
        }

        // Galleries
        $galleries = [
            ['Modern Gym Floor', 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?q=80&w=800', 'facilities', 1],
            ['Premium Dumbbell Rack', 'https://images.unsplash.com/photo-1517838277536-f5f99be501cd?q=80&w=800', 'strength', 2],
            ['Endurance Cardio Row', 'https://images.unsplash.com/photo-1518611012118-696072aa579a?q=80&w=800', 'cardio', 3],
            ['Group Yoga Session', 'https://images.unsplash.com/photo-1518310383802-640c2de311b2?q=80&w=800', 'classes', 4],
            ['State of the Art Cardio Area', 'https://images.unsplash.com/photo-1571902943202-507ec2618e8f?q=80&w=800', 'facilities', 5],
            ['Heavy Deadlift Platform', 'https://images.unsplash.com/photo-1581009146145-b5ef050c2e1e?q=80&w=800', 'strength', 6],
            ['Custom Fit Exercise Cycle', 'https://images.unsplash.com/photo-1574680096145-d05b474e2155?q=80&w=800', 'cardio', 7],
            ['HIIT Group Conditioning', 'https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?q=80&w=800', 'classes', 8],
        ];
        foreach ($galleries as $g) {
            Gallery::updateOrCreate(
                ['title' => $g[0]],
                [
                    'image'      => $g[1],
                    'category'   => $g[2],
                    'is_active'  => true,
                    'sort_order' => $g[3],
                ]
            );
        }
    }
}
