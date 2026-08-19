@extends('layouts.admin')
@section('title', 'Edit Gallery Image')
@section('page_title', 'Edit Gallery Image')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 style="color:#fff;font-weight:800;margin:0;">Edit Gallery Image</h5>
    <a href="{{ route('admin.gallery.index') }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i>Back</a>
</div>
<div class="admin-card">
    <form action="{{ route('admin.gallery.update', $gallery) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $gallery->title) }}"></div>
            <div class="col-md-6"><label class="form-label">Category</label>
                <input type="text" name="category" class="form-control" value="{{ old('category', $gallery->category) }}"></div>
            <div class="col-12"><label class="form-label">Replace Image</label>
                <div class="mb-2"><img src="{{ asset('uploads/gallery/'.$gallery->image) }}" style="max-width:180px;border-radius:10px;border:2px solid #e63946;"></div>
                <input type="file" name="image" class="form-control" data-preview="imgPreview" accept="image/*">
                <img id="imgPreview" src="" style="display:none;margin-top:10px;max-width:180px;border-radius:10px;"></div>
            <div class="col-md-4"><label class="form-label">Sort Order</label>
                <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $gallery->sort_order) }}"></div>
            <div class="col-md-4 d-flex align-items-end"><div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" {{ $gallery->is_active ? 'checked' : '' }}>
                <label class="form-check-label text-white" for="is_active">Active</label>
            </div></div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn-admin-primary"><i class="fas fa-save me-1"></i>Update</button>
            <a href="{{ route('admin.gallery.index') }}" class="btn btn-sm btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
