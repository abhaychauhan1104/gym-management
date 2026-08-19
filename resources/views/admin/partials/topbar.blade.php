<div class="admin-topbar">
    <div class="d-flex align-items-center gap-3">
        <button class="btn btn-sm" id="sidebarToggle" style="color:#888;background:none;border:none;font-size:1.1rem;">
            <i class="fas fa-bars"></i>
        </button>
        <span class="topbar-title">@yield('page_title', 'Dashboard')</span>
    </div>
    <div class="d-flex align-items-center gap-3">
        {{-- Theme Switcher Dropdown --}}
        <div class="dropdown">
            <button class="btn btn-sm btn-admin-outline dropdown-toggle d-flex align-items-center gap-2 py-1 px-3 rounded-pill" type="button" id="themeDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="font-size:0.82rem;">
                <i class="fas fa-palette text-danger"></i>
                <span class="d-none d-sm-inline">Admin Theme</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-lg p-2" aria-labelledby="themeDropdown" style="background:#141414; border:1px solid rgba(255,255,255,0.1); min-width:210px; border-radius:12px;">
                <li><h6 class="dropdown-header text-uppercase" style="font-size:0.65rem; letter-spacing:1px; color:#777;">Select Admin Theme</h6></li>
                <li>
                    <button type="button" class="dropdown-item rounded-3 d-flex align-items-center justify-content-between py-2 text-white theme-opt-btn active" data-set-theme="crimson" style="font-size:0.85rem;">
                        <span><span style="display:inline-block;width:12px;height:12px;border-radius:50%;background:#e63946;" class="me-2"></span>Dark Crimson</span>
                        <i class="fas fa-check text-danger theme-check-icon" style="font-size:0.75rem;"></i>
                    </button>
                </li>
                <li>
                    <button type="button" class="dropdown-item rounded-3 d-flex align-items-center justify-content-between py-2 text-white theme-opt-btn" data-set-theme="cyberpunk" style="font-size:0.85rem;">
                        <span><span style="display:inline-block;width:12px;height:12px;border-radius:50%;background:#00f2fe;" class="me-2"></span>Neon Cyberpunk</span>
                        <i class="fas fa-check text-info theme-check-icon d-none" style="font-size:0.75rem;"></i>
                    </button>
                </li>
                <li>
                    <button type="button" class="dropdown-item rounded-3 d-flex align-items-center justify-content-between py-2 text-white theme-opt-btn" data-set-theme="emerald" style="font-size:0.85rem;">
                        <span><span style="display:inline-block;width:12px;height:12px;border-radius:50%;background:#10b981;" class="me-2"></span>Luxury Emerald</span>
                        <i class="fas fa-check text-success theme-check-icon d-none" style="font-size:0.75rem;"></i>
                    </button>
                </li>
            </ul>
        </div>

        <div class="topbar-user">
            <div class="topbar-avatar">A</div>
            <span class="d-none d-md-inline">Admin</span>
        </div>
        <form action="{{ route('admin.logout') }}" method="POST" class="d-inline m-0">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-danger px-3 py-1 rounded-pill" style="font-size: 0.8rem; font-weight: 600; transition: all 0.2s ease;">
                <i class="fas fa-sign-out-alt me-1"></i> Logout
            </button>
        </form>
    </div>
</div>
