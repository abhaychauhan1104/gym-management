@extends('layouts.admin')
@section('title', 'Edit Page')
@section('page_title', 'Manage Pages - Edit Page')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 style="color:#fff;font-weight:800;margin:0;">Edit Page: {{ $page->title }}</h4>
        <p class="text-muted mb-0" style="font-size:0.85rem;">Update details, content, or SEO settings for this page.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('page.show', $page->slug) }}" target="_blank" class="btn-admin-outline" title="View Live Page">
            <i class="fas fa-external-link-alt me-1"></i> View Live
        </a>
        <a href="{{ route('admin.pages.index') }}" class="btn-admin-outline">
            <i class="fas fa-arrow-left me-1"></i> Back to All Pages
        </a>
    </div>
</div>

<div class="admin-card">
    <form action="{{ route('admin.pages.update', $page) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-md-8">
                <div class="mb-3">
                    <label for="title" class="form-label">Page Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $page->title) }}" required>
                    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="col-md-4">
                <div class="mb-3">
                    <label for="slug" class="form-label">URL Slug <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('slug') is-invalid @enderror" id="slug" name="slug" value="{{ old('slug', $page->slug) }}" required>
                    @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="col-12">
                <div class="mb-3">
                    <label for="content" class="form-label">Page Content</label>
                    <textarea class="form-control @error('content') is-invalid @enderror" id="content" name="content" rows="12" placeholder="Write page content (HTML supported)...">{{ old('content', $page->content) }}</textarea>
                    @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="col-12"><hr style="border-color:var(--border);"></div>

            <h6 style="color:#fff;font-weight:700;">SEO Settings</h6>

            <div class="col-md-6">
                <div class="mb-3">
                    <label for="meta_title" class="form-label">Meta Title</label>
                    <input type="text" class="form-control @error('meta_title') is-invalid @enderror" id="meta_title" name="meta_title" value="{{ old('meta_title', $page->meta_title) }}" placeholder="Meta title for search engines...">
                    @error('meta_title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label for="meta_description" class="form-label">Meta Description</label>
                    <input type="text" class="form-control @error('meta_description') is-invalid @enderror" id="meta_description" name="meta_description" value="{{ old('meta_description', $page->meta_description) }}" placeholder="Short meta description...">
                    @error('meta_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="col-12">
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" {{ old('is_active', $page->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label text-white" for="is_active">Publish Page (Active)</label>
                </div>
            </div>

            <div class="col-12 mt-4">
                <button type="submit" class="btn-admin-primary me-2">
                    <i class="fas fa-save me-1"></i> Update Page
                </button>
                <a href="{{ route('admin.pages.index') }}" class="btn-admin-outline">Cancel</a>
            </div>
        </div>
    </form>
</div>
@endsection
