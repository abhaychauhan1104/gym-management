@extends('layouts.user')
@section('title', 'Membership Hub & Queue')
@section('page_title', 'SaaS Membership Portal')

@section('content')
<div class="row g-4">
    <!-- ACTIVE MEMBERSHIP CARD -->
    <div class="col-lg-8">
        <div class="user-card h-100 position-relative overflow-hidden">
            <div class="user-card-header d-flex justify-content-between align-items-center">
                <h6 class="user-card-title"><i class="fas fa-crown text-warning me-2"></i>Current Active Membership</h6>
                <div>
                    @if($activeMembership)
                        @if($activeMembership->status === 'active')
                            <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-25 px-3 py-2 rounded-pill">
                                <i class="fas fa-check-circle me-1"></i> Active
                            </span>
                        @elseif($activeMembership->status === 'paused')
                            <span class="badge bg-warning bg-opacity-25 text-warning border border-warning border-opacity-25 px-3 py-2 rounded-pill">
                                <i class="fas fa-pause-circle me-1"></i> Paused
                            </span>
                        @elseif($activeMembership->status === 'frozen')
                            <span class="badge bg-info bg-opacity-25 text-info border border-info border-opacity-25 px-3 py-2 rounded-pill">
                                <i class="fas fa-snowflake me-1"></i> Frozen
                            </span>
                        @endif
                    @else
                        <span class="badge bg-secondary bg-opacity-25 text-secondary px-3 py-2 rounded-pill">No Active Pass</span>
                    @endif
                </div>
            </div>

            @if($activeMembership)
            <div class="p-3 mb-4 rounded-3" style="background: rgba(255,255,255,0.03); border:1px solid rgba(255,255,255,0.08);">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div>
                        <h4 class="text-white fw-bold mb-1">{{ $activeMembership->plan->name ?? 'Membership Plan' }}</h4>
                        <div class="text-secondary small">
                            <i class="far fa-calendar-alt text-danger me-1"></i> Valid: {{ $activeMembership->start_date->format('d M Y') }} — <strong class="text-white">{{ $activeMembership->expiry_date->format('d M Y') }}</strong>
                        </div>
                    </div>
                    <div class="text-end">
                        <span class="fs-4 fw-bold text-success">₹{{ number_format($activeMembership->plan->price ?? 0) }}</span>
                        <div class="text-secondary small">Paid via {{ $activeMembership->payment->payment_method ?? 'Desk' }}</div>
                    </div>
                </div>
            </div>

            <!-- ACTION BUTTONS (Pause, Resume, Freeze, Upgrade) -->
            <div class="d-flex flex-wrap gap-2 mb-4">
                @if($activeMembership->status === 'active')
                    <form action="{{ route('user.membership.pause') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-warning btn-sm px-3 rounded-pill fw-bold" onclick="return confirm('Pause your active membership?')">
                            <i class="fas fa-pause me-1"></i> Pause Membership
                        </button>
                    </form>
                @elseif($activeMembership->status === 'paused')
                    <form action="{{ route('user.membership.resume') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-success btn-sm px-3 rounded-pill fw-bold">
                            <i class="fas fa-play me-1"></i> Resume Membership
                        </button>
                    </form>
                @endif

                <button type="button" class="btn btn-outline-info btn-sm px-3 rounded-pill fw-bold" data-bs-toggle="modal" data-bs-target="#freezeModal">
                    <i class="fas fa-snowflake me-1"></i> Request Freeze
                </button>
            </div>
            @else
            <div class="text-center py-4">
                <i class="fas fa-id-card-alt text-secondary fs-1 mb-2"></i>
                <h6 class="text-white">No Active Membership</h6>
                <p class="text-secondary small">Select a plan below to activate your gym access instantly.</p>
            </div>
            @endif

            <!-- MEMBERSHIP QUEUE SECTION -->
            <div class="border-top border-secondary border-opacity-10 pt-3">
                <h6 class="text-white fw-bold mb-3 d-flex align-items-center justify-content-between">
                    <span><i class="fas fa-layer-group text-danger me-2"></i>Queued Memberships (Auto-Activation)</span>
                    <span class="badge bg-danger bg-opacity-25 text-danger px-2 py-1 rounded-circle" style="font-size:0.75rem;">{{ count($queuedMemberships) }}</span>
                </h6>

                @if(count($queuedMemberships) > 0)
                <div class="table-responsive user-table-responsive">
                    <table class="user-table align-middle">
                        <thead>
                            <tr>
                                <th>Queued Plan</th>
                                <th>Estimated Start</th>
                                <th>Expiry Date</th>
                                <th class="text-end">Queue Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($queuedMemberships as $qm)
                            <tr>
                                <td class="text-white fw-bold">{{ $qm->plan->name ?? 'Plan' }}</td>
                                <td class="text-secondary small">{{ $qm->start_date->format('d M Y') }}</td>
                                <td class="text-secondary small">{{ $qm->expiry_date->format('d M Y') }}</td>
                                <td class="text-end">
                                    <span class="badge bg-warning bg-opacity-25 text-warning border border-warning border-opacity-25 px-2 py-1 rounded-pill">
                                        <i class="fas fa-clock me-1"></i> Queued
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="p-3 rounded-3 text-secondary small bg-dark border border-secondary border-opacity-10 text-center">
                    <i class="fas fa-info-circle me-1 text-info"></i> No memberships in queue. When you purchase an additional plan, it is queued here and automatically activates when your current plan expires.
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- UPGRADE PLAN CHOICES -->
    <div class="col-lg-4">
        <div class="user-card h-100">
            <div class="user-card-header">
                <h6 class="user-card-title"><i class="fas fa-level-up-alt text-danger me-2"></i>Prorated Plan Upgrades</h6>
            </div>
            <p class="text-secondary small mb-3">Upgrade your active plan anytime. Remaining days value is calculated automatically!</p>

            <div class="d-grid gap-3">
                @foreach($availablePlans as $p)
                <div class="p-3 rounded-3 border border-secondary border-opacity-10 bg-dark d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-white fw-bold">{{ $p->name }}</div>
                        <div class="text-success small fw-bold">₹{{ number_format($p->price) }} / {{ $p->duration }}</div>
                    </div>
                    @if($activeMembership && $activeMembership->membership_plan_id === $p->id)
                        <span class="badge bg-secondary text-white">Current</span>
                    @else
                        <a href="{{ route('user.membership.upgrade', $p->id) }}" class="btn btn-sm btn-danger rounded-pill px-3">
                            Upgrade <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- FREEZE REQUEST MODAL -->
<div class="modal fade" id="freezeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-white rounded-4 shadow-lg border border-secondary border-opacity-25" style="background:#141414;">
            <form action="{{ route('user.membership.freeze') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom border-secondary border-opacity-25 py-3">
                    <h5 class="modal-title fw-bold text-white"><i class="fas fa-snowflake text-info me-2"></i>Request Membership Freeze</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="text-secondary small mb-3">Freeze your active membership for travel or medical reasons. Your expiry date will be extended upon Admin approval.</p>
                    
                    <div class="mb-3">
                        <label class="form-label text-white small">Start Date</label>
                        <input type="date" name="start_date" class="form-control bg-dark border-secondary text-white" min="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-white small">End Date</label>
                        <input type="date" name="end_date" class="form-control bg-dark border-secondary text-white" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-white small">Reason for Freeze</label>
                        <textarea name="reason" class="form-control bg-dark border-secondary text-white" rows="3" placeholder="e.g. Travel, Injury, Personal medical leave..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top border-secondary border-opacity-25 p-3">
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-info btn-sm rounded-pill text-white fw-bold px-4">Submit Request</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
