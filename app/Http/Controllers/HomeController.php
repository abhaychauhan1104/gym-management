<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Trainer;
use App\Models\MembershipPlan;
use App\Models\Testimonial;
use App\Models\Gallery;
use App\Models\Page;
use App\Models\HeroSection;
use App\Models\AboutSection;
use App\Models\AboutSetting;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $hero         = HeroSection::where('is_active', true)->first();
        $about        = AboutSection::where('is_active', true)->first();
        $services     = Service::active()->orderBy('sort_order')->take(6)->get();
        $trainers     = Trainer::active()->orderBy('sort_order')->take(4)->get();
        $plans        = MembershipPlan::active()->orderBy('sort_order')->get();
        $testimonials = Testimonial::active()->orderBy('sort_order')->get();
        $galleries    = Gallery::active()->take(8)->get();

        return view('frontend.home', compact(
            'hero', 'about', 'services', 'trainers', 'plans', 'testimonials', 'galleries'
        ));
    }

    public function about()
    {
        $about    = AboutSetting::where('is_active', true)->first() ?? new AboutSetting([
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
        $trainers = Trainer::active()->get();

        return view('frontend.about', compact('about', 'trainers'));
    }

    public function services()
    {
        $services = Service::active()->get();
        return view('frontend.services', compact('services'));
    }

    public function trainers()
    {
        $trainers = Trainer::active()->get();
        return view('frontend.trainers', compact('trainers'));
    }

    public function membership()
    {
        $plans = MembershipPlan::active()->get();
        return view('frontend.membership', compact('plans'));
    }

    public function gallery()
    {
        $galleries = Gallery::active()->get();
        $categories = Gallery::active()->distinct()->pluck('category')->filter()->values();
        return view('frontend.gallery', compact('galleries', 'categories'));
    }

    public function contact()
    {
        return view('frontend.contact');
    }

    public function contactSubmit(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:150',
            'phone'   => 'nullable|string|max:20',
            'subject' => 'nullable|string|max:200',
            'message' => 'required|string|max:2000',
        ]);

        \App\Models\ContactMessage::create($validated);

        return back()->with('success', 'Your message has been sent successfully! We will contact you soon.');
    }

    public function showPage($slug)
    {
        $page = Page::active()->where('slug', $slug)->firstOrFail();
        return view('frontend.page', compact('page'));
    }
}
