@extends('layouts.app')
@section('title', 'About Us')
@section('meta_description', 'Learn about FitZone gym history, certified coaches, state of the art equipment, and mission.')

@section('content')

{{-- Hero Banner --}}
<div class="page-hero" style="background: linear-gradient(rgba(0, 0, 0, 0.75), rgba(0, 0, 0, 0.9)), url('https://images.unsplash.com/photo-1540575467063-178a50c2df87?q=80&w=1200&auto=format&fit=crop') no-repeat center center/cover; padding: 100px 0;">
    <div class="container text-center position-relative" style="z-index:2;">
        <h1 class="page-hero-title">ABOUT <span class="text-danger">US</span></h1>
        <nav aria-label="breadcrumb" class="mt-2">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active text-danger">About</li>
            </ol>
        </nav>
    </div>
</div>

{{-- Our Story --}}
<section class="py-5">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6 animated">
                <div class="position-relative">
                    <img src="{{ $about->story_image_url ?? 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=600&auto=format&fit=crop' }}" 
                         alt="FitZone Story" 
                         class="img-fluid rounded-4 shadow-lg border border-secondary border-opacity-25">
                    <div class="about-badge d-none d-md-block" style="position:absolute;bottom:-20px;right:-20px;background:#e63946;color:white;padding:1rem 1.5rem;border-radius:12px;text-align:center;">
                        <div style="font-family:'Bebas Neue',sans-serif;font-size:2.5rem;line-height:1;">EST. {{ $about->established_year ?? '2014' }}</div>
                        <div style="font-size:0.75rem;letter-spacing:2px;text-transform:uppercase;">{{ $about->experience_years ?? 10 }}+ Years of Success</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 animated">
                <p class="section-subtitle">Our Story</p>
                <h2 class="section-title">{{ $about->story_title ?? 'WE ARE FITZONE' }}</h2>
                <div class="section-divider"></div>
                <p class="text-secondary mb-3">{{ $about->story_text ?? 'Founded in 2014, FitZone has grown from a small local gym into one of the region\'s premier fitness destinations. Our commitment to excellence, innovation, and member satisfaction has driven every decision we\'ve made.' }}</p>
                <p class="text-secondary mb-4">{{ $about->story_text2 ?? 'We believe fitness is not just about physical transformation — it\'s about building confidence, discipline, and a healthier, happier life. Our holistic approach combines elite training, nutrition guidance, and community support.' }}</p>
                <div class="d-flex gap-3">
                    <a href="{{ route('contact') }}" class="btn-red"><i class="fas fa-paper-plane me-2"></i>Contact Us</a>
                    <a href="{{ route('membership') }}" class="btn-outline-red"><i class="fas fa-id-card me-2"></i>View Plans</a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Mission & Vision --}}
<section class="bg-dark-2 py-5">
    <div class="container">
        <div class="text-center mb-5">
            <p class="section-subtitle">Core Pillars</p>
            <h2 class="section-title">MISSION & <span class="text-danger">VISION</span></h2>
            <div class="section-divider center"></div>
        </div>
        <div class="row g-4">
            <div class="col-md-4 animated">
                <div class="service-card text-center h-100 p-4 border border-secondary border-opacity-10" style="background: rgba(255,255,255,0.02);">
                    <div class="service-icon mx-auto mb-3"><i class="fas fa-bullseye"></i></div>
                    <h5 class="text-white mb-3">Our Mission</h5>
                    <p class="text-secondary">{{ $about->mission_text ?? 'To empower every individual who walks through our doors with the resources, environment, and guidance needed to achieve their ultimate health and fitness goals.' }}</p>
                </div>
            </div>
            <div class="col-md-4 animated">
                <div class="service-card text-center h-100 p-4 border border-secondary border-opacity-10" style="background: rgba(255,255,255,0.02);">
                    <div class="service-icon mx-auto mb-3"><i class="fas fa-eye"></i></div>
                    <h5 class="text-white mb-3">Our Vision</h5>
                    <p class="text-secondary">{{ $about->vision_text ?? 'To be the leading premium fitness brand recognized for transforming lifestyles, cultivating healthy habits, and building vibrant local communities.' }}</p>
                </div>
            </div>
            <div class="col-md-4 animated">
                <div class="service-card text-center h-100 p-4 border border-secondary border-opacity-10" style="background: rgba(255,255,255,0.02);">
                    <div class="service-icon mx-auto mb-3"><i class="fas fa-heart"></i></div>
                    <h5 class="text-white mb-3">Core Values</h5>
                    <p class="text-secondary">{{ $about->values_text ?? 'Integrity, continuous self-improvement, respect, and a passion for premium client success are the core foundations behind every class and program we run.' }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Why Choose Us --}}
<section class="py-5">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6 animated">
                <p class="section-subtitle">Why Choose Us</p>
                <h2 class="section-title">THE FITZONE <span class="text-danger">DIFFERENCE</span></h2>
                <div class="section-divider"></div>
                <p class="text-secondary mb-4">We understand that choosing a gym is a big decision. Here are a few reasons why our members choose us and stay with us year after year.</p>
                <div class="mt-4">
                    @foreach([
                        ['fas fa-dumbbell','Premium Equipment','We house state-of-the-art cardiovascular and strength machines from top-tier brands.'],
                        ['fas fa-user-shield','Safe & Clean Environment','Our facility adheres to absolute cleanliness and regular sanitization cycles.'],
                        ['fas fa-clock','24/7 Unlimited Access','Train on your terms, any time of the day, matching your busy personal schedules.']
                    ] as $item)
                    <div class="why-item animated mb-3">
                        <div class="why-icon"><i class="{{ $item[0] }}"></i></div>
                        <div class="why-text">
                            <h6 class="text-white">{{ $item[1] }}</h6>
                            <p class="text-secondary mb-0">{{ $item[2] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-6 animated">
                <img src="https://images.unsplash.com/photo-1517838277536-f5f99be501cd?q=80&w=600&auto=format&fit=crop" 
                     alt="FitZone Features" 
                     class="img-fluid rounded-4 shadow-lg border border-secondary border-opacity-25">
            </div>
        </div>
    </div>
</section>

{{-- Statistics --}}
<div class="stats-section">
    <div class="container">
        <div class="row g-3">
            @foreach([
                [$about->active_members_count ?? 500, 'Active Members', 'fas fa-users'],
                [$about->expert_coaches_count ?? 20, 'Expert Coaches', 'fas fa-user-tie'],
                [$about->equipment_count ?? 50, 'Gym Equipments', 'fas fa-dumbbell'],
                [$about->experience_years ?? 10, 'Years Experience', 'fas fa-award']
            ] as $s)
            <div class="col-6 col-md-3">
                <div class="stat-item text-center">
                    <i class="{{ $s[2] }} text-danger mb-3" style="font-size:1.8rem;"></i>
                    <div class="stat-num text-white" data-count="{{ $s[0] }}" data-suffix="+">{{ $s[0] }}+</div>
                    <div class="stat-label text-secondary mt-1">{{ $s[1] }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

@endsection
