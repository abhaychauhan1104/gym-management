@extends('layouts.frontend')
@section('title', 'Membership QR Verification')

@section('content')
<div class="container py-5 my-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card border-0 rounded-4 shadow-lg text-white p-4 text-center" style="background:#141414; border: 1px solid rgba(255,255,255,0.1)!important;">
                @if($isValid)
                    <div class="mb-3">
                        <span class="d-inline-flex align-items-center justify-content-center bg-success bg-opacity-25 text-success rounded-circle p-3 mb-2" style="width: 80px; height: 80px;">
                            <i class="fas fa-check-circle fs-1"></i>
                        </span>
                        <h3 class="fw-bold text-success mb-1">VERIFIED ACTIVE PASS</h3>
                        <span class="badge bg-success bg-opacity-25 text-success px-3 py-1 rounded-pill font-monospace">ACCESS GRANTED</span>
                    </div>

                    <div class="p-4 rounded-3 text-start mb-4" style="background:rgba(255,255,255,0.03); border:1px solid rgba(255,255,255,0.08);">
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="text-secondary small">Member Name</div>
                                <div class="fw-bold text-white fs-5">{{ $membership->user->name }}</div>
                            </div>
                            <div class="col-6 text-end">
                                <div class="text-secondary small">Plan Name</div>
                                <div class="fw-bold text-danger fs-5">{{ $membership->plan->name }}</div>
                            </div>
                            <div class="col-6">
                                <div class="text-secondary small">Valid From</div>
                                <div class="text-white font-monospace">{{ $membership->start_date->format('d M Y') }}</div>
                            </div>
                            <div class="col-6 text-end">
                                <div class="text-secondary small">Expiry Date</div>
                                <div class="text-warning fw-bold font-monospace">{{ $membership->expiry_date->format('d M Y') }}</div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="mb-3">
                        <span class="d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-25 text-danger rounded-circle p-3 mb-2" style="width: 80px; height: 80px;">
                            <i class="fas fa-times-circle fs-1"></i>
                        </span>
                        <h3 class="fw-bold text-danger mb-1">{{ $statusMessage }}</h3>
                        <span class="badge bg-danger bg-opacity-25 text-danger px-3 py-1 rounded-pill font-monospace">ACCESS DENIED</span>
                    </div>

                    @if($membership)
                    <div class="p-3 rounded-3 text-secondary small bg-dark mb-4">
                        Member: <strong class="text-white">{{ $membership->user->name }}</strong> (Pass status: {{ ucfirst($membership->status) }}, Expired on {{ $membership->expiry_date->format('d M Y') }})
                    </div>
                    @else
                    <div class="p-3 rounded-3 text-secondary small bg-dark mb-4">
                        No active membership record associated with token <span class="font-monospace text-white">{{ $token }}</span>.
                    </div>
                    @endif
                @endif

                <div class="text-secondary small font-monospace">
                    QR Token: {{ $token }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
