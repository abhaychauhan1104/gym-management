@extends('layouts.admin')
@section('title', 'Edit Plan')
@section('page_title', 'Edit Membership Plan')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 style="color:#fff;font-weight:800;margin:0;">Edit: {{ $membershipPlan->name }}</h5>
    <a href="{{ route('admin.membership-plans.index') }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i>Back</a>
</div>
<div class="admin-card">
    <form action="{{ route('admin.membership-plans.update', $membershipPlan) }}" method="POST">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Plan Name *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $membershipPlan->name) }}" required></div>
            <div class="col-md-3"><label class="form-label">Duration *</label>
                <input type="text" name="duration" class="form-control" value="{{ old('duration', $membershipPlan->duration) }}" required></div>
            <div class="col-md-3"><label class="form-label">Price ($) *</label>
                <input type="number" name="price" class="form-control" value="{{ old('price', $membershipPlan->price) }}" step="0.01" required></div>
            <div class="col-12"><label class="form-label">Features (one per line)</label>
                <textarea name="features" class="form-control" rows="8">{{ old('features', $membershipPlan->features) }}</textarea></div>
            <div class="col-md-3"><label class="form-label">Sort Order</label>
                <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $membershipPlan->sort_order) }}"></div>
            <div class="col-md-3 d-flex align-items-end gap-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" {{ $membershipPlan->is_featured ? 'checked' : '' }}>
                    <label class="form-check-label text-white" for="is_featured">Featured</label>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" {{ $membershipPlan->is_active ? 'checked' : '' }}>
                    <label class="form-check-label text-white" for="is_active">Active</label>
                </div>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn-admin-primary"><i class="fas fa-save me-1"></i>Update Plan</button>
            <a href="{{ route('admin.membership-plans.index') }}" class="btn btn-sm btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
