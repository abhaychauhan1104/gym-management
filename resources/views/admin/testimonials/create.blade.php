@extends('layouts.admin')
@section('title', 'Add Testimonial')
@section('page_title', 'Add Testimonial')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 style="color:#fff;font-weight:800;margin:0;">Add Testimonial</h5>
    <a href="{{ route('admin.testimonials.index') }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i>Back</a>
</div>
<div class="admin-card">
    <form action="{{ route('admin.testimonials.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Name *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required></div>
            <div class="col-md-6"><label class="form-label">Designation</label>
                <input type="text" name="designation" class="form-control" value="{{ old('designation') }}" placeholder="Member since 2 Years"></div>
            <div class="col-md-6"><label class="form-label">Rating (1-5) *</label>
                <select name="rating" class="form-select" required>
                    @for($i=5;$i>=1;$i--)<option value="{{ $i }}" {{ old('rating',5)==$i?'selected':'' }}>{{ $i }} Star{{ $i>1?'s':'' }}</option>@endfor
                </select></div>
            <div class="col-md-6"><label class="form-label">Photo</label>
                <input type="file" name="photo" class="form-control" data-preview="photoPreview" accept="image/*">
                <img id="photoPreview" src="" style="display:none;margin-top:8px;width:60px;height:60px;border-radius:50%;object-fit:cover;border:2px solid #e63946;"></div>
            <div class="col-12"><label class="form-label">Message *</label>
                <textarea name="message" class="form-control @error('message') is-invalid @enderror" rows="4" required>{{ old('message') }}</textarea>
                @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-3"><label class="form-label">Sort Order</label>
                <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', 0) }}"></div>
            <div class="col-md-3 d-flex align-items-end"><div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" checked>
                <label class="form-check-label text-white" for="is_active">Active</label>
            </div></div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn-admin-primary"><i class="fas fa-save me-1"></i>Save Testimonial</button>
            <a href="{{ route('admin.testimonials.index') }}" class="btn btn-sm btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
