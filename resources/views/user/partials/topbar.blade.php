<div class="user-topbar">
    <div class="d-flex align-items-center gap-3">
        <button class="btn btn-sm" id="sidebarToggle" style="color:#888;background:none;border:none;font-size:1.1rem;">
            <i class="fas fa-bars"></i>
        </button>
        <span class="topbar-title">@yield('page_title', 'Dashboard')</span>
    </div>
    <div class="d-flex align-items-center gap-3">
        <div class="topbar-user">
            <div class="topbar-avatar">
                @if(Auth::user()->photo_url)
                    <img src="{{ asset(Auth::user()->photo_url) }}" alt="Avatar">
                @else
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                @endif
            </div>
            <span class="d-none d-md-inline text-secondary small fw-bold">{{ Auth::user()->name }}</span>
        </div>
        <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-danger px-3 py-1 rounded-pill" style="font-size: 0.8rem; font-weight: 600; transition: all 0.2s ease;">
                <i class="fas fa-sign-out-alt me-1"></i> Logout
            </button>
        </form>
    </div>
</div>
