@extends('layouts.admin')
@section('title', 'Edit Trainer')
@section('page_title', 'Edit Trainer')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 style="color:#fff;font-weight:800;margin:0;">Edit Trainer: {{ $trainer->name }}</h5>
    <a href="{{ route('admin.trainers.index') }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i>Back</a>
</div>

<div class="admin-card">
    <form action="{{ route('admin.trainers.update', $trainer) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Full Name *</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $trainer->name) }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Designation *</label>
                <input type="text" name="designation" class="form-control" value="{{ old('designation', $trainer->designation) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Experience</label>
                <input type="text" name="experience" class="form-control" value="{{ old('experience', $trainer->experience) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Photo</label>
                @if($trainer->photo)
                <div class="mb-2"><img src="{{ asset('uploads/trainers/'.$trainer->photo) }}" style="width:70px;height:70px;border-radius:50%;object-fit:cover;border:2px solid #e63946;"></div>
                @endif
                <input type="file" name="photo" class="form-control" data-preview="photoPreview" accept="image/*">
                <img id="photoPreview" src="" style="display:none;margin-top:8px;width:70px;height:70px;border-radius:50%;object-fit:cover;">
            </div>
            <div class="col-12">
                <label class="form-label">Bio</label>
                <textarea name="bio" class="form-control" rows="4">{{ old('bio', $trainer->bio) }}</textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label">Facebook URL</label>
                <input type="url" name="facebook" class="form-control" value="{{ old('facebook', $trainer->facebook) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Instagram URL</label>
                <input type="url" name="instagram" class="form-control" value="{{ old('instagram', $trainer->instagram) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Twitter URL</label>
                <input type="url" name="twitter" class="form-control" value="{{ old('twitter', $trainer->twitter) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Sort Order</label>
                <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $trainer->sort_order) }}">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" {{ $trainer->is_active ? 'checked' : '' }}>
                    <label class="form-check-label text-white" for="is_active">Active</label>
                </div>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn-admin-primary"><i class="fas fa-save me-1"></i>Update Trainer</button>
            <a href="{{ route('admin.trainers.index') }}" class="btn btn-sm btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
