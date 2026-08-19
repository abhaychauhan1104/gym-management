<aside class="user-sidebar" id="userSidebar">
    <div class="sidebar-brand">
        <span class="brand-icon"><i class="fas fa-dumbbell"></i></span>
        <span class="brand-text">FIT<span>ZONE</span></span>
    </div>
    <nav class="sidebar-nav">
        <div class="sidebar-label">Overview</div>
        <a href="{{ route('user.dashboard') }}" class="sidebar-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
            <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
        </a>

        <div class="sidebar-label">My Gym</div>
        <a href="{{ route('user.membership.saas') }}" class="sidebar-link {{ request()->routeIs('user.membership.saas') ? 'active' : '' }}">
            <i class="fas fa-crown"></i> <span>SaaS Pass Portal</span>
        </a>
        <a href="{{ route('user.membership') }}" class="sidebar-link {{ request()->routeIs('user.membership') ? 'active' : '' }}">
            <i class="fas fa-id-card"></i> <span>Plans & Purchase</span>
        </a>
        <a href="{{ route('user.bookings') }}" class="sidebar-link {{ request()->routeIs('user.bookings') ? 'active' : '' }}">
            <i class="fas fa-calendar-alt"></i> <span>Workout Routine</span>
        </a>
        <a href="{{ route('user.wallet') }}" class="sidebar-link {{ request()->routeIs('user.wallet') ? 'active' : '' }}">
            <i class="fas fa-wallet"></i> <span>Wallet & Referrals</span>
        </a>
        <a href="{{ route('user.payments') }}" class="sidebar-link {{ request()->routeIs('user.payments') ? 'active' : '' }}">
            <i class="fas fa-history"></i> <span>Payments</span>
        </a>

        <div class="sidebar-label">Account</div>
        <a href="{{ route('user.profile') }}" class="sidebar-link {{ request()->routeIs('user.profile') ? 'active' : '' }}">
            <i class="fas fa-user-cog"></i> <span>My Profile</span>
        </a>
        <a href="{{ route('user.settings') }}" class="sidebar-link {{ request()->routeIs('user.settings') ? 'active' : '' }}">
            <i class="fas fa-sliders-h"></i> <span>Settings</span>
        </a>
        <a href="{{ route('home') }}" class="sidebar-link">
            <i class="fas fa-external-link-alt"></i> <span>View Website</span>
        </a>
    </nav>
</aside>
