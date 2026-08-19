@extends('layouts.app')
@section('title', 'Contact Us')
@section('content')

<div class="page-hero">
    <div class="container text-center position-relative" style="z-index:2;">
        <h1 class="page-hero-title">CONTACT <span class="text-danger">US</span></h1>
        <nav aria-label="breadcrumb" class="mt-2">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active">Contact</li>
            </ol>
        </nav>
    </div>
</div>

<section>
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5 animated">
                <p class="section-subtitle">Get In Touch</p>
                <h2 class="section-title">LET'S <span class="text-danger">TALK</span></h2>
                <div class="section-divider"></div>
                <p class="text-secondary mb-4">Have questions about our programs, membership or facilities? We're here to help you take the first step toward your fitness goals.</p>

                <div class="contact-card">
                    @foreach([['fas fa-map-marker-alt','Our Location','123 Fitness Avenue, Muscle City, NY 10001'],['fas fa-phone-alt','Call Us','+1 (800) 123-4567'],['fas fa-envelope','Email Us','info@fitzone.com'],['fas fa-clock','Opening Hours','Mon–Fri: 5AM–11PM | Sat–Sun: 6AM–10PM']] as $info)
                    <div class="contact-info-item">
                        <div class="contact-info-icon"><i class="{{ $info[0] }}"></i></div>
                        <div><div style="font-weight:600;color:#fff;font-size:0.9rem;margin-bottom:2px;">{{ $info[1] }}</div><div style="color:#888;font-size:0.85rem;">{{ $info[2] }}</div></div>
                    </div>
                    @endforeach
                    <div class="mt-3 pt-3" style="border-top:1px solid rgba(255,255,255,0.06);">
                        <div style="font-weight:600;color:#fff;font-size:0.9rem;margin-bottom:0.75rem;">Follow Us</div>
                        <div>
                            @foreach([['fab fa-facebook-f','#'],['fab fa-instagram','#'],['fab fa-twitter','#'],['fab fa-youtube','#']] as $s)
                            <a href="{{ $s[1] }}" class="social-btn"><i class="{{ $s[0] }}"></i></a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7 animated">
                <div class="contact-card">
                    <h5 style="color:#fff;font-weight:700;margin-bottom:1.5rem;"><i class="fas fa-paper-plane text-danger me-2"></i>Send Us a Message</h5>

                    @if(session('success'))
                    <div class="alert alert-success"><i class="fas fa-check-circle me-2"></i>{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('contact.submit') }}" method="POST" id="contactForm" novalidate>
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Full Name *</label>
                                <input type="text" name="name" id="name" class="form-control form-control-dark @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="John Carter">
                                @error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email Address *</label>
                                <input type="email" name="email" id="email" class="form-control form-control-dark @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="john@example.com">
                                @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone Number</label>
                                <input type="text" name="phone" id="phone" class="form-control form-control-dark" value="{{ old('phone') }}" placeholder="+1 (800) 123-4567">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Subject</label>
                                <input type="text" name="subject" id="subject" class="form-control form-control-dark" value="{{ old('subject', request('subject')) }}" placeholder="Membership Inquiry">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Your Message *</label>
                                <textarea name="message" id="message" class="form-control form-control-dark @error('message') is-invalid @enderror" rows="5" placeholder="Write your message here...">{{ old('message') }}</textarea>
                                @error('message')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn-red w-100"><i class="fas fa-paper-plane me-2"></i>Send Message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Google Map Section --}}
<section class="p-0 border-top border-secondary border-opacity-10">
    <div class="w-100" style="height: 450px; overflow: hidden; position: relative;">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3022.142293795088!2d-73.98731968459368!3d40.75889497932681!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25855c8fa60b1%3A0x33f2cbd3fa775936!2sTimes%20Square!5e0!3m2!1sen!2sin!4v1721132200000!5m2!1sen!2sin" 
            width="100%" 
            height="100%" 
            style="border:0; filter: grayscale(1) invert(0.92) contrast(1.2) brightness(0.9); opacity: 0.85;" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
        <div class="position-absolute bottom-0 start-50 translate-middle-x mb-4 bg-dark-2 border border-danger border-opacity-25 px-4 py-3 rounded-4 shadow-lg text-center" style="max-width: 300px; backdrop-filter: blur(10px); z-index: 10;">
            <h6 class="text-white fw-bold mb-1"><i class="fas fa-map-marked-alt text-danger me-2"></i>FitZone Headquarters</h6>
            <p class="text-secondary small mb-0">123 Fitness Avenue, Muscle City, NY 10001</p>
        </div>
    </div>
</section>

@push('scripts')
<!-- jQuery & jQuery Validation CDN -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.20.0/jquery.validate.min.js"></script>
<script>
$(document).ready(function() {
    $('#contactForm').validate({
        rules: {
            name: {
                required: true,
                minlength: 3
            },
            email: {
                required: true,
                email: true
            },
            phone: {
                minlength: 6
            },
            message: {
                required: true,
                minlength: 10
            }
        },
        messages: {
            name: {
                required: "Please enter your full name",
                minlength: "Name must be at least 3 characters long"
            },
            email: {
                required: "Please enter your email address",
                email: "Please enter a valid email address"
            },
            phone: {
                minlength: "Phone number must be at least 6 digits"
            },
            message: {
                required: "Please enter your message",
                minlength: "Your message must be at least 10 characters long"
            }
        },
        errorElement: 'div',
        errorClass: 'invalid-feedback d-block text-danger mt-1 small',
        highlight: function(element) {
            $(element).addClass('is-invalid').removeClass('is-valid');
        },
        unhighlight: function(element) {
            $(element).removeClass('is-invalid').addClass('is-valid');
        },
        errorPlacement: function(error, element) {
            error.insertAfter(element);
        }
    });
});
</script>
@endpush
@endsection
