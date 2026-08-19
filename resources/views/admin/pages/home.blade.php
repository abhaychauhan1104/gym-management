@extends('layouts.admin')
@section('title', 'Manage Home Page')
@section('page_title', 'Manage Pages - Home Page')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <h4 style="color:#fff;font-weight:800;margin:0;"><i class="fas fa-home me-2 text-danger"></i>Manage Home Page Sections</h4>
        <p class="text-muted mb-0" style="font-size:0.85rem;">Configure Hero section, About section, stats counter, and SEO for your main landing page.</p>
    </div>
    <a href="{{ route('home') }}" target="_blank" class="btn-admin-outline">
        <i class="fas fa-external-link-alt me-1"></i> View Live Home Page
    </a>
</div>

<form action="{{ route('admin.pages.home.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    {{-- 1. HERO SECTION SETTINGS --}}
    <div class="admin-card mb-4">
        <div class="admin-card-header">
            <h5 class="admin-card-title"><i class="fas fa-fire me-2 text-danger"></i>1. Hero Banner Section</h5>
        </div>
        <div class="row g-3">
            <div class="col-md-4">
                <div class="mb-3">
                    <label for="hero_badge_text" class="form-label">Hero Badge Text</label>
                    <input type="text" class="form-control" id="hero_badge_text" name="hero_badge_text" value="{{ old('hero_badge_text', $hero->badge_text ?? 'No.1 Fitness Center') }}">
                </div>
            </div>
            <div class="col-md-8">
                <div class="row g-2">
                    <div class="col-4">
                        <label for="hero_title_line1" class="form-label">Title Line 1</label>
                        <input type="text" class="form-control" id="hero_title_line1" name="hero_title_line1" value="{{ old('hero_title_line1', $hero->title_line1 ?? 'BUILD YOUR') }}">
                    </div>
                    <div class="col-4">
                        <label for="hero_title_highlight" class="form-label">Title Highlight (Red)</label>
                        <input type="text" class="form-control" id="hero_title_highlight" name="hero_title_highlight" value="{{ old('hero_title_highlight', $hero->title_highlight ?? 'PERFECT') }}">
                    </div>
                    <div class="col-4">
                        <label for="hero_title_line2" class="form-label">Title Line 2</label>
                        <input type="text" class="form-control" id="hero_title_line2" name="hero_title_line2" value="{{ old('hero_title_line2', $hero->title_line2 ?? 'BODY') }}">
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="mb-3">
                    <label for="hero_subtitle" class="form-label">Hero Subtitle</label>
                    <textarea class="form-control" id="hero_subtitle" name="hero_subtitle" rows="2">{{ old('hero_subtitle', $hero->subtitle ?? '') }}</textarea>
                </div>
            </div>

            <div class="col-md-3">
                <label for="hero_btn1_text" class="form-label">Button 1 Text</label>
                <input type="text" class="form-control" id="hero_btn1_text" name="hero_btn1_text" value="{{ old('hero_btn1_text', $hero->btn1_text ?? 'Get Started') }}">
            </div>
            <div class="col-md-3">
                <label for="hero_btn1_link" class="form-label">Button 1 Link Route/URL</label>
                <input type="text" class="form-control" id="hero_btn1_link" name="hero_btn1_link" value="{{ old('hero_btn1_link', $hero->btn1_link ?? '/membership') }}">
            </div>
            <div class="col-md-3">
                <label for="hero_btn2_text" class="form-label">Button 2 Text</label>
                <input type="text" class="form-control" id="hero_btn2_text" name="hero_btn2_text" value="{{ old('hero_btn2_text', $hero->btn2_text ?? 'Learn More') }}">
            </div>
            <div class="col-md-3">
                <label for="hero_btn2_link" class="form-label">Button 2 Link Route/URL</label>
                <input type="text" class="form-control" id="hero_btn2_link" name="hero_btn2_link" value="{{ old('hero_btn2_link', $hero->btn2_link ?? '/about') }}">
            </div>

            {{-- Hero Stats --}}
            <div class="col-12 mt-3"><h6 class="text-white font-weight-bold">Hero Counter Stats</h6></div>
            <div class="col-md-4">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-dark text-secondary border-secondary">Stat 1</span>
                    <input type="text" name="hero_stat1_num" class="form-control" placeholder="500+" value="{{ old('hero_stat1_num', $hero->stat1_num ?? '500+') }}">
                    <input type="text" name="hero_stat1_label" class="form-control" placeholder="Members" value="{{ old('hero_stat1_label', $hero->stat1_label ?? 'Members') }}">
                </div>
            </div>
            <div class="col-md-4">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-dark text-secondary border-secondary">Stat 2</span>
                    <input type="text" name="hero_stat2_num" class="form-control" placeholder="20+" value="{{ old('hero_stat2_num', $hero->stat2_num ?? '20+') }}">
                    <input type="text" name="hero_stat2_label" class="form-control" placeholder="Trainers" value="{{ old('hero_stat2_label', $hero->stat2_label ?? 'Trainers') }}">
                </div>
            </div>
            <div class="col-md-4">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-dark text-secondary border-secondary">Stat 3</span>
                    <input type="text" name="hero_stat3_num" class="form-control" placeholder="10+" value="{{ old('hero_stat3_num', $hero->stat3_num ?? '10+') }}">
                    <input type="text" name="hero_stat3_label" class="form-control" placeholder="Years" value="{{ old('hero_stat3_label', $hero->stat3_label ?? 'Years') }}">
                </div>
            </div>

            <div class="col-md-12 mt-3">
                <label for="hero_image" class="form-label">Hero Banner Image</label>
                <div class="d-flex align-items-center gap-3">
                    @if(isset($hero->image_url))
                        <img src="{{ $hero->image_url }}" alt="Hero Image" style="width:100px;height:70px;object-fit:cover;" class="rounded border border-secondary">
                    @endif
                    <input type="file" class="form-control" id="hero_image" name="hero_image" accept="image/*">
                </div>
            </div>
        </div>
    </div>

    {{-- 2. ABOUT SECTION SETTINGS --}}
    <div class="admin-card mb-4">
        <div class="admin-card-header">
            <h5 class="admin-card-title"><i class="fas fa-info-circle me-2 text-danger"></i>2. About Preview Section</h5>
        </div>
        <div class="row g-3">
            <div class="col-md-4">
                <label for="about_subtitle" class="form-label">Sub Heading</label>
                <input type="text" class="form-control" id="about_subtitle" name="about_subtitle" value="{{ old('about_subtitle', $about->subtitle ?? 'About FitZone') }}">
            </div>
            <div class="col-md-4">
                <label for="about_title_main" class="form-label">Main Title</label>
                <input type="text" class="form-control" id="about_title_main" name="about_title_main" value="{{ old('about_title_main', $about->title_main ?? 'WE ARE MORE THAN') }}">
            </div>
            <div class="col-md-4">
                <label for="about_title_highlight" class="form-label">Title Highlight (Red)</label>
                <input type="text" class="form-control" id="about_title_highlight" name="about_title_highlight" value="{{ old('about_title_highlight', $about->title_highlight ?? 'A GYM') }}">
            </div>

            <div class="col-md-6">
                <label for="about_description_1" class="form-label">Paragraph 1</label>
                <textarea class="form-control" id="about_description_1" name="about_description_1" rows="3">{{ old('about_description_1', $about->description_1 ?? '') }}</textarea>
            </div>
            <div class="col-md-6">
                <label for="about_description_2" class="form-label">Paragraph 2</label>
                <textarea class="form-control" id="about_description_2" name="about_description_2" rows="3">{{ old('about_description_2', $about->description_2 ?? '') }}</textarea>
            </div>

            <div class="col-md-4">
                <label for="about_badge_num" class="form-label">Badge Number / Text</label>
                <input type="text" class="form-control" id="about_badge_num" name="about_badge_num" value="{{ old('about_badge_num', $about->badge_num ?? '10+') }}">
            </div>
            <div class="col-md-8">
                <label for="about_badge_label" class="form-label">Badge Sublabel</label>
                <input type="text" class="form-control" id="about_badge_label" name="about_badge_label" value="{{ old('about_badge_label', $about->badge_label ?? 'Years of Excellence') }}">
            </div>

            <div class="col-md-12">
                <label for="about_image" class="form-label">About Section Image</label>
                <div class="d-flex align-items-center gap-3">
                    @if(isset($about->image_url))
                        <img src="{{ $about->image_url }}" alt="About Image" style="width:100px;height:70px;object-fit:cover;" class="rounded border border-secondary">
                    @endif
                    <input type="file" class="form-control" id="about_image" name="about_image" accept="image/*">
                </div>
            </div>
        </div>
    </div>

    {{-- 3. SEO METADATA --}}
    <div class="admin-card mb-4">
        <div class="admin-card-header">
            <h5 class="admin-card-title"><i class="fas fa-search me-2 text-danger"></i>3. Home Page SEO Metadata</h5>
        </div>
        <div class="row g-3">
            <div class="col-md-4">
                <label for="title" class="form-label">Admin Title</label>
                <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $page->title ?? 'Home Page') }}" required>
            </div>
            <div class="col-md-4">
                <label for="meta_title" class="form-label">Meta Title</label>
                <input type="text" class="form-control" id="meta_title" name="meta_title" value="{{ old('meta_title', $page->meta_title ?? 'FitZone – Premium Gym & Fitness Center') }}">
            </div>
            <div class="col-md-4">
                <label for="meta_description" class="form-label">Meta Description</label>
                <input type="text" class="form-control" id="meta_description" name="meta_description" value="{{ old('meta_description', $page->meta_description ?? '') }}">
            </div>
        </div>
    </div>

    {{-- QUICK MODULE LINKS --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="admin-card text-center p-3">
                <i class="fas fa-cogs text-danger mb-2" style="font-size:1.5rem;"></i>
                <h6 class="text-white">Services Module</h6>
                <a href="{{ route('admin.services.index') }}" class="btn btn-sm btn-outline-danger w-100 mt-2">Manage Services</a>
            </div>
        </div>
        <div class="col-md-3">
            <div class="admin-card text-center p-3">
                <i class="fas fa-user-tie text-danger mb-2" style="font-size:1.5rem;"></i>
                <h6 class="text-white">Trainers Module</h6>
                <a href="{{ route('admin.trainers.index') }}" class="btn btn-sm btn-outline-danger w-100 mt-2">Manage Trainers</a>
            </div>
        </div>
        <div class="col-md-3">
            <div class="admin-card text-center p-3">
                <i class="fas fa-id-card text-danger mb-2" style="font-size:1.5rem;"></i>
                <h6 class="text-white">Plans Module</h6>
                <a href="{{ route('admin.membership-plans.index') }}" class="btn btn-sm btn-outline-danger w-100 mt-2">Manage Plans</a>
            </div>
        </div>
        <div class="col-md-3">
            <div class="admin-card text-center p-3">
                <i class="fas fa-quote-left text-danger mb-2" style="font-size:1.5rem;"></i>
                <h6 class="text-white">Testimonials Module</h6>
                <a href="{{ route('admin.testimonials.index') }}" class="btn btn-sm btn-outline-danger w-100 mt-2">Manage Testimonials</a>
            </div>
        </div>
    </div>

    <div class="mb-4">
        <button type="submit" class="btn-admin-primary btn-lg">
            <i class="fas fa-save me-2"></i> Save & Publish All Home Page Changes
        </button>
    </div>
</form>
@endsection
