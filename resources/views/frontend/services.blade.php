@extends('layouts.app')
@section('title', 'Our Services')
@section('content')

{{-- Hero Banner --}}
<div class="page-hero" style="background: linear-gradient(rgba(0, 0, 0, 0.75), rgba(0, 0, 0, 0.9)), url('https://images.unsplash.com/photo-1517838277536-f5f99be501cd?q=80&w=1200&auto=format&fit=crop') no-repeat center center/cover; padding: 100px 0;">
    <div class="container text-center position-relative" style="z-index:2;">
        <h1 class="page-hero-title">OUR <span class="text-danger">SERVICES</span></h1>
        <nav aria-label="breadcrumb" class="mt-2">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active text-danger">Services</li>
            </ol>
        </nav>
    </div>
</div>

{{-- Services Grid --}}
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <p class="section-subtitle">What We Offer</p>
            <h2 class="section-title">PREMIUM <span class="text-danger">PROGRAMS</span></h2>
            <div class="section-divider center"></div>
            <p class="text-secondary max-w-600 mx-auto">World-class fitness programs designed by certified professionals to maximize your physical performance and reach your goals.</p>
        </div>
        <div class="row g-4">
            @forelse($services as $service)
            <div class="col-lg-4 col-md-6 animated">
                <div class="card h-100 bg-dark-2 border border-secondary border-opacity-10 rounded-4 overflow-hidden service-card-premium">
                    <div class="card-body p-4 text-center">
                        <div class="service-icon-box mb-4 mx-auto">
                            <i class="{{ $service->icon ?? 'fas fa-dumbbell' }}"></i>
                        </div>
                        <h4 class="text-white mb-3">{{ $service->name }}</h4>
                        <p class="text-secondary mb-4">{{ $service->short_description }}</p>
                        @if($service->description)
                        <p class="text-muted small mb-4">{{ Str::limit($service->description, 120) }}</p>
                        @endif
                        <a href="{{ route('contact', ['subject' => 'Enquiry: ' . $service->name]) }}" class="btn btn-outline-danger btn-sm rounded-pill px-4">Enquire Now</a>
                    </div>
                </div>
            </div>
            @empty
            @foreach([
                ['Personal Training','fas fa-user-friends','Individualized coaching plans tailored to your specific goals, body type, and fitness level.'],
                ['Strength Training','fas fa-dumbbell','Build muscular strength and endurance with elite free weight and machine guidance.'],
                ['Cardio','fas fa-running','High energy cardiovascular workouts designed to improve oxygen delivery and burn fat.'],
                ['CrossFit','fas fa-fire-alt','High-intensity functional conditioning designed to build raw athletic capability.'],
                ['Yoga','fas fa-spa','Cultivate mindfulness, deep core strength, and total joint flexibility.'],
                ['Nutrition','fas fa-apple-alt','Customized dietary plans and tracking to complement your physical training.']
            ] as $s)
            <div class="col-lg-4 col-md-6 animated">
                <div class="card h-100 bg-dark-2 border border-secondary border-opacity-10 rounded-4 overflow-hidden service-card-premium">
                    <div class="card-body p-4 text-center">
                        <div class="service-icon-box mb-4 mx-auto">
                            <i class="{{ $s[1] }}"></i>
                        </div>
                        <h4 class="text-white mb-3">{{ $s[0] }}</h4>
                        <p class="text-secondary mb-4">{{ $s[2] }}</p>
                        <a href="{{ route('contact', ['subject' => 'Enquiry: ' . $s[0]]) }}" class="btn btn-outline-danger btn-sm rounded-pill px-4">Enquire Now</a>
                    </div>
                </div>
            </div>
            @endforeach
            @endforelse
        </div>
    </div>
</section>

{{-- Custom Style for Service Cards --}}
<style>
.service-card-premium {
    transition: all 0.3s ease-in-out;
}
.service-card-premium:hover {
    transform: translateY(-8px);
    border-color: #e63946 !important;
    box-shadow: 0 10px 20px rgba(230, 57, 70, 0.15);
}
.service-icon-box {
    width: 70px;
    height: 70px;
    background: rgba(230, 57, 70, 0.1);
    color: #e63946;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    transition: all 0.3s ease;
}
.service-card-premium:hover .service-icon-box {
    background: #e63946;
    color: #fff;
    transform: rotate(360deg);
}
</style>

{{-- Call to Action --}}
<section class="cta-section" style="background: linear-gradient(rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.95)), url('https://images.unsplash.com/photo-1541534741688-6078c6bfb5c5?q=80&w=1200&auto=format&fit=crop') no-repeat center center/cover;">
    <div class="container text-center py-5">
        <h2 class="cta-title">READY TO START <span class="text-danger">TRAINING?</span></h2>
        <p class="text-secondary mt-3 mb-4">Book a free session with our personal coaches and find the perfect plan for you.</p>
        <a href="{{ route('contact') }}" class="btn-red"><i class="fas fa-calendar-check me-2"></i>Book Free Trial</a>
    </div>
</section>
@endsection
