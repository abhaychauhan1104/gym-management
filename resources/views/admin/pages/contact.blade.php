@extends('layouts.admin')
@section('title', 'Manage Contact Page')
@section('page_title', 'Manage Pages - Contact Us Page')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <h4 style="color:#fff;font-weight:800;margin:0;"><i class="fas fa-paper-plane me-2 text-danger"></i>Manage Contact Us Page</h4>
        <p class="text-muted mb-0" style="font-size:0.85rem;">Configure page header, SEO, and intro text for Contact Us page.</p>
    </div>
    <a href="{{ route('contact') }}" target="_blank" class="btn-admin-outline">
        <i class="fas fa-external-link-alt me-1"></i> View Live Contact Page
    </a>
</div>

<div class="admin-card">
    <form action="{{ route('admin.pages.contact.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-md-12">
                <div class="mb-3">
                    <label for="title" class="form-label">Page Heading Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $page->title) }}" required>
                    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label for="meta_title" class="form-label">Meta Title</label>
                    <input type="text" class="form-control @error('meta_title') is-invalid @enderror" id="meta_title" name="meta_title" value="{{ old('meta_title', $page->meta_title) }}">
                    @error('meta_title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label for="meta_description" class="form-label">Meta Description</label>
                    <input type="text" class="form-control @error('meta_description') is-invalid @enderror" id="meta_description" name="meta_description" value="{{ old('meta_description', $page->meta_description) }}">
                    @error('meta_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="col-12">
                <div class="mb-3">
                    <label for="content" class="form-label">Contact Intro / Hours Notice</label>
                    <textarea class="form-control @error('content') is-invalid @enderror" id="content" name="content" rows="6" placeholder="Intro message or opening hours notice...">{{ old('content', $page->content) }}</textarea>
                    @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="col-12 mt-4 d-flex justify-content-between align-items-center">
                <button type="submit" class="btn-admin-primary">
                    <i class="fas fa-save me-1"></i> Update Contact Page
                </button>
                <a href="{{ route('admin.contact-messages.index') }}" class="btn btn-sm btn-outline-danger">
                    <i class="fas fa-inbox me-1"></i> View Received Contact Messages
                </a>
            </div>
        </div>
    </form>
</div>
@endsection
