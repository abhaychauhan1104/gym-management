@extends('layouts.user')
@section('title', 'User Dashboard')
@section('page_title', 'Dashboard')

@section('content')
<div class="mb-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
    <div>
        <h4 style="color:#fff;font-weight:800;margin:0;">Welcome back, <span class="text-danger">{{ $user->name }}</span> 👋</h4>
        <p style="color:var(--text-secondary);font-size:0.88rem;margin:4px 0 0 0;">Here's an overview of your 1-Month Pass & fitness schedule.</p>
    </div>
    <div class="text-secondary small bg-dark border border-secondary border-opacity-10 px-3 py-2 rounded-3">
        <i class="fas fa-id-card text-danger me-2"></i>Pass Access: 
        @if($hasActivePass)
            <span class="text-success fw-bold">Active</span>
        @else
            <span class="text-danger fw-bold">No Active Pass</span>
        @endif
    </div>
</div>

<!-- STATS CARDS -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon red"><i class="fas fa-award"></i></div>
            <div>
                <div class="stat-num" style="font-size:1.2rem; margin-bottom: 2px;">{{ $membership['name'] }}</div>
                <div class="stat-lbl">Active Membership</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="fas fa-calendar-alt"></i></div>
            <div>
                <div class="stat-num">{{ $membership['expiry_date'] }}</div>
                <div class="stat-lbl">Pass Expiry Date</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon green"><i class="fas fa-rupee-sign"></i></div>
            <div>
                <div class="stat-num">₹{{ number_format(collect($payments)->sum('amount')) }}</div>
                <div class="stat-lbl">Total Payments</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon orange"><i class="fas fa-dumbbell"></i></div>
            <div>
                <div class="stat-num" style="font-size:1.1rem; margin-bottom: 2px;">7-Day Fixed</div>
                <div class="stat-lbl">Weekly Routine Included</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- FIXED WEEKLY WORKOUT SCHEDULE -->
    <div class="col-lg-8">
        <div class="user-card h-100">
            <div class="user-card-header d-flex justify-content-between align-items-center">
                <h6 class="user-card-title"><i class="fas fa-calendar-check text-danger me-2"></i>Fixed Weekly Workout Schedule</h6>
                <div class="d-flex gap-2">
                    @php $activeM = auth()->user()->activeMembership; @endphp
                    @if($activeM)
                        <a href="{{ route('user.membership.card', $activeM->id) }}" class="btn btn-sm btn-outline-info rounded-pill px-3">
                            <i class="fas fa-qrcode me-1"></i> Digital QR Pass
                        </a>
                    @endif
                    <a href="{{ route('user.bookings') }}" class="btn btn-sm btn-outline-secondary text-white border-secondary border-opacity-25" style="font-size:0.8rem;">View Full Routine</a>
                </div>
            </div>
            
            <div class="table-responsive user-table-responsive">
                <table class="user-table align-middle">
                    <thead>
                        <tr>
                            <th>Day</th>
                            <th>Workout Focus</th>
                            <th>Time Slot</th>
                            <th>Head Coach</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($schedules as $s)
                        @php $isToday = (strtolower($s->day_of_week) === strtolower($todayDay)); @endphp
                        <tr class="{{ $isToday ? 'bg-danger bg-opacity-10 border-start border-3 border-danger' : '' }}">
                            <td class="fw-bold text-white">
                                {{ $s->day_of_week }}
                                @if($isToday)
                                    <span class="badge bg-danger text-white ms-1" style="font-size:0.65rem;">TODAY</span>
                                @endif
                            </td>
                            <td class="text-white fw-bold">{{ $s->workout_name }}</td>
                            <td class="text-secondary small">{{ $s->time_slot }} ({{ $s->duration }})</td>
                            <td>
                                <span class="badge bg-dark text-secondary border border-secondary border-opacity-10 py-1 px-2 rounded-pill small">
                                    <i class="fas fa-user-tie text-danger me-1"></i> {{ $s->trainer_name }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">No schedule available.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- QUICK ACTIONS -->
    <div class="col-lg-4">
        <div class="user-card h-100">
            <div class="user-card-header">
                <h6 class="user-card-title"><i class="fas fa-bolt text-danger me-2"></i>Quick Tasks</h6>
            </div>
            <div class="d-grid gap-3">
                <a href="{{ route('user.bookings') }}" class="btn-user-primary justify-content-start py-3" style="background: linear-gradient(135deg, #991b1b, #ef4444);">
                    <i class="fas fa-calendar-alt fs-5"></i> View Weekly Workout Schedule
                </a>
                <a href="{{ route('user.membership') }}" class="btn-user-primary justify-content-start py-3" style="background: linear-gradient(135deg, #1e3a8a, #3b82f6);">
                    <i class="fas fa-id-card fs-5"></i> Manage 1-Month Pass
                </a>
                <a href="{{ route('user.payments') }}" class="btn-user-primary justify-content-start py-3" style="background: linear-gradient(135deg, #065f46, #10b981);">
                    <i class="fas fa-file-invoice-dollar fs-5"></i> View Receipt History
                </a>
                <a href="{{ route('user.profile') }}" class="btn-user-primary justify-content-start py-3" style="background: linear-gradient(135deg, #581c87, #a855f7);">
                    <i class="fas fa-user-cog fs-5"></i> Manage Account Profile
                </a>
            </div>
        </div>
    </div>
</div>

@if($showExpiryAlert)
<!-- PASS EXPIRY REMINDER MODAL -->
<div class="modal fade" id="passExpiryModal" tabindex="-1" aria-labelledby="passExpiryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-white rounded-4 shadow-lg border border-danger border-opacity-25" style="background:#141414;">
            <div class="modal-header border-bottom border-secondary border-opacity-25 py-3">
                <h5 class="modal-title text-white fw-bold mb-0 d-flex align-items-center gap-2" id="passExpiryModalLabel">
                    <i class="fas fa-exclamation-triangle text-warning fs-4"></i> 1-Month Pass Expiring Soon!
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" onclick="dismissExpiryAlertSession()"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <div class="mb-3">
                    <span class="badge bg-danger bg-opacity-25 text-danger border border-danger border-opacity-25 px-3 py-2 rounded-pill fs-6 fw-bold">
                        <i class="fas fa-hourglass-half me-1"></i> 
                        @if($daysRemaining === 0)
                            Pass Expires Today!
                        @elseif($daysRemaining === 1)
                            Only 1 Day Left!
                        @else
                            {{ $daysRemaining }} Days Remaining
                        @endif
                    </span>
                </div>

                <p class="text-secondary mb-3 fs-6">
                    Your 1-Month Gym Pass is set to expire on <strong class="text-white">{{ $membership['expiry_date'] }}</strong>. 
                    Renew now to keep uninterrupted access to your weekly workout routine!
                </p>

                <div class="p-3 rounded-3 mb-2 text-start" style="background:rgba(255,255,255,0.03); border:1px dashed rgba(255,255,255,0.1);">
                    <div class="d-flex align-items-center gap-2 text-white small fw-bold mb-1">
                        <i class="fas fa-check-circle text-success"></i> Keep your 7-day workout routine unlocked
                    </div>
                    <div class="d-flex align-items-center gap-2 text-white small fw-bold mb-1">
                        <i class="fas fa-check-circle text-success"></i> Support for Razorpay Online & Desk Cash Payment
                    </div>
                    <div class="d-flex align-items-center gap-2 text-white small fw-bold">
                        <i class="fas fa-check-circle text-success"></i> Days stack automatically on top of current pass
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top border-secondary border-opacity-25 p-3 flex-column gap-2">
                <a href="{{ route('membership') }}" class="btn btn-danger w-100 py-2.5 fs-6 fw-bold rounded-pill shadow">
                    <i class="fas fa-fire me-2"></i> Renew 1-Month Pass Now
                </a>
                
                <div class="d-flex justify-content-between align-items-center w-100 mt-2 px-1">
                    <button type="button" class="btn btn-link text-secondary text-decoration-none small p-0" onclick="snoozeExpiryAlert24h()">
                        <i class="fas fa-bell-slash me-1"></i> Snooze for 24 Hours
                    </button>
                    <button type="button" class="btn btn-link text-secondary text-decoration-none small p-0" data-bs-dismiss="modal" onclick="dismissExpiryAlertSession()">
                        Close (This Session)
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    function getCookie(name) {
        let match = document.cookie.match(new RegExp('(^| )' + name + '=([^;]+)'));
        return match ? match[2] : null;
    }

    // 1. Check 24h Snooze Cookie / LocalStorage
    let isSnoozed24h = getCookie("fitzone_pass_snoozed_24h") || localStorage.getItem("fitzone_pass_snoozed_24h");
    if (isSnoozed24h && Number(isSnoozed24h) > Date.now()) {
        console.log("Pass Expiry Popup: Snoozed for 24 hours.");
        return;
    }

    // 2. Check Session Cookie / SessionStorage
    let isSessionDismissed = getCookie("fitzone_pass_session_dismissed") || sessionStorage.getItem("fitzone_pass_session_dismissed");
    if (isSessionDismissed) {
        console.log("Pass Expiry Popup: Dismissed for current session.");
        return;
    }

    // 3. If neither is active, show modal
    var expiryModalElement = document.getElementById('passExpiryModal');
    if (expiryModalElement && typeof bootstrap !== 'undefined') {
        var expiryModal = new bootstrap.Modal(expiryModalElement);
        expiryModal.show();
    }
});

function dismissExpiryAlertSession() {
    // Session cookie (expires when browser session ends) + sessionStorage
    document.cookie = "fitzone_pass_session_dismissed=1; path=/; SameSite=Lax";
    sessionStorage.setItem("fitzone_pass_session_dismissed", "1");
    var modalEl = document.getElementById('passExpiryModal');
    if (modalEl && typeof bootstrap !== 'undefined') {
        var modalInstance = bootstrap.Modal.getInstance(modalEl);
        if (modalInstance) modalInstance.hide();
    }
}

function snoozeExpiryAlert24h() {
    // 24h cookie (86400 seconds) + localStorage timestamp
    let snoozeUntil = Date.now() + (24 * 60 * 60 * 1000);
    document.cookie = "fitzone_pass_snoozed_24h=" + snoozeUntil + "; max-age=86400; path=/; SameSite=Lax";
    localStorage.setItem("fitzone_pass_snoozed_24h", snoozeUntil.toString());
    
    dismissExpiryAlertSession();
}
</script>
@endpush
@endif
@endsection
