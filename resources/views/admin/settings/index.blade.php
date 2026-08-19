@extends('layouts.admin')
@section('title', 'Settings')
@section('page_title', 'Site Settings')
@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h6 class="admin-card-title">General Settings</h6>
    </div>
    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Site Name *</label>
                <input type="text" name="site_name" class="form-control" value="{{ old('site_name', $settings['site_name'] ?? 'FitZone Gym') }}" required></div>
            <div class="col-md-6"><label class="form-label">Contact Email *</label>
                <input type="email" name="site_email" class="form-control" value="{{ old('site_email', $settings['site_email'] ?? '') }}" required></div>
            <div class="col-md-6"><label class="form-label">Phone Number</label>
                <input type="text" name="site_phone" class="form-control" value="{{ old('site_phone', $settings['site_phone'] ?? '') }}" placeholder="+1 (800) 123-4567"></div>
            <div class="col-md-6"><label class="form-label">Opening Hours</label>
                <input type="text" name="opening_hours" class="form-control" value="{{ old('opening_hours', $settings['opening_hours'] ?? '') }}" placeholder="Mon-Fri: 5AM–11PM"></div>
            <div class="col-12"><label class="form-label">Address</label>
                <input type="text" name="site_address" class="form-control" value="{{ old('site_address', $settings['site_address'] ?? '') }}"></div>
            <div class="col-12"><label class="form-label">About Text</label>
                <textarea name="about_text" class="form-control" rows="4">{{ old('about_text', $settings['about_text'] ?? '') }}</textarea></div>

            <div class="col-12"><div style="border-bottom:1px solid rgba(255,255,255,0.07);padding-bottom:0.5rem;margin-bottom:0.5rem;"><span style="color:#e63946;font-weight:700;font-size:0.85rem;"><i class="fas fa-share-alt me-1"></i>Social Media Links</span></div></div>
            <div class="col-md-6"><label class="form-label"><i class="fab fa-facebook me-1 text-primary"></i>Facebook URL</label>
                <input type="url" name="facebook_url" class="form-control" value="{{ old('facebook_url', $settings['facebook_url'] ?? '') }}"></div>
            <div class="col-md-6"><label class="form-label"><i class="fab fa-instagram me-1" style="color:#e1306c;"></i>Instagram URL</label>
                <input type="url" name="instagram_url" class="form-control" value="{{ old('instagram_url', $settings['instagram_url'] ?? '') }}"></div>
            <div class="col-md-6"><label class="form-label"><i class="fab fa-twitter me-1" style="color:#1da1f2;"></i>Twitter URL</label>
                <input type="url" name="twitter_url" class="form-control" value="{{ old('twitter_url', $settings['twitter_url'] ?? '') }}"></div>
            <div class="col-md-6"><label class="form-label"><i class="fab fa-youtube me-1" style="color:#ff0000;"></i>YouTube URL</label>
                <input type="url" name="youtube_url" class="form-control" value="{{ old('youtube_url', $settings['youtube_url'] ?? '') }}"></div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn-admin-primary"><i class="fas fa-save me-1"></i>Save Settings</button>
        </div>
    </form>
</div>
@endsection
