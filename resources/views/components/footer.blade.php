<footer class="gym-footer pt-5 pb-0 mt-5">
    <div class="container">
        <div class="row gy-4">
            <!-- Brand Column -->
            <div class="col-lg-4 col-md-6">
                <a class="navbar-brand mb-3 d-inline-block" href="{{ route('home') }}">
                    <span class="brand-icon"><i class="fas fa-dumbbell"></i></span>
                    <span class="brand-name fs-3">FIT<span class="text-danger">ZONE</span></span>
                </a>
                <p class="footer-desc">Your ultimate destination for fitness excellence. Transform your body, elevate your mind, and achieve peak performance.</p>
                <div class="social-links mt-3">
                    <a href="#" class="social-btn"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-btn"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-btn"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-btn"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="footer-heading">Quick Links</h6>
                <ul class="footer-links">
                    <li><a href="{{ route('home') }}"><i class="fas fa-chevron-right"></i> Home</a></li>
                    <li><a href="{{ route('about') }}"><i class="fas fa-chevron-right"></i> About Us</a></li>
                    <li><a href="{{ route('services') }}"><i class="fas fa-chevron-right"></i> Services</a></li>
                    <li><a href="{{ route('trainers') }}"><i class="fas fa-chevron-right"></i> Trainers</a></li>
                    <li><a href="{{ route('gallery') }}"><i class="fas fa-chevron-right"></i> Gallery</a></li>
                </ul>
            </div>

            <!-- Services Links -->
            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="footer-heading">Programs</h6>
                <ul class="footer-links">
                    <li><a href="{{ route('services') }}"><i class="fas fa-chevron-right"></i> Bodybuilding</a></li>
                    <li><a href="{{ route('services') }}"><i class="fas fa-chevron-right"></i> Cardio Training</a></li>
                    <li><a href="{{ route('services') }}"><i class="fas fa-chevron-right"></i> Yoga & Wellness</a></li>
                    <li><a href="{{ route('services') }}"><i class="fas fa-chevron-right"></i> CrossFit</a></li>
                    <li><a href="{{ route('membership') }}"><i class="fas fa-chevron-right"></i> Membership</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="col-lg-4 col-md-6">
                <h6 class="footer-heading">Contact Info</h6>
                <ul class="footer-contact">
                    <li>
                        <i class="fas fa-map-marker-alt text-danger"></i>
                        <span>123 Fitness Avenue, Muscle City, NY 10001</span>
                    </li>
                    <li>
                        <i class="fas fa-phone text-danger"></i>
                        <span>+1 (800) 123-4567</span>
                    </li>
                    <li>
                        <i class="fas fa-envelope text-danger"></i>
                        <span>info@fitzone.com</span>
                    </li>
                    <li>
                        <i class="fas fa-clock text-danger"></i>
                        <span>Mon-Fri: 5AM – 11PM | Sat-Sun: 6AM – 10PM</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Copyright Bar -->
        <div class="footer-bottom mt-5 py-3">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0 footer-copy">&copy; {{ date('Y') }} <strong class="text-danger">FitZone Gym</strong>. All Rights Reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                </div>
            </div>
        </div>
    </div>
</footer>
