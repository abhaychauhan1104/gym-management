<aside class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-brand">
        <span class="brand-icon"><i class="fas fa-dumbbell"></i></span>
        <span class="brand-text">FIT<span>ZONE</span></span>
    </div>
    <nav class="sidebar-nav">
        <div class="sidebar-label">Main</div>
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
        </a>

        <div class="sidebar-label">Management</div>
        <a href="{{ route('admin.trainers.index') }}" class="sidebar-link {{ request()->routeIs('admin.trainers.*') ? 'active' : '' }}">
            <i class="fas fa-user-tie"></i> <span>Trainers</span>
        </a>
        <a href="{{ route('admin.services.index') }}" class="sidebar-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
            <i class="fas fa-cogs"></i> <span>Services</span>
        </a>
        <a href="{{ route('admin.membership-plans.index') }}" class="sidebar-link {{ request()->routeIs('admin.membership-plans.*') ? 'active' : '' }}">
            <i class="fas fa-id-card"></i> <span>Membership Plans</span>
        </a>
        <a href="{{ route('admin.memberships.index') }}" class="sidebar-link {{ request()->routeIs('admin.memberships.index') ? 'active' : '' }}">
            <i class="fas fa-layer-group"></i> <span>SaaS Memberships</span>
        </a>
        <a href="{{ route('admin.memberships.freezes') }}" class="sidebar-link {{ request()->routeIs('admin.memberships.freezes') ? 'active' : '' }}">
            <i class="fas fa-snowflake"></i> <span>Freeze Requests</span>
        </a>
        <a href="{{ route('admin.payments.index') }}" class="sidebar-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
            <i class="fas fa-wallet"></i> <span>Payments</span>
        </a>
        <a href="{{ route('admin.wallets.index') }}" class="sidebar-link {{ request()->routeIs('admin.wallets.*') ? 'active' : '' }}">
            <i class="fas fa-coins"></i> <span>User Wallets</span>
        </a>
        <a href="{{ route('admin.family.index') }}" class="sidebar-link {{ request()->routeIs('admin.family.*') ? 'active' : '' }}">
            <i class="fas fa-users"></i> <span>Family Passes</span>
        </a>
        <a href="{{ route('admin.gallery.index') }}" class="sidebar-link {{ request()->routeIs('admin.gallery.*') ? 'active' : '' }}">
            <i class="fas fa-images"></i> <span>Gallery</span>
        </a>
        <a href="{{ route('admin.testimonials.index') }}" class="sidebar-link {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">
            <i class="fas fa-quote-left"></i> <span>Testimonials</span>
        </a>

        {{-- Manage Pages Dropdown --}}
        <div class="sidebar-dropdown-wrapper {{ request()->routeIs('admin.pages.*') ? 'open' : '' }}">
            <a href="#pagesSubmenu" class="sidebar-link sidebar-dropdown-toggle {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}" data-bs-toggle="collapse" role="button" aria-expanded="{{ request()->routeIs('admin.pages.*') ? 'true' : 'false' }}" aria-controls="pagesSubmenu">
                <i class="fas fa-layer-group"></i> <span>Manage Pages</span>
                <i class="fas fa-chevron-down sidebar-dropdown-arrow ms-auto"></i>
            </a>
            <div class="collapse sidebar-submenu {{ request()->routeIs('admin.pages.*') ? 'show' : '' }}" id="pagesSubmenu">
                <a href="{{ route('admin.pages.home') }}" class="sidebar-sublink {{ request()->routeIs('admin.pages.home') ? 'active' : '' }}">
                    <i class="fas fa-home"></i> <span>Home Page</span>
                </a>
                <a href="{{ route('admin.pages.about') }}" class="sidebar-sublink {{ request()->routeIs('admin.pages.about') ? 'active' : '' }}">
                    <i class="fas fa-address-card"></i> <span>About Page</span>
                </a>
                <a href="{{ route('admin.pages.services') }}" class="sidebar-sublink {{ request()->routeIs('admin.pages.services') ? 'active' : '' }}">
                    <i class="fas fa-cogs"></i> <span>Services Page</span>
                </a>
                <a href="{{ route('admin.pages.trainers') }}" class="sidebar-sublink {{ request()->routeIs('admin.pages.trainers') ? 'active' : '' }}">
                    <i class="fas fa-user-tie"></i> <span>Trainers Page</span>
                </a>
                <a href="{{ route('admin.pages.membership') }}" class="sidebar-sublink {{ request()->routeIs('admin.pages.membership') ? 'active' : '' }}">
                    <i class="fas fa-id-card"></i> <span>Membership Page</span>
                </a>
                <a href="{{ route('admin.pages.gallery') }}" class="sidebar-sublink {{ request()->routeIs('admin.pages.gallery') ? 'active' : '' }}">
                    <i class="fas fa-images"></i> <span>Gallery Page</span>
                </a>
                <a href="{{ route('admin.pages.contact') }}" class="sidebar-sublink {{ request()->routeIs('admin.pages.contact') ? 'active' : '' }}">
                    <i class="fas fa-paper-plane"></i> <span>Contact Page</span>
                </a>
            </div>
        </div>

        <div class="sidebar-label">Communications</div>
        <a href="{{ route('admin.contact-messages.index') }}" class="sidebar-link {{ request()->routeIs('admin.contact-messages.*') ? 'active' : '' }}">
            <i class="fas fa-envelope"></i> <span>Messages</span>
            @php $unread = \App\Models\ContactMessage::where('is_read',false)->count(); @endphp
            @if($unread > 0)<span class="sidebar-badge">{{ $unread }}</span>@endif
        </a>

        <div class="sidebar-label">System</div>
        <a href="{{ route('admin.settings.index') }}" class="sidebar-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
            <i class="fas fa-sliders-h"></i> <span>Settings</span>
        </a>
        <a href="{{ route('home') }}" class="sidebar-link" target="_blank">
            <i class="fas fa-external-link-alt"></i> <span>View Site</span>
        </a>
    </nav>
</aside>
