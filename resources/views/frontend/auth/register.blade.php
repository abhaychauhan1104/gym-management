@extends('layouts.app')
@section('title', 'Member Registration')
@section('content')

<div class="page-hero" style="background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.95)), url('https://images.unsplash.com/photo-1540575467063-178a50c2df87?q=80&w=1200&auto=format&fit=crop') no-repeat center center/cover; padding: 80px 0 40px 0;">
    <div class="container text-center position-relative" style="z-index:2;">
        <h1 class="page-hero-title">CREATE <span class="text-danger">ACCOUNT</span></h1>
    </div>
</div>

<section class="py-5 d-flex align-items-center justify-content-center" style="min-height: 60vh; position: relative; overflow: hidden;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5 animated">
                <div class="card bg-dark-2 border border-secondary border-opacity-10 rounded-4 p-4 p-md-5 shadow-lg position-relative" style="z-index: 5;">
                    <div class="text-center mb-4">
                        <i class="fas fa-user-plus text-danger fs-1 mb-3"></i>
                        <h3 class="text-white fw-bold">Start Your Journey</h3>
                        <p class="text-secondary small">Sign up today and get access to classes, plans and expert training.</p>
                    </div>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <!-- Full Name -->
                        <div class="mb-3">
                            <label for="name" class="form-label text-secondary">Full Name</label>
                            <input type="text" name="name" id="name" 
                                   class="form-control bg-dark border-secondary border-opacity-10 text-white rounded-3 @error('name') is-invalid @enderror" 
                                   placeholder="John Doe" 
                                   value="{{ old('name') }}" required autofocus>
                            @error('name')
                                <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email Address -->
                        <div class="mb-3">
                            <label for="email" class="form-label text-secondary">Email Address</label>
                            <input type="email" name="email" id="email" 
                                   class="form-control bg-dark border-secondary border-opacity-10 text-white rounded-3 @error('email') is-invalid @enderror" 
                                   placeholder="name@example.com" 
                                   value="{{ old('email') }}" required>
                            @error('email')
                                <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <label for="password" class="form-label text-secondary">Password</label>
                            <input type="password" name="password" id="password" 
                                   class="form-control bg-dark border-secondary border-opacity-10 text-white rounded-3 @error('password') is-invalid @enderror" 
                                   placeholder="••••••••" required>
                            @error('password')
                                <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Confirm Password -->
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label text-secondary">Confirm Password</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" 
                                   class="form-control bg-dark border-secondary border-opacity-10 text-white rounded-3" 
                                   placeholder="••••••••" required>
                        </div>

                        <!-- Referral Code (Optional) -->
                        <div class="mb-4">
                            <label for="referral_code" class="form-label text-secondary d-flex justify-content-between">
                                <span>Referral Code (Optional)</span>
                                <span class="text-danger small"><i class="fas fa-gift me-1"></i>Bonus on Plan Purchase</span>
                            </label>
                            <input type="text" name="referral_code" id="referral_code" 
                                   class="form-control bg-dark border-secondary border-opacity-10 text-white rounded-3 font-monospace" 
                                   placeholder="e.g. FIT8X9A2Z" 
                                   value="{{ old('referral_code', request('ref') ?? session('referrer_code')) }}">
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-danger w-100 rounded-pill py-3 fw-bold mb-4">
                            <i class="fas fa-check-circle me-2"></i>Create Account
                        </button>

                        <!-- Toggle Link -->
                        <div class="text-center text-secondary small">
                            Already have an account? <a href="{{ route('login') }}" class="text-danger fw-bold text-decoration-none ms-1">Login Here</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
