@extends('layouts.admin')
@section('title', 'Upload Image')
@section('page_title', 'Upload Gallery Image')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 style="color:#fff;font-weight:800;margin:0;">Upload Gallery Image</h5>
    <a href="{{ route('admin.gallery.index') }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i>Back</a>
</div>
<div class="admin-card">
    <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" value="{{ old('title') }}" placeholder="e.g. Weight Room"></div>
            <div class="col-md-6"><label class="form-label">Category</label>
                <input type="text" name="category" class="form-control" value="{{ old('category') }}" placeholder="e.g. equipment, classes, exterior"></div>
            <div class="col-12"><label class="form-label">Image *</label>
                <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" data-preview="imgPreview" accept="image/*" required>
                @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <img id="imgPreview" src="" style="display:none;margin-top:10px;max-width:200px;border-radius:10px;border:2px solid #e63946;"></div>
            <div class="col-md-4"><label class="form-label">Sort Order</label>
                <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', 0) }}"></div>
            <div class="col-md-4 d-flex align-items-end"><div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" checked>
                <label class="form-check-label text-white" for="is_active">Active</label>
            </div></div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn-admin-primary"><i class="fas fa-upload me-1"></i>Upload Image</button>
            <a href="{{ route('admin.gallery.index') }}" class="btn btn-sm btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
