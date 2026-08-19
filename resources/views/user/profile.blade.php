@extends('layouts.user')
@section('title', 'Manage Profile')
@section('page_title', 'My Profile')

@section('content')
<div class="row g-4 justify-content-center">
    <div class="col-lg-8">
        <div class="user-card">
            <div class="user-card-header">
                <h6 class="user-card-title"><i class="fas fa-user-edit text-danger me-2"></i>Update Personal Details</h6>
            </div>
            
            <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row align-items-center mb-4">
                    <!-- Image Preview Column -->
                    <div class="col-md-3 text-center mb-3 mb-md-0">
                        <div class="mx-auto rounded-circle border border-secondary border-opacity-25 d-flex align-items-center justify-content-center overflow-hidden" 
                             style="width: 110px; height: 110px; background-color: #1a1a1a; position: relative;">
                            <img id="avatarPreview" 
                                 src="{{ session('user_photo') ? asset(session('user_photo')) : 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=150&auto=format&fit=crop' }}" 
                                 alt="Avatar Preview" 
                                 style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                    </div>
                    <!-- Image Upload Column -->
                    <div class="col-md-9">
                        <label for="photo" class="form-label text-secondary small fw-bold">Profile Picture</label>
                        <input type="file" name="photo" id="photo" class="form-control form-control-dark @error('photo') is-invalid @enderror" data-preview="avatarPreview">
                        <div class="text-secondary small mt-1">Allowed formats: JPG, PNG. Max size: 2MB.</div>
                        @error('photo')
                            <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <!-- Full Name -->
                    <div class="col-md-6">
                        <label for="name" class="form-label text-secondary small fw-bold">Full Name</label>
                        <input type="text" name="name" id="name" class="form-control form-control-dark @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email Address -->
                    <div class="col-md-6">
                        <label for="email" class="form-label text-secondary small fw-bold">Email Address</label>
                        <input type="email" name="email" id="email" class="form-control form-control-dark @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Phone Number -->
                    <div class="col-md-12">
                        <label for="phone" class="form-label text-secondary small fw-bold">Phone Number</label>
                        <input type="text" name="phone" id="phone" class="form-control form-control-dark @error('phone') is-invalid @enderror" value="{{ old('phone', session('user_phone', '+1 (555) 123-4567')) }}" placeholder="+1 (555) 123-4567">
                        @error('phone')
                            <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <button type="submit" class="btn-user-primary">
                    <i class="fas fa-save me-2"></i> Save Profile Details
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
