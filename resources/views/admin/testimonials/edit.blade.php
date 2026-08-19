@extends('layouts.admin')
@section('title', 'Edit Testimonial')
@section('page_title', 'Edit Testimonial')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 style="color:#fff;font-weight:800;margin:0;">Edit: {{ $testimonial->name }}</h5>
    <a href="{{ route('admin.testimonials.index') }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i>Back</a>
</div>
<div class="admin-card">
    <form action="{{ route('admin.testimonials.update', $testimonial) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Name *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $testimonial->name) }}" required></div>
            <div class="col-md-6"><label class="form-label">Designation</label>
                <input type="text" name="designation" class="form-control" value="{{ old('designation', $testimonial->designation) }}"></div>
            <div class="col-md-6"><label class="form-label">Rating *</label>
                <select name="rating" class="form-select" required>
                    @for($i=5;$i>=1;$i--)<option value="{{ $i }}" {{ old('rating',$testimonial->rating)==$i?'selected':'' }}>{{ $i }} Star{{ $i>1?'s':'' }}</option>@endfor
                </select></div>
            <div class="col-md-6"><label class="form-label">Photo</label>
                @if($testimonial->photo)<div class="mb-2"><img src="{{ asset('uploads/testimonials/'.$testimonial->photo) }}" style="width:60px;height:60px;border-radius:50%;object-fit:cover;border:2px solid #e63946;"></div>@endif
                <input type="file" name="photo" class="form-control" data-preview="photoPreview" accept="image/*">
                <img id="photoPreview" src="" style="display:none;margin-top:8px;width:60px;height:60px;border-radius:50%;object-fit:cover;"></div>
            <div class="col-12"><label class="form-label">Message *</label>
                <textarea name="message" class="form-control" rows="4" required>{{ old('message', $testimonial->message) }}</textarea></div>
            <div class="col-md-3"><label class="form-label">Sort Order</label>
                <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $testimonial->sort_order) }}"></div>
            <div class="col-md-3 d-flex align-items-end"><div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" {{ $testimonial->is_active ? 'checked' : '' }}>
                <label class="form-check-label text-white" for="is_active">Active</label>
            </div></div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn-admin-primary"><i class="fas fa-save me-1"></i>Update</button>
            <a href="{{ route('admin.testimonials.index') }}" class="btn btn-sm btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
