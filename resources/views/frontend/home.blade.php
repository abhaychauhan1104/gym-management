@extends('layouts.app')

@section('title', $page->meta_title ?? 'Home - FitZone Gym')
@section('meta_description', $page->meta_description ?? 'FitZone – Premium gym with world-class trainers, modern equipment and affordable membership plans.')

@section('content')

{{-- HERO SECTION --}}
<section class="hero-section">
    <div class="container position-relative" style="z-index:2">
        <div class="row align-items-center min-vh-100 py-5">
            <div class="col-lg-6">
                <div class="hero-badge animated"><i class="fas fa-fire me-2"></i>{{ $hero->badge_text ?? 'No.1 Fitness Center' }}</div>
                <h1 class="hero-title animated">
                    {{ $hero->title_line1 ?? 'BUILD YOUR' }}
                    <span class="highlight">{{ $hero->title_highlight ?? 'PERFECT' }}</span>
                    {{ $hero->title_line2 ?? 'BODY' }}
                </h1>
                <p class="hero-subtitle animated mt-3">{{ $hero->subtitle ?? 'Transform your life with elite coaching, premium equipment, and a supportive community. Your fitness journey starts here.' }}</p>
                <div class="d-flex flex-wrap gap-3 mt-4 animated">
                    <a href="{{ !empty($hero->btn1_link) ? url($hero->btn1_link) : route('membership') }}" class="btn-red"><i class="fas fa-fire me-2"></i>{{ $hero->btn1_text ?? 'Get Started' }}</a>
                    <a href="{{ !empty($hero->btn2_link) ? url($hero->btn2_link) : route('about') }}" class="btn-outline-red"><i class="fas fa-play me-2"></i>{{ $hero->btn2_text ?? 'Learn More' }}</a>
                </div>
                <div class="hero-stats animated">
                    <div>
                        <div class="hero-stat-num" data-count="{{ preg_replace('/[^0-9]/', '', $hero->stat1_num ?? '500') }}" data-suffix="+">{{ $hero->stat1_num ?? '500+' }}</div>
                        <div class="hero-stat-label">{{ $hero->stat1_label ?? 'Members' }}</div>
                    </div>
                    <div>
                        <div class="hero-stat-num" data-count="{{ preg_replace('/[^0-9]/', '', $hero->stat2_num ?? '20') }}" data-suffix="+">{{ $hero->stat2_num ?? '20+' }}</div>
                        <div class="hero-stat-label">{{ $hero->stat2_label ?? 'Trainers' }}</div>
                    </div>
                    <div>
                        <div class="hero-stat-num" data-count="{{ preg_replace('/[^0-9]/', '', $hero->stat3_num ?? '10') }}" data-suffix="+">{{ $hero->stat3_num ?? '10+' }}</div>
                        <div class="hero-stat-label">{{ $hero->stat3_label ?? 'Years' }}</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-flex hero-img-wrap">
                <div class="hero-img-glow"></div>
                <div class="text-center" style="position:relative;z-index:2;">
                    <img src="{{ $hero->image_url ?? 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=600&auto=format&fit=crop' }}"
                        alt="FitZone Hero Image"
                        class="hero-img img-fluid rounded-3 border border-danger border-opacity-25"
                        style="max-width: 480px; filter: drop-shadow(0 0 20px rgba(230, 57, 70, 0.4));">
                </div>
            </div>
        </div>
    </div>
    <a href="#about" class="hero-scroll-btn">
        <span>SCROLL</span><i class="fas fa-chevron-down"></i>
    </a>
</section>

