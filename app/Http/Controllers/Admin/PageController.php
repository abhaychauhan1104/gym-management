<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\HeroSection;
use App\Models\AboutSection;
use App\Models\AboutSetting;
use Illuminate\Http\Request;

class PageController extends Controller
{
    private function getOrCreatePage(string $slug, string $defaultTitle): Page
    {
        return Page::firstOrCreate(
            ['slug' => $slug],
            [
                'title'       => $defaultTitle,
                'content'     => '',
                'meta_title'  => $defaultTitle . ' - FitZone Gym',
                'is_active'   => true,
            ]
        );
    }

    public function editHome()
    {
        $page  = $this->getOrCreatePage('home', 'Home Page');
        $hero  = HeroSection::firstOrCreate([], [
            'badge_text' => 'No.1 Fitness Center',
            'title_line1' => 'BUILD YOUR',
            'title_highlight' => 'PERFECT',
            'title_line2' => 'BODY',
            'subtitle' => 'Transform your life with elite coaching, premium equipment, and a supportive community. Your fitness journey starts here.',
            'btn1_text' => 'Get Started',
            'btn1_link' => '/membership',
            'btn2_text' => 'Learn More',
            'btn2_link' => '/about',
            'stat1_num' => '500+',
            'stat1_label' => 'Members',
            'stat2_num' => '20+',
            'stat2_label' => 'Trainers',
            'stat3_num' => '10+',
            'stat3_label' => 'Years',
            'is_active' => true,
        ]);
        $about = AboutSection::firstOrCreate([], [
            'subtitle' => 'About FitZone',
            'title_main' => 'WE ARE MORE THAN',
            'title_highlight' => 'A GYM',
            'description_1' => 'FitZone is a premium fitness destination where science meets passion. We provide world-class facilities, certified trainers, and customized programs designed to help you reach your full potential.',
            'description_2' => 'Whether you\'re a beginner or an elite athlete, our cutting-edge equipment and expert guidance will take your performance to the next level.',
            'badge_num' => '10+',
            'badge_label' => 'Years of Excellence',
            'is_active' => true,
        ]);

        return view('admin.pages.home', compact('page', 'hero', 'about'));
    }

    public function updateHome(Request $request)
    {
        $page  = $this->getOrCreatePage('home', 'Home Page');
        $hero  = HeroSection::firstOrCreate([]);
        $about = AboutSection::firstOrCreate([]);

        $validated = $request->validate([
            'title'            => 'required|string|max:255',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            
            // Hero Section Validation
            'hero_badge_text'     => 'nullable|string|max:100',
            'hero_title_line1'    => 'nullable|string|max:100',
            'hero_title_highlight'=> 'nullable|string|max:100',
            'hero_title_line2'    => 'nullable|string|max:100',
            'hero_subtitle'       => 'nullable|string',
            'hero_btn1_text'      => 'nullable|string|max:100',
            'hero_btn1_link'      => 'nullable|string|max:255',
            'hero_btn2_text'      => 'nullable|string|max:100',
            'hero_btn2_link'      => 'nullable|string|max:255',
            'hero_stat1_num'      => 'nullable|string|max:50',
            'hero_stat1_label'    => 'nullable|string|max:100',
            'hero_stat2_num'      => 'nullable|string|max:50',
            'hero_stat2_label'    => 'nullable|string|max:100',
            'hero_stat3_num'      => 'nullable|string|max:50',
            'hero_stat3_label'    => 'nullable|string|max:100',
            'hero_image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            // About Section Validation
            'about_subtitle'        => 'nullable|string|max:100',
            'about_title_main'      => 'nullable|string|max:100',
            'about_title_highlight' => 'nullable|string|max:100',
            'about_description_1'   => 'nullable|string',
            'about_description_2'   => 'nullable|string',
            'about_badge_num'       => 'nullable|string|max:50',
            'about_badge_label'     => 'nullable|string|max:100',
            'about_image'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Update Page SEO
        $page->update([
            'title'            => $request->title,
            'meta_title'       => $request->meta_title,
            'meta_description' => $request->meta_description,
        ]);

        // Update Hero Section
        $heroData = [
            'badge_text'      => $request->hero_badge_text,
            'title_line1'     => $request->hero_title_line1,
            'title_highlight' => $request->hero_title_highlight,
            'title_line2'     => $request->hero_title_line2,
            'subtitle'        => $request->hero_subtitle,
            'btn1_text'       => $request->hero_btn1_text,
            'btn1_link'       => $request->hero_btn1_link,
            'btn2_text'       => $request->hero_btn2_text,
            'btn2_link'       => $request->hero_btn2_link,
            'stat1_num'       => $request->hero_stat1_num,
            'stat1_label'     => $request->hero_stat1_label,
            'stat2_num'       => $request->hero_stat2_num,
            'stat2_label'     => $request->hero_stat2_label,
            'stat3_num'       => $request->hero_stat3_num,
            'stat3_label'     => $request->hero_stat3_label,
        ];

        if ($request->hasFile('hero_image')) {
            $filename = time() . '_hero.' . $request->file('hero_image')->getClientOriginalExtension();
            $request->file('hero_image')->move(public_path('uploads/hero'), $filename);
            $heroData['image'] = $filename;
        }

        $hero->update($heroData);

        // Update About Section
        $aboutData = [
            'subtitle'        => $request->about_subtitle,
            'title_main'      => $request->about_title_main,
            'title_highlight' => $request->about_title_highlight,
            'description_1'   => $request->about_description_1,
            'description_2'   => $request->about_description_2,
            'badge_num'       => $request->about_badge_num,
            'badge_label'     => $request->about_badge_label,
        ];

        if ($request->hasFile('about_image')) {
            $filename = time() . '_about.' . $request->file('about_image')->getClientOriginalExtension();
            $request->file('about_image')->move(public_path('uploads/about'), $filename);
            $aboutData['image'] = $filename;
        }

        $about->update($aboutData);

        return back()->with('success', 'Home Page sections and content updated successfully!');
    }

    public function editAbout()
    {
        $page  = $this->getOrCreatePage('about', 'About Us Page');
        $about = AboutSetting::firstOrCreate([], [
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
        ]);
        return view('admin.pages.about', compact('page', 'about'));
    }

    public function updateAbout(Request $request)
    {
        $page  = $this->getOrCreatePage('about', 'About Us Page');
        $about = AboutSetting::firstOrCreate([]);

        $request->validate([
            'title'                => 'required|string|max:255',
            'meta_title'           => 'nullable|string|max:255',
            'meta_description'     => 'nullable|string',
            'story_title'          => 'nullable|string|max:255',
            'story_text'           => 'nullable|string',
            'story_text2'          => 'nullable|string',
            'mission_text'         => 'nullable|string',
            'vision_text'          => 'nullable|string',
            'values_text'          => 'nullable|string',
            'established_year'     => 'nullable|string|max:50',
            'active_members_count' => 'nullable|integer',
            'expert_coaches_count' => 'nullable|integer',
            'equipment_count'      => 'nullable|integer',
            'experience_years'     => 'nullable|integer',
            'story_image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $page->update([
            'title'            => $request->title,
            'meta_title'       => $request->meta_title,
            'meta_description' => $request->meta_description,
        ]);

        $aboutData = [
            'story_title'          => $request->story_title,
            'story_text'           => $request->story_text,
            'story_text2'          => $request->story_text2,
            'mission_text'         => $request->mission_text,
            'vision_text'          => $request->vision_text,
            'values_text'          => $request->values_text,
            'established_year'     => $request->established_year,
            'active_members_count' => $request->active_members_count,
            'expert_coaches_count' => $request->expert_coaches_count,
            'equipment_count'      => $request->equipment_count,
            'experience_years'     => $request->experience_years,
        ];

        if ($request->hasFile('story_image')) {
            $filename = time() . '_about_story.' . $request->file('story_image')->getClientOriginalExtension();
            $request->file('story_image')->move(public_path('uploads/about'), $filename);
            $aboutData['story_image'] = $filename;
        }

        $about->update($aboutData);

        return back()->with('success', 'About Us Page content updated successfully!');
    }

    public function editServices()
    {
        $page = $this->getOrCreatePage('services', 'Services Page');
        return view('admin.pages.services', compact('page'));
    }

    public function updateServices(Request $request)
    {
        $page = $this->getOrCreatePage('services', 'Services Page');
        $validated = $request->validate([
            'title'            => 'required|string|max:255',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'content'          => 'nullable|string',
        ]);
        $page->update($validated);
        return back()->with('success', 'Services Page content updated successfully!');
    }

    public function editTrainers()
    {
        $page = $this->getOrCreatePage('trainers', 'Trainers Page');
        return view('admin.pages.trainers', compact('page'));
    }

    public function updateTrainers(Request $request)
    {
        $page = $this->getOrCreatePage('trainers', 'Trainers Page');
        $validated = $request->validate([
            'title'            => 'required|string|max:255',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'content'          => 'nullable|string',
        ]);
        $page->update($validated);
        return back()->with('success', 'Trainers Page content updated successfully!');
    }

    public function editMembership()
    {
        $page = $this->getOrCreatePage('membership', 'Membership Page');
        return view('admin.pages.membership', compact('page'));
    }

    public function updateMembership(Request $request)
    {
        $page = $this->getOrCreatePage('membership', 'Membership Page');
        $validated = $request->validate([
            'title'            => 'required|string|max:255',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'content'          => 'nullable|string',
        ]);
        $page->update($validated);
        return back()->with('success', 'Membership Page content updated successfully!');
    }

    public function editGallery()
    {
        $page = $this->getOrCreatePage('gallery', 'Gallery Page');
        return view('admin.pages.gallery', compact('page'));
    }

    public function updateGallery(Request $request)
    {
        $page = $this->getOrCreatePage('gallery', 'Gallery Page');
        $validated = $request->validate([
            'title'            => 'required|string|max:255',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'content'          => 'nullable|string',
        ]);
        $page->update($validated);
        return back()->with('success', 'Gallery Page content updated successfully!');
    }

    public function editContact()
    {
        $page = $this->getOrCreatePage('contact', 'Contact Page');
        return view('admin.pages.contact', compact('page'));
    }

    public function updateContact(Request $request)
    {
        $page = $this->getOrCreatePage('contact', 'Contact Page');
        $validated = $request->validate([
            'title'            => 'required|string|max:255',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'content'          => 'nullable|string',
        ]);
        $page->update($validated);
        return back()->with('success', 'Contact Page content updated successfully!');
    }
}
