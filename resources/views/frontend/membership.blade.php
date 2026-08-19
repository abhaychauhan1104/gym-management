@extends('layouts.app')
@section('title', 'Membership Plans')
@section('content')

{{-- Hero Banner --}}
<div class="page-hero" style="background: linear-gradient(rgba(0, 0, 0, 0.75), rgba(0, 0, 0, 0.9)), url('https://images.unsplash.com/photo-1540575467063-178a50c2df87?q=80&w=1200&auto=format&fit=crop') no-repeat center center/cover; padding: 100px 0;">
    <div class="container text-center position-relative" style="z-index:2;">
        <h1 class="page-hero-title">MEMBERSHIP <span class="text-danger">PLANS</span></h1>
        <nav aria-label="breadcrumb" class="mt-2">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active text-danger">Membership</li>
            </ol>
        </nav>
    </div>
</div>

{{-- Pricing Section --}}
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <p class="section-subtitle">Flexible Pricing</p>
            <h2 class="section-title">CHOOSE YOUR <span class="text-danger">PLAN</span></h2>
            <div class="section-divider center"></div>
            <p class="text-secondary max-w-600 mx-auto">Get absolute access to top-tier training facilities, expert coaches, and customized workout systems designed to build results.</p>
        </div>

        <div class="row g-4 justify-content-center">
            @forelse($plans as $plan)
            <div class="col-lg-4 col-md-6 animated">
                <div class="card h-100 bg-dark-2 border @if($plan->is_featured) border-danger @else border-secondary border-opacity-10 @endif rounded-4 overflow-hidden pricing-card-premium position-relative">
                    @if($plan->is_featured)
                    <div class="position-absolute top-0 start-50 translate-middle-x bg-danger text-white px-4 py-1 rounded-bottom small fw-bold tracking-wider" style="font-size:0.75rem; letter-spacing:1px; z-index:10;">
                        MOST POPULAR
                    </div>
                    @endif
                    <div class="card-body p-4 p-xl-5 d-flex flex-column">
                        <div class="text-center mb-4">
                            <h4 class="text-white fw-bold mb-2">{{ $plan->name }}</h4>
                            <div class="display-4 text-danger fw-bold my-3">
                                <span class="fs-3 fw-normal">₹</span>{{ number_format($plan->price) }}<span class="fs-6 text-secondary fw-normal">/{{ $plan->duration }}</span>
                            </div>
                        </div>

                        <div class="section-divider center opacity-10 my-3"></div>

                        <ul class="list-unstyled my-4 flex-grow-1">
                            @foreach($plan->features_array as $feature)
                            <li class="text-secondary mb-3 d-flex align-items-center gap-3">
                                <i class="fas fa-check text-danger"></i>
                                <span>{{ $feature }}</span>
                            </li>
                            @endforeach
                        </ul>

                        <div class="mt-auto">
                            @auth
                            <a href="{{ route('payment.checkout', $plan->id) }}"
                                class="btn @if($plan->is_featured) btn-danger @else btn-outline-danger @endif w-100 rounded-pill py-3 fw-bold">
                                <i class="fas fa-credit-card me-2"></i>Buy Plan
                            </a>
                            @else
                            <a href="{{ route('login') }}"
                                class="btn @if($plan->is_featured) btn-danger @else btn-outline-danger @endif w-100 rounded-pill py-3 fw-bold">
                                <i class="fas fa-sign-in-alt me-2"></i>Login to Purchase
                            </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
            @empty
            @foreach([
            ['Basic','Monthly','999',false,['Access to Gym Floor','Locker Room','2 Group Classes/Week','Basic Equipment Use']],
            ['Standard','Monthly','1,999',true,['Unlimited Access','All Group Classes','1 PT Session/Week','Nutrition Plan','Sauna Access','App Tracking']],
            ['Premium','Monthly','3,999',false,['VIP 24/7 Access','Unlimited Classes','4 PT Sessions/Week','Custom Meal Plan','Sauna & Pool','Priority Booking','Guest Passes']]
            ] as $p)
            <div class="col-lg-4 col-md-6 animated">
                <div class="card h-100 bg-dark-2 border @if($p[3]) border-danger @else border-secondary border-opacity-10 @endif rounded-4 overflow-hidden pricing-card-premium position-relative">
                    @if($p[3])
                    <div class="position-absolute top-0 start-50 translate-middle-x bg-danger text-white px-4 py-1 rounded-bottom small fw-bold tracking-wider" style="font-size:0.75rem; letter-spacing:1px; z-index:10;">
                        MOST POPULAR
                    </div>
                    @endif
                    <div class="card-body p-4 p-xl-5 d-flex flex-column">
                        <div class="text-center mb-4">
                            <h4 class="text-white fw-bold mb-2">{{ $p[0] }}</h4>
                            <div class="display-4 text-danger fw-bold my-3">
                                <span class="fs-3 fw-normal">₹</span>{{ $p[2] }}<span class="fs-6 text-secondary fw-normal">/{{ $p[1] }}</span>
                            </div>
                        </div>

                        <div class="section-divider center opacity-10 my-3"></div>

                        <ul class="list-unstyled my-4 flex-grow-1">
                            @foreach($p[4] as $f)
                            <li class="text-secondary mb-3 d-flex align-items-center gap-3">
                                <i class="fas fa-check text-danger"></i>
                                <span>{{ $f }}</span>
                            </li>
                            @endforeach
                        </ul>

                        <div class="mt-auto">
                            <a href="{{ route('contact', ['subject' => 'Membership: ' . $p[0]]) }}"
                                class="btn @if($p[3]) btn-danger @else btn-outline-danger @endif w-100 rounded-pill py-3 fw-bold">
                                Join Now
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
            @endforelse
        </div>

        {{-- Additional Trust Factors --}}
        <div class="row mt-5 pt-4 g-4">
            @foreach([
            ['fas fa-check-double','No Hidden Fees','Transparent pricing with what you see is what you pay. No extra onboarding charges.'],
            ['fas fa-clock','Flexible Terms','Freeze or cancel anytime with standard notice. We value your commitment comfort.'],
            ['fas fa-shield-alt','Satisfaction Guaranteed','100% money-back guarantee in your first 7 days if our gym is not the perfect fit for you.']
            ] as $b)
            <div class="col-md-4 animated">
                <div class="d-flex gap-3 align-items-start p-4 bg-dark-2 rounded-4 border border-secondary border-opacity-10">
                    <div class="bg-danger text-white rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:50px; height:50px; font-size:1.3rem;">
                        <i class="{{ $b[0] }}"></i>
                    </div>
                    <div>
                        <h6 class="text-white fw-bold mb-1">{{ $b[1] }}</h6>
                        <p class="text-secondary small mb-0">{{ $b[2] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Custom Style for Pricing Cards --}}
<style>
    .pricing-card-premium {
        transition: all 0.3s ease-in-out;
    }

    .pricing-card-premium:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(230, 57, 70, 0.15);
    }
</style>

@endsection