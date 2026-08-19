<nav class="navbar navbar-expand-lg navbar-dark fixed-top gym-navbar" id="mainNavbar">
    <div class="container">
        <!-- Brand Logo -->
        <a class="navbar-brand" href="{{ route('home') }}">
            <span class="brand-icon"><i class="fas fa-dumbbell"></i></span>
            <span class="brand-name">FIT<span class="text-danger">ZONE</span></span>
        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Nav Links -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('services') ? 'active' : '' }}" href="{{ route('services') }}">Services</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('trainers') ? 'active' : '' }}" href="{{ route('trainers') }}">Trainers</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('membership') ? 'active' : '' }}" href="{{ route('membership') }}">Membership</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('gallery') ? 'active' : '' }}" href="{{ route('gallery') }}">Gallery</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
                </li>
                @auth
                <li class="nav-item dropdown ms-lg-2">
                    <a class="nav-link dropdown-toggle text-white fw-bold d-flex align-items-center gap-2" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-user-circle text-danger fs-5"></i> {{ Auth::user()->name }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end bg-dark border border-secondary border-opacity-25" aria-labelledby="userDropdown">
                        <li>
                            <a class="dropdown-item text-white d-flex align-items-center gap-2 py-2" href="{{ route('user.dashboard') }}" style="font-weight: 600;">
                                <i class="fas fa-tachometer-alt text-danger"></i> My Dashboard
                            </a>
                        </li>
                        <li><hr class="dropdown-divider border-secondary border-opacity-20 my-1"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2 py-2" style="font-weight: 600;">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
                @else
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Login</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('register') ? 'active' : '' }}" href="{{ route('register') }}">Register</a>
                </li>
                @endauth
                <li class="nav-item ms-lg-3">
                    <a class="btn btn-danger btn-sm px-4 fw-bold" href="{{ route('membership') }}">
                        <i class="fas fa-fire me-1"></i> Join Now
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
