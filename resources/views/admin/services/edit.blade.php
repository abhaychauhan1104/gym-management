@extends('layouts.admin')
@section('title', 'Edit Service')
@section('page_title', 'Edit Service')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 style="color:#fff;font-weight:800;margin:0;">Edit: {{ $service->name }}</h5>
    <a href="{{ route('admin.services.index') }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i>Back</a>
</div>
<div class="admin-card">
    <form action="{{ route('admin.services.update', $service) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Service Name *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $service->name) }}" required></div>
            <div class="col-md-6"><label class="form-label">Font Awesome Icon Class</label>
                <input type="text" name="icon" class="form-control" value="{{ old('icon', $service->icon) }}"></div>
            <div class="col-12"><label class="form-label">Short Description</label>
                <input type="text" name="short_description" class="form-control" value="{{ old('short_description', $service->short_description) }}"></div>
            <div class="col-12"><label class="form-label">Full Description</label>
                <textarea name="description" class="form-control" rows="5">{{ old('description', $service->description) }}</textarea></div>
            <div class="col-md-6"><label class="form-label">Image</label>
                @if($service->image)<div class="mb-2"><img src="{{ asset('uploads/services/'.$service->image) }}" style="max-width:120px;border-radius:8px;"></div>@endif
                <input type="file" name="image" class="form-control" data-preview="imgPreview" accept="image/*">
                <img id="imgPreview" src="" style="display:none;margin-top:8px;max-width:120px;border-radius:8px;"></div>
            <div class="col-md-3"><label class="form-label">Sort Order</label>
                <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $service->sort_order) }}"></div>
            <div class="col-md-3 d-flex align-items-end"><div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" {{ $service->is_active ? 'checked' : '' }}>
                <label class="form-check-label text-white" for="is_active">Active</label>
            </div></div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn-admin-primary"><i class="fas fa-save me-1"></i>Update Service</button>
            <a href="{{ route('admin.services.index') }}" class="btn btn-sm btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