{{-- ABOUT PREVIEW --}}
<section class="py-5 bg-dark-2" id="about">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 animated">
                <div class="position-relative">
                    <img src="{{ $about->image_url ?? 'https://images.unsplash.com/photo-1517838277536-f5f99be501cd?q=80&w=600&auto=format&fit=crop' }}"
                        alt="About FitZone"
                        class="img-fluid rounded-4 border border-secondary border-opacity-25 shadow-lg">
                    <div class="about-badge d-none d-md-block" style="position:absolute;bottom:-20px;right:-20px;background:#e63946;color:white;padding:1rem 1.5rem;border-radius:12px;text-align:center;">
                        <div style="font-family:'Bebas Neue',sans-serif;font-size:2.5rem;line-height:1;">{{ $about->badge_num ?? '10+' }}</div>
                        <div style="font-size:0.75rem;letter-spacing:2px;text-transform:uppercase;">{{ $about->badge_label ?? 'Years of Excellence' }}</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 animated">
                <p class="section-subtitle">{{ $about->subtitle ?? 'About FitZone' }}</p>
                <h2 class="section-title">{{ $about->title_main ?? 'WE ARE MORE THAN' }} <span class="text-danger">{{ $about->title_highlight ?? 'A GYM' }}</span></h2>
                <div class="section-divider"></div>
                <p class="text-secondary mb-3">{{ $about->description_1 ?? 'FitZone is a premium fitness destination where science meets passion. We provide world-class facilities, certified trainers, and customized programs designed to help you reach your full potential.' }}</p>
                <p class="text-secondary mb-4">{{ $about->description_2 ?? 'Whether you\'re a beginner or an elite athlete, our cutting-edge equipment and expert guidance will take your performance to the next level.' }}</p>

                @if(!empty($about->features))
                <div class="row g-3 mb-4">
                    @foreach($about->features as $item)
                    <div class="col-12">
                        <div class="why-item">
                            <div class="why-icon"><i class="{{ $item['icon'] ?? 'fas fa-check-circle' }}"></i></div>
                            <div class="why-text">
                                <h6>{{ $item['title'] ?? '' }}</h6>
                                <p>{{ $item['desc'] ?? '' }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="row g-3 mb-4">
                    @foreach([['fas fa-medal','Certified Trainers','Expert professionals dedicated to your success'],['fas fa-cogs','Modern Equipment','State-of-the-art machines and facilities'],['fas fa-heart','Community','Supportive family that motivates every day']] as $item)
                    <div class="col-12">
                        <div class="why-item">
                            <div class="why-icon"><i class="{{ $item[0] }}"></i></div>
                            <div class="why-text">
                                <h6>{{ $item[1] }}</h6>
                                <p>{{ $item[2] }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif

                <a href="{{ !empty($about->btn_link) ? url($about->btn_link) : route('about') }}" class="btn-red">{{ $about->btn_text ?? 'Learn More About Us' }}</a>
            </div>
        </div>
    </div>
</section>

{{-- SERVICES --}}
<section>
    <div class="container">
        <div class="text-center mb-5">
            <p class="section-subtitle">What We Offer</p>
            <h2 class="section-title">OUR <span class="text-danger">SERVICES</span></h2>
            <div class="section-divider center"></div>
        </div>
        <div class="row g-4">
            @forelse($services as $service)
            <div class="col-lg-4 col-md-6 animated">
                <div class="service-card h-100">
                    <div class="service-icon"><i class="{{ $service->icon ?? 'fas fa-dumbbell' }}"></i></div>
                    <h5>{{ $service->name }}</h5>
                    <p>{{ $service->short_description }}</p>
                </div>
            </div>
            @empty
            @foreach([['fas fa-dumbbell','Strength Training','Build muscle and increase strength with our expert-guided weight training programs.'],['fas fa-running','Cardio Fitness','High-intensity cardio workouts to boost endurance and burn fat effectively.'],['fas fa-spa','Yoga & Wellness','Find balance and flexibility through guided yoga sessions for all levels.'],['fas fa-fire-alt','CrossFit','Push your limits with functional fitness combining strength and conditioning.'],['fas fa-person-swimming','Swimming','Olympic-size pool with professional swimming instruction for all ages.'],['fas fa-bicycle','Cycling','High-energy indoor cycling classes that simulate real road cycling challenges.']] as $s)
            <div class="col-lg-4 col-md-6 animated">
                <div class="service-card h-100">
                    <div class="service-icon"><i class="{{ $s[0] }}"></i></div>
                    <h5>{{ $s[1] }}</h5>
                    <p>{{ $s[2] }}</p>
                </div>
            </div>
            @endforeach
            @endforelse
        </div>
        <div class="text-center mt-5">
            <a href="{{ route('services') }}" class="btn-outline-red">View All Services</a>
        </div>
    </div>
</section>

{{-- WHY CHOOSE US --}}
<section class="bg-dark-2">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6 animated">
                <p class="section-subtitle">Why Choose Us</p>
                <h2 class="section-title">THE FITZONE <span class="text-danger">ADVANTAGE</span></h2>
                <div class="section-divider"></div>
                <div class="mt-4">
                    @foreach([['fas fa-star','World-Class Facilities','50,000 sq ft of premium space with the latest equipment and amenities.'],['fas fa-users-cog','Expert Trainers','All trainers are certified professionals with years of competitive experience.'],['fas fa-clock','24/7 Access','Train on your schedule with round-the-clock access for premium members.'],['fas fa-chart-line','Proven Results','Our members see real, measurable results through science-backed programming.'],['fas fa-shield-alt','Safe Environment','Clean, monitored facility with strict safety protocols and sanitization.']] as $item)
                    <div class="why-item animated">
                        <div class="why-icon"><i class="{{ $item[0] }}"></i></div>
                        <div class="why-text">
                            <h6>{{ $item[1] }}</h6>
                            <p>{{ $item[2] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-6 animated">
                <div style="background:linear-gradient(135deg,#111,#1a1a1a);border-radius:16px;padding:2.5rem;border:1px solid rgba(255,255,255,0.07);">
                    <div class="row g-3">
                        @foreach([['50,000','Sq Ft Space','fas fa-building'],['500+','Happy Members','fas fa-smile'],['20+','Expert Trainers','fas fa-user-tie'],['10+','Years Serving','fas fa-award'],['50+','Equipment','fas fa-dumbbell'],['4.9','Star Rating','fas fa-star']] as $s)
                        <div class="col-6">
                            <div style="background:rgba(230,57,70,0.08);border:1px solid rgba(230,57,70,0.15);border-radius:12px;padding:1.5rem;text-align:center;">
                                <i class="{{ $s[2] }} text-danger" style="font-size:1.5rem;margin-bottom:0.5rem;"></i>
                                <div style="font-family:'Bebas Neue',sans-serif;font-size:2rem;color:#fff;line-height:1;">{{ $s[0] }}</div>
                                <div style="font-size:0.78rem;color:#888;text-transform:uppercase;letter-spacing:1px;">{{ $s[1] }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- STATS COUNTER --}}
<div class="stats-section">
    <div class="container">
        <div class="row g-3">
            @foreach([
            [$hero->stat1_num ?? '500+', $hero->stat1_label ?? 'Members Enrolled','fas fa-users'],
            [$hero->stat2_num ?? '20+', $hero->stat2_label ?? 'Expert Trainers','fas fa-user-tie'],
            ['50+', 'Equipment Pieces','fas fa-dumbbell'],
            [$hero->stat3_num ?? '10+', $hero->stat3_label ?? 'Years Experience','fas fa-award']
            ] as $s)
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <i class="{{ $s[2] }} text-danger mb-3" style="font-size:1.5rem;"></i>
                    <div class="stat-num" data-count="{{ preg_replace('/[^0-9]/', '', $s[0]) }}" data-suffix="+">{{ $s[0] }}</div>
                    <div class="stat-label">{{ $s[1] }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- TRAINERS --}}
<section>
    <div class="container">
        <div class="text-center mb-5">
            <p class="section-subtitle">Expert Team</p>
            <h2 class="section-title">MEET OUR <span class="text-danger">TRAINERS</span></h2>
            <div class="section-divider center"></div>
        </div>
        <div class="row g-4">
            @forelse($trainers as $trainer)
            <div class="col-lg-3 col-md-6 animated">
                <div class="trainer-card">
                    <div class="trainer-img-wrap">
                        <img src="{{ $trainer->photo_url }}" alt="{{ $trainer->name }}">
                        <div class="trainer-overlay">
                            <div class="trainer-social">
                                @if($trainer->facebook)<a href="{{ $trainer->facebook }}" target="_blank"><i class="fab fa-facebook-f"></i></a>@endif
                                @if($trainer->instagram)<a href="{{ $trainer->instagram }}" target="_blank"><i class="fab fa-instagram"></i></a>@endif
                                @if($trainer->twitter)<a href="{{ $trainer->twitter }}" target="_blank"><i class="fab fa-twitter"></i></a>@endif
                            </div>
                        </div>
                    </div>
                    <div class="trainer-info">
                        <h5>{{ $trainer->name }}</h5>
                        <div class="designation">{{ $trainer->designation }}</div>
                        @if($trainer->experience)<div class="mt-1" style="font-size:0.8rem;color:#666;">{{ $trainer->experience }} Experience</div>@endif
                    </div>
                </div>
            </div>
            @empty
            @foreach([
            ['John Carter','Head Trainer & Bodybuilding','10 Years', 'https://images.unsplash.com/photo-1567013127542-490d757e51fc?q=80&w=400&auto=format&fit=crop'],
            ['Sarah Williams','Yoga & Wellness Coach','7 Years', 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?q=80&w=400&auto=format&fit=crop'],
            ['Mike Johnson','CrossFit Specialist','8 Years', 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=400&auto=format&fit=crop'],
            ['Emily Davis','Cardio & HIIT Expert','5 Years', 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?q=80&w=400&auto=format&fit=crop']
            ] as $t)
            <div class="col-lg-3 col-md-4 col-sm-6 animated">
                <div class="trainer-card">
                    <div class="trainer-img-wrap">
                        <img src="{{ $t[3] }}" alt="{{ $t[0] }}" style="width: 100%; height: 100%; object-fit: cover;">
                        <div class="trainer-overlay">
                            <div class="trainer-social">
                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                <a href="#"><i class="fab fa-instagram"></i></a>
                                <a href="#"><i class="fab fa-twitter"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="trainer-info">
                        <h5>{{ $t[0] }}</h5>
                        <div class="designation">{{ $t[1] }}</div>
                        <div class="mt-1" style="font-size:0.8rem;color:#666;">{{ $t[2] }} Experience</div>
                    </div>
                </div>
            </div>
            @endforeach
            @endforelse
        </div>
        <div class="text-center mt-5">
            <a href="{{ route('trainers') }}" class="btn-outline-red">Meet All Trainers</a>
        </div>
    </div>
</section>

{{-- MEMBERSHIP PLANS --}}
<section class="bg-dark-2">
    <div class="container">
        <div class="text-center mb-5">
            <p class="section-subtitle">Pricing Plans</p>
            <h2 class="section-title">MEMBERSHIP <span class="text-danger">PLANS</span></h2>
            <div class="section-divider center"></div>
            <p class="text-secondary">Choose the perfect plan to fuel your fitness journey.</p>
        </div>
        <div class="row g-4 justify-content-center">
            @forelse($plans as $plan)
            <div class="col-lg-4 col-md-6 animated">
                <div class="pricing-card {{ $plan->is_featured ? 'featured' : '' }} h-100">
                    @if($plan->is_featured)<div class="pricing-badge">POPULAR</div>@endif
                    <div class="pricing-name">{{ $plan->name }}</div>
                    <div class="pricing-price mt-2"><sup>₹</sup>{{ number_format($plan->price) }}</div>
                    <div class="pricing-duration">/ {{ $plan->duration }}</div>
                    <ul class="pricing-features mt-3">
                        @foreach($plan->features_array as $feature)
                        <li><i class="fas fa-check-circle"></i>{{ $feature }}</li>
                        @endforeach
                    </ul>
                    @auth
                    <a href="{{ route('payment.checkout', $plan->id) }}" class="btn-red d-block mt-3"><i class="fas fa-credit-card me-2"></i>Buy Plan </a>
                    @else
                    <a href="{{ route('login') }}" class="btn-red d-block mt-3"><i class="fas fa-sign-in-alt me-2"></i>Login to Purchase</a>
                    @endauth
                </div>
            </div>
            @empty
            @foreach([['Basic','Monthly',999,false,['Access to Gym Floor','Locker Room Access','2 Group Classes/Week','Basic Equipment']],['Standard','Monthly',1999,true,['Unlimited Gym Access','All Group Classes','1 PT Session/Week','Nutrition Guidance','Sauna Access']],['Premium','Monthly',3999,false,['VIP 24/7 Access','Unlimited Classes','4 PT Sessions/Week','Custom Meal Plan','Sauna & Pool','Priority Booking']]] as $p)
            <div class="col-lg-4 col-md-6 animated">
                <div class="pricing-card {{ $p[3] ? 'featured' : '' }} h-100">
                    @if($p[3])<div class="pricing-badge">POPULAR</div>@endif
                    <div class="pricing-name">{{ $p[0] }}</div>
                    <div class="pricing-price mt-2"><sup>₹</sup>{{ number_format($p[2]) }}</div>
                    <div class="pricing-duration">/ {{ $p[1] }}</div>
                    <ul class="pricing-features mt-3">
                        @foreach($p[4] as $f)<li><i class="fas fa-check-circle"></i>{{ $f }}</li>@endforeach
                    </ul>
                    @auth
                    <a href="{{ route('membership') }}" class="btn-red d-block mt-3"><i class="fas fa-credit-card me-2"></i>Buy Plan </a>
                    @else
                    <a href="{{ route('login') }}" class="btn-red d-block mt-3"><i class="fas fa-sign-in-alt me-2"></i>Login to Purchase</a>
                    @endauth
                </div>
            </div>
            @endforeach
            @endforelse
        </div>
    </div>
</section>

{{-- TESTIMONIALS --}}
<section>
    <div class="container">
        <div class="text-center mb-5">
            <p class="section-subtitle">Success Stories</p>
            <h2 class="section-title">WHAT MEMBERS <span class="text-danger">SAY</span></h2>
            <div class="section-divider center"></div>
        </div>
        <div class="row g-4">
            @forelse($testimonials as $testimonial)
            <div class="col-lg-4 col-md-6 animated">
                <div class="testimonial-card h-100">
                    <div class="testimonial-quote">"</div>
                    <p class="testimonial-text">{{ $testimonial->message }}</p>
                    <div class="star-rating mb-2">
                        @for($i=1;$i<=5;$i++)<i class="fas fa-star{{ $i > $testimonial->rating ? '-half-alt' : '' }}"></i>@endfor
                    </div>
                    <div class="testimonial-author">
                        <img src="{{ $testimonial->photo_url }}" alt="{{ $testimonial->name }}" class="testimonial-avatar">
                        <div>
                            <div class="testimonial-name">{{ $testimonial->name }}</div>
                            <div class="testimonial-role">{{ $testimonial->designation }}</div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            @foreach([
            ['James Rodriguez','Lost 30 lbs in 3 months! The trainers here are absolutely incredible. The personalized program made all the difference.','Member since 2 Years','https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=150&auto=format&fit=crop'],
            ['Amanda Chen','FitZone transformed my life. The community is amazing and the facilities are world-class. Best investment ever!','Yoga Enthusiast','https://images.unsplash.com/photo-1438761681033-6461ffad8d80?q=80&w=150&auto=format&fit=crop'],
            ['Mike Thompson','As a competitive bodybuilder, this gym has everything I need. The equipment and coaching are top-tier!','Competitive Athlete','https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=150&auto=format&fit=crop']
            ] as $t)
            <div class="col-lg-4 col-md-6 animated">
                <div class="testimonial-card h-100">
                    <div class="testimonial-quote">"</div>
                    <p class="testimonial-text">{{ $t[1] }}</p>
                    <div class="star-rating mb-2">
                        @for($i=1;$i<=5;$i++)<i class="fas fa-star"></i>@endfor
                    </div>
                    <div class="testimonial-author">
                        <img src="{{ $t[3] }}" alt="{{ $t[0] }}" class="testimonial-avatar">
                        <div>
                            <div class="testimonial-name">{{ $t[0] }}</div>
                            <div class="testimonial-role">{{ $t[2] }}</div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
            @endforelse
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="cta-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7 text-center animated">
                <p class="section-subtitle">Start Today</p>
                <h2 class="cta-title">READY TO <span class="text-danger">TRANSFORM</span><br>YOUR BODY?</h2>
                <p class="text-secondary mt-3 mb-4">Join FitZone today and get your first month at 50% off. Limited time offer!</p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="{{ route('membership') }}" class="btn-red"><i class="fas fa-fire me-2"></i>Join Now</a>
                    <a href="{{ route('contact') }}" class="btn-outline-red"><i class="fas fa-phone me-2"></i>Contact Us</a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection