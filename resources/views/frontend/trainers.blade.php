@extends('layouts.app')
@section('title', 'Our Trainers')
@section('content')

{{-- Hero Banner --}}
<div class="page-hero" style="background: linear-gradient(rgba(0, 0, 0, 0.75), rgba(0, 0, 0, 0.9)), url('https://images.unsplash.com/photo-1540575467063-178a50c2df87?q=80&w=1200&auto=format&fit=crop') no-repeat center center/cover; padding: 100px 0;">
    <div class="container text-center position-relative" style="z-index:2;">
        <h1 class="page-hero-title">OUR <span class="text-danger">TRAINERS</span></h1>
        <nav aria-label="breadcrumb" class="mt-2">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active text-danger">Trainers</li>
            </ol>
        </nav>
    </div>
</div>

{{-- Expert Coaching Section --}}
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <p class="section-subtitle">Expert Coaching</p>
            <h2 class="section-title">CERTIFIED <span class="text-danger">PROFESSIONALS</span></h2>
            <div class="section-divider center"></div>
            <p class="text-secondary max-w-600 mx-auto">Our trainers are handpicked for their expertise, passion, and proven track record of helping people transform their lives.</p>
        </div>
        
        <div class="row g-4 justify-content-center">
            @forelse($trainers as $trainer)
            <div class="col-lg-3 col-md-6 animated">
                <div class="card h-100 bg-dark-2 border border-secondary border-opacity-10 rounded-4 overflow-hidden trainer-card-premium">
                    <div class="trainer-img-container position-relative overflow-hidden" style="height: 350px;">
                        <img src="{{ $trainer->photo_url }}" 
                             alt="{{ $trainer->name }}" 
                             class="w-100 h-100 object-fit-cover trainer-photo transition-all">
                        <div class="trainer-social-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center opacity-0 transition-all" style="background: rgba(0,0,0,0.6);">
                            <div class="d-flex gap-2">
                                @if($trainer->facebook)
                                    <a href="{{ $trainer->facebook }}" target="_blank" class="btn btn-outline-danger btn-circle"><i class="fab fa-facebook-f"></i></a>
                                @endif
                                @if($trainer->instagram)
                                    <a href="{{ $trainer->instagram }}" target="_blank" class="btn btn-outline-danger btn-circle"><i class="fab fa-instagram"></i></a>
                                @endif
                                @if($trainer->twitter)
                                    <a href="{{ $trainer->twitter }}" target="_blank" class="btn btn-outline-danger btn-circle"><i class="fab fa-twitter"></i></a>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-4 text-center">
                        <h5 class="text-white mb-1">{{ $trainer->name }}</h5>
                        <div class="text-danger small mb-3" style="letter-spacing: 1px; text-transform: uppercase;">{{ $trainer->designation }}</div>
                        <div class="d-flex justify-content-center align-items-center gap-2 mb-0">
                            <span class="badge bg-danger rounded-pill px-3 py-2"><i class="fas fa-history me-1"></i>{{ $trainer->experience }} Exp</span>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <p class="text-secondary">No trainers found. Check back soon!</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

{{-- Custom Style for Trainer Cards --}}
<style>
.trainer-card-premium {
    transition: all 0.3s ease;
}
.trainer-card-premium:hover {
    transform: translateY(-8px);
    border-color: #e63946 !important;
    box-shadow: 0 12px 24px rgba(230, 57, 70, 0.15);
}
.trainer-photo {
    transition: transform 0.5s ease;
}
.trainer-card-premium:hover .trainer-photo {
    transform: scale(1.1);
}
.trainer-social-overlay {
    transition: all 0.3s ease;
}
.trainer-card-premium:hover .trainer-social-overlay {
    opacity: 1 !important;
}
.btn-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0;
    transition: all 0.3s ease;
}
.btn-circle:hover {
    background: #e63946;
    border-color: #e63946;
    color: #fff;
    transform: translateY(-3px);
}
</style>

{{-- Join Team CTA --}}
<section class="cta-section" style="background: linear-gradient(rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.95)), url('https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?q=80&w=1200&auto=format&fit=crop') no-repeat center center/cover;">
    <div class="container text-center py-5">
        <h2 class="cta-title">WANT TO <span class="text-danger">JOIN OUR TEAM?</span></h2>
        <p class="text-secondary mt-3 mb-4">We are always looking for passionate, certified, and motivated fitness coaches to join our family.</p>
        <a href="{{ route('contact') }}" class="btn-red"><i class="fas fa-paper-plane me-2"></i>Apply Now</a>
    </div>
</section>
@endsection
