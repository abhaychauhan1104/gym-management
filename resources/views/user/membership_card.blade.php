@extends('layouts.user')
@section('title', 'Digital QR Membership Card')
@section('page_title', 'Digital Gym Pass')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6 col-md-8">
        <!-- PRINT / DOWNLOAD BUTTONS -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <a href="{{ route('user.dashboard') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 text-white">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>
            <button onclick="window.print()" class="btn btn-danger btn-sm rounded-pill px-4 fw-bold shadow">
                <i class="fas fa-print me-1"></i> Print / Download Card
            </button>
        </div>

        <!-- DIGITAL MEMBERSHIP CARD UI -->
        <div id="digitalCard" class="card border-0 rounded-4 shadow-lg overflow-hidden position-relative text-white" 
             style="background: linear-gradient(135deg, #0f0c20 0%, #150a21 50%, #2b0b1e 100%); border: 1px solid rgba(255,255,255,0.15)!important;">
            
            <!-- WATERMARK LOGO -->
            <div class="position-absolute end-0 bottom-0 opacity-10 p-3 pointer-events-none">
                <i class="fas fa-dumbbell" style="font-size: 10rem; color: #ff0055;"></i>
            </div>

            <!-- CARD HEADER -->
            <div class="p-4 border-bottom border-white border-opacity-10 d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="fw-bold mb-0 text-white tracking-wide d-flex align-items-center gap-2">
                        <i class="fas fa-dumbbell text-danger"></i> FIT<span class="text-danger">ZONE</span> GYM
                    </h4>
                    <span class="text-secondary small">OFFICIAL MEMBERSHIP PASS</span>
                </div>
                <span class="badge bg-danger bg-opacity-25 text-danger border border-danger border-opacity-25 px-3 py-2 rounded-pill font-monospace fw-bold">
                    {{ strtoupper($membership->status) }}
                </span>
            </div>

            <!-- CARD BODY -->
            <div class="p-4">
                <div class="row align-items-center g-3">
                    <div class="col-7">
                        <div class="mb-3">
                            <div class="text-secondary small">Member Name</div>
                            <h5 class="fw-bold text-white mb-0">{{ $membership->user->name ?? 'Member' }}</h5>
                            <div class="text-secondary small">{{ $membership->user->email }}</div>
                        </div>

                        <div class="mb-3">
                            <div class="text-secondary small">Plan Subscribed</div>
                            <span class="badge bg-white text-dark fw-bold px-2.5 py-1 rounded-2">
                                {{ $membership->plan->name ?? 'Gym Pass' }}
                            </span>
                        </div>

                        <div>
                            <div class="text-secondary small">Pass Expiry Date</div>
                            <div class="text-warning fw-bold font-monospace fs-6">
                                <i class="far fa-calendar-alt me-1"></i> {{ $membership->expiry_date->format('d M Y') }}
                            </div>
                        </div>
                    </div>

                    <!-- QR CODE IMAGE GENERATOR -->
                    <div class="col-5 text-center">
                        <div class="p-2 rounded-3 bg-white d-inline-block shadow-sm">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ urlencode($verifyUrl) }}" 
                                 alt="Membership QR Code" class="img-fluid rounded-2" style="max-width: 140px;">
                        </div>
                        <div class="text-secondary font-monospace mt-2" style="font-size:0.75rem;">
                            {{ $membership->qr_code_token }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- CARD FOOTER -->
            <div class="p-3 bg-black bg-opacity-40 border-top border-white border-opacity-10 d-flex justify-content-between align-items-center text-secondary small">
                <span><i class="fas fa-shield-alt text-success me-1"></i> QR Scannable at Entry Desk</span>
                <span class="font-monospace">FitZone SaaS Engine v2.0</span>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    body * { visibility: hidden; }
    #digitalCard, #digitalCard * { visibility: visible; }
    #digitalCard { position: absolute; left: 0; top: 0; width: 100%; }
}
</style>
@endsection
