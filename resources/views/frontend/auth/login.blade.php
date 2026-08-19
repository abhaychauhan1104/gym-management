@extends('layouts.app')
@section('title', 'Member Login')
@section('content')

<div class="page-hero" style="background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.95)), url('https://images.unsplash.com/photo-1517838277536-f5f99be501cd?q=80&w=1200&auto=format&fit=crop') no-repeat center center/cover; padding: 80px 0 40px 0;">
    <div class="container text-center position-relative" style="z-index:2;">
        <h1 class="page-hero-title">MEMBER <span class="text-danger">LOGIN</span></h1>
    </div>
</div>

<section class="py-5 d-flex align-items-center justify-content-center" style="min-height: 60vh; position: relative; overflow: hidden;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 animated">
                <div class="card bg-dark-2 border border-secondary border-opacity-10 rounded-4 p-4 p-md-5 shadow-lg position-relative" style="z-index: 5;">
                    <div class="text-center mb-4">
                        <i class="fas fa-dumbbell text-danger fs-1 mb-3"></i>
                        <h3 class="text-white fw-bold">Welcome Back</h3>
                        <p class="text-secondary small">Enter your email and password to access your profile.</p>
                    </div>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <!-- Email Address -->
                        <div class="mb-3">
                            <label for="email" class="form-label text-secondary">Email Address</label>
                            <input type="email" name="email" id="email" 
                                   class="form-control bg-dark border-secondary border-opacity-10 text-white rounded-3 @error('email') is-invalid @enderror" 
                                   placeholder="name@example.com" 
                                   value="{{ old('email') }}" required autofocus>
                            @error('email')
                                <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="mb-4">
                            <label for="password" class="form-label text-secondary">Password</label>
                            <input type="password" name="password" id="password" 
                                   class="form-control bg-dark border-secondary border-opacity-10 text-white rounded-3 @error('password') is-invalid @enderror" 
                                   placeholder="••••••••" required>
                            @error('password')
                                <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Remember Me -->
                        <div class="form-check mb-4 d-flex align-items-center gap-2">
                            <input class="form-check-input bg-dark border-secondary border-opacity-25" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label text-secondary small" for="remember">
                                Remember me on this device
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-danger w-100 rounded-pill py-3 fw-bold mb-4">
                            <i class="fas fa-sign-in-alt me-2"></i>Sign In
                        </button>

                        <!-- Toggle Link -->
                        <div class="text-center text-secondary small">
                            Don't have an account? <a href="{{ route('register') }}" class="text-danger fw-bold text-decoration-none ms-1">Register Now</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
