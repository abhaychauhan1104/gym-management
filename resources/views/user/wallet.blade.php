@extends('layouts.user')
@section('title', 'Wallet, Referrals & Family')
@section('page_title', 'FitZone Wallet & Social Hub')

@section('content')
<div class="row g-4 mb-4">
    <!-- WALLET BALANCE CARD -->
    <div class="col-lg-5">
        <div class="user-card h-100 position-relative overflow-hidden bg-gradient" style="background: linear-gradient(135deg, #1f1c2c 0%, #928DAB 100%);">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="badge bg-white text-dark fw-bold px-3 py-2 rounded-pill"><i class="fas fa-wallet text-warning me-1"></i> FitZone Wallet</span>
                <span class="text-white-50 small font-monospace">ID: {{ $user->referral_code }}</span>
            </div>
            <div class="text-white-50 small mb-1">Available Balance</div>
            <h1 class="text-white fw-bold display-5 mb-3 font-monospace">₹{{ number_format($user->wallet_balance, 2) }}</h1>
            
            <div class="p-3 rounded-3" style="background: rgba(0,0,0,0.3); backdrop-filter: blur(10px);">
                <div class="d-flex align-items-center justify-content-between text-white small">
                    <span><i class="fas fa-percent me-1 text-success"></i> 5% Automatic Cashback on Payments</span>
                    <span><i class="fas fa-gift me-1 text-warning"></i> ₹200 Referral Bonus</span>
                </div>
            </div>
        </div>
    </div>

    <!-- REFERRAL HUB -->
    <div class="col-lg-7">
        <div class="user-card h-100">
            <div class="user-card-header d-flex justify-content-between align-items-center">
                <h6 class="user-card-title"><i class="fas fa-bullhorn text-danger me-2"></i>Refer & Earn Cash Credits</h6>
                <span class="badge bg-danger bg-opacity-25 text-danger px-3 py-1 rounded-pill">₹200 Per Friend</span>
            </div>
            <p class="text-secondary small mb-3">Share your referral link with gym partners. Earn ₹200 wallet credit when they purchase their first membership, and they get ₹100 welcome bonus!</p>
            
            <div class="row g-2 mb-3">
                <div class="col-md-5">
                    <label class="form-label text-white small">Your Referral Code</label>
                    <div class="input-group">
                        <input type="text" class="form-control bg-dark border-secondary text-white font-monospace fw-bold" value="{{ $user->referral_code }}" readonly id="refCodeInput">
                        <button class="btn btn-outline-danger" type="button" onclick="navigator.clipboard.writeText('{{ $user->referral_code }}'); alert('Referral code copied!');">
                            <i class="fas fa-copy"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-7">
                    <label class="form-label text-white small">Your Direct Signup Link</label>
                    <div class="input-group">
                        <input type="text" class="form-control bg-dark border-secondary text-white small" value="{{ $referralUrl }}" readonly id="refLinkInput">
                        <button class="btn btn-danger" type="button" onclick="navigator.clipboard.writeText('{{ $referralUrl }}'); alert('Referral link copied to clipboard!');">
                            <i class="fas fa-share-alt me-1"></i> Copy Link
                        </button>
                    </div>
                </div>
            </div>

            <div class="d-flex align-items-center gap-3 text-secondary small pt-2 border-top border-secondary border-opacity-10">
                <div><strong class="text-white">{{ count($referrals) }}</strong> Friends Referred</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- FAMILY MEMBERS TAB -->
    <div class="col-lg-6">
        <div class="user-card h-100">
            <div class="user-card-header d-flex justify-content-between align-items-center">
                <h6 class="user-card-title"><i class="fas fa-users text-info me-2"></i>Family Members Pass Group</h6>
                <button type="button" class="btn btn-sm btn-outline-info rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#addFamilyModal">
                    <i class="fas fa-user-plus me-1"></i> Add Member
                </button>
            </div>
            
            @if(count($familyMembers) > 0)
            <div class="table-responsive user-table-responsive">
                <table class="user-table align-middle">
                    <thead>
                        <tr>
                            <th>Member Name</th>
                            <th>Relation</th>
                            <th>Contact</th>
                            <th class="text-end">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($familyMembers as $fm)
                        <tr>
                            <td class="text-white fw-bold">{{ $fm->name }}</td>
                            <td><span class="badge bg-dark border border-secondary text-white">{{ $fm->relationship }}</span></td>
                            <td class="text-secondary small">{{ $fm->phone ?? $fm->email ?? '-' }}</td>
                            <td class="text-end">
                                @if($fm->status === 'approved')
                                    <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-25">Approved</span>
                                @elseif($fm->status === 'rejected')
                                    <span class="badge bg-danger bg-opacity-25 text-danger border border-danger border-opacity-25">Rejected</span>
                                @else
                                    <span class="badge bg-warning bg-opacity-25 text-warning border border-warning border-opacity-25">Pending</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="p-4 text-center text-secondary small bg-dark rounded-3 border border-secondary border-opacity-10">
                <i class="fas fa-users-slash text-secondary fs-2 mb-2"></i>
                <div>No family members linked yet.</div>
            </div>
            @endif
        </div>
    </div>

    <!-- WALLET TRANSACTIONS HISTORY -->
    <div class="col-lg-6">
        <div class="user-card h-100">
            <div class="user-card-header">
                <h6 class="user-card-title"><i class="fas fa-history text-warning me-2"></i>Wallet Transaction Audit Log</h6>
            </div>

            @if($walletTransactions->count() > 0)
            <div class="table-responsive user-table-responsive">
                <table class="user-table align-middle">
                    <thead>
                        <tr>
                            <th>Description</th>
                            <th>Date</th>
                            <th class="text-end">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($walletTransactions as $wt)
                        <tr>
                            <td>
                                <div class="text-white small fw-bold">{{ $wt->description }}</div>
                                <div class="text-secondary font-monospace" style="font-size:0.75rem;">Bal: ₹{{ number_format($wt->balance_after, 2) }}</div>
                            </td>
                            <td class="text-secondary small">{{ $wt->created_at->format('d M Y, h:i A') }}</td>
                            <td class="text-end font-monospace fw-bold {{ $wt->type === 'credit' ? 'text-success' : 'text-danger' }}">
                                {{ $wt->type === 'credit' ? '+' : '-' }} ₹{{ number_format($wt->amount, 2) }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="p-4 text-center text-secondary small bg-dark rounded-3 border border-secondary border-opacity-10">
                <i class="fas fa-receipt text-secondary fs-2 mb-2"></i>
                <div>No wallet transactions logged yet.</div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- ADD FAMILY MEMBER MODAL -->
<div class="modal fade" id="addFamilyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-white rounded-4 shadow-lg border border-secondary border-opacity-25" style="background:#141414;">
            <form action="{{ route('user.family.store') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom border-secondary border-opacity-25 py-3">
                    <h5 class="modal-title fw-bold text-white"><i class="fas fa-user-plus text-info me-2"></i>Add Family Member</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label text-white small">Full Name</label>
                        <input type="text" name="name" class="form-control bg-dark border-secondary text-white" required placeholder="e.g. Rahul Sharma">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-white small">Relationship</label>
                        <select name="relationship" class="form-select bg-dark border-secondary text-white" required>
                            <option value="Spouse">Spouse</option>
                            <option value="Child">Child</option>
                            <option value="Parent">Parent</option>
                            <option value="Sibling">Sibling</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-white small">Phone Number (Optional)</label>
                        <input type="text" name="phone" class="form-control bg-dark border-secondary text-white" placeholder="+91 9876543210">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-white small">Email (Optional)</label>
                        <input type="email" name="email" class="form-control bg-dark border-secondary text-white" placeholder="family@example.com">
                    </div>
                </div>
                <div class="modal-footer border-top border-secondary border-opacity-25 p-3">
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-info btn-sm rounded-pill text-white fw-bold px-4">Submit for Admin Approval</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
