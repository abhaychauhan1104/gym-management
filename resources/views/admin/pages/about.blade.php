@extends('layouts.admin')
@section('title', 'Manage About Page')
@section('page_title', 'Manage Pages - About Us Page')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <h4 style="color:#fff;font-weight:800;margin:0;"><i class="fas fa-address-card me-2 text-danger"></i>Manage About Us Page Content</h4>
        <p class="text-muted mb-0" style="font-size:0.85rem;">Configure Our Story, Mission & Vision, Core Pillars, Statistics, and SEO for the About Us page.</p>
    </div>
    <a href="{{ route('about') }}" target="_blank" class="btn-admin-outline">
        <i class="fas fa-external-link-alt me-1"></i> View Live About Page
    </a>
</div>

<form action="{{ route('admin.pages.about.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    {{-- 1. STORY SECTION --}}
    <div class="admin-card mb-4">
        <div class="admin-card-header">
            <h5 class="admin-card-title"><i class="fas fa-book-open me-2 text-danger"></i>1. Our Story Section</h5>
        </div>
        <div class="row g-3">
            <div class="col-md-8">
                <label for="story_title" class="form-label">Story Heading Title</label>
                <input type="text" class="form-control" id="story_title" name="story_title" value="{{ old('story_title', $about->story_title ?? 'WE ARE FITZONE') }}" required>
            </div>
            <div class="col-md-4">
                <label for="established_year" class="form-label">Established Year (e.g. 2014)</label>
                <input type="text" class="form-control" id="established_year" name="established_year" value="{{ old('established_year', $about->established_year ?? '2014') }}">
            </div>

            <div class="col-md-6">
                <label for="story_text" class="form-label">Main Story Paragraph 1</label>
                <textarea class="form-control" id="story_text" name="story_text" rows="4">{{ old('story_text', $about->story_text ?? '') }}</textarea>
            </div>
            <div class="col-md-6">
                <label for="story_text2" class="form-label">Story Paragraph 2</label>
                <textarea class="form-control" id="story_text2" name="story_text2" rows="4">{{ old('story_text2', $about->story_text2 ?? '') }}</textarea>
            </div>

            <div class="col-12">
                <label for="story_image" class="form-label">Story Featured Image</label>
                <div class="d-flex align-items-center gap-3">
                    @if(isset($about->story_image_url))
                        <img src="{{ $about->story_image_url }}" alt="Story Image" style="width:100px;height:70px;object-fit:cover;" class="rounded border border-secondary">
                    @endif
                    <input type="file" class="form-control" id="story_image" name="story_image" accept="image/*">
                </div>
            </div>
        </div>
    </div>

    {{-- 2. MISSION, VISION & CORE VALUES --}}
    <div class="admin-card mb-4">
        <div class="admin-card-header">
            <h5 class="admin-card-title"><i class="fas fa-bullseye me-2 text-danger"></i>2. Mission, Vision & Core Values</h5>
        </div>
        <div class="row g-3">
            <div class="col-md-4">
                <label for="mission_text" class="form-label">Our Mission</label>
                <textarea class="form-control" id="mission_text" name="mission_text" rows="4">{{ old('mission_text', $about->mission_text ?? '') }}</textarea>
            </div>
            <div class="col-md-4">
                <label for="vision_text" class="form-label">Our Vision</label>
                <textarea class="form-control" id="vision_text" name="vision_text" rows="4">{{ old('vision_text', $about->vision_text ?? '') }}</textarea>
            </div>
            <div class="col-md-4">
                <label for="values_text" class="form-label">Core Values</label>
                <textarea class="form-control" id="values_text" name="values_text" rows="4">{{ old('values_text', $about->values_text ?? '') }}</textarea>
            </div>
        </div>
    </div>

    {{-- 3. COUNTER STATISTICS --}}
    <div class="admin-card mb-4">
        <div class="admin-card-header">
            <h5 class="admin-card-title"><i class="fas fa-chart-bar me-2 text-danger"></i>3. Key Counter Statistics</h5>
        </div>
        <div class="row g-3">
            <div class="col-md-3">
                <label for="active_members_count" class="form-label">Active Members Count</label>
                <input type="number" class="form-control" id="active_members_count" name="active_members_count" value="{{ old('active_members_count', $about->active_members_count ?? 500) }}">
            </div>
            <div class="col-md-3">
                <label for="expert_coaches_count" class="form-label">Expert Coaches Count</label>
                <input type="number" class="form-control" id="expert_coaches_count" name="expert_coaches_count" value="{{ old('expert_coaches_count', $about->expert_coaches_count ?? 20) }}">
            </div>
            <div class="col-md-3">
                <label for="equipment_count" class="form-label">Gym Equipments Count</label>
                <input type="number" class="form-control" id="equipment_count" name="equipment_count" value="{{ old('equipment_count', $about->equipment_count ?? 50) }}">
            </div>
            <div class="col-md-3">
                <label for="experience_years" class="form-label">Years Experience</label>
                <input type="number" class="form-control" id="experience_years" name="experience_years" value="{{ old('experience_years', $about->experience_years ?? 10) }}">
            </div>
        </div>
    </div>

    {{-- 4. PAGE SEO METADATA --}}
    <div class="admin-card mb-4">
        <div class="admin-card-header">
            <h5 class="admin-card-title"><i class="fas fa-search me-2 text-danger"></i>4. Page Meta & SEO</h5>
        </div>
        <div class="row g-3">
            <div class="col-md-4">
                <label for="title" class="form-label">Page Heading Title <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $page->title ?? 'About Us Page') }}" required>
            </div>
            <div class="col-md-4">
                <label for="meta_title" class="form-label">Meta Title</label>
                <input type="text" class="form-control" id="meta_title" name="meta_title" value="{{ old('meta_title', $page->meta_title ?? 'About Us - FitZone Gym') }}">
            </div>
            <div class="col-md-4">
                <label for="meta_description" class="form-label">Meta Description</label>
                <input type="text" class="form-control" id="meta_description" name="meta_description" value="{{ old('meta_description', $page->meta_description ?? '') }}">
            </div>
        </div>
    </div>

    <div class="mb-4">
        <button type="submit" class="btn-admin-primary btn-lg">
            <i class="fas fa-save me-2"></i> Save & Publish About Page Changes
        </button>
    </div>
</form>
@endsection
