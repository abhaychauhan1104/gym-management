@extends('layouts.user')
@section('title', 'My Membership')
@section('page_title', 'Membership Details')

@section('content')
<div class="row g-4 justify-content-center">
    <div class="col-lg-8">
        <div class="user-card">
            <div class="user-card-header d-flex justify-content-between align-items-center">
                <h6 class="user-card-title"><i class="fas fa-id-card text-danger me-2"></i>Active Gym Pass</h6>
                <span class="badge-active">ACTIVE</span>
            </div>

            <div class="p-4 rounded-4 mb-4" style="background: rgba(255, 255, 255, 0.015); border: 1px solid var(--border);">
                <div class="row align-items-center">
                    <div class="col-md-7 mb-3 mb-md-0">
                        <div class="text-secondary small uppercase tracking-wider mb-1" style="letter-spacing:1px;">Current Plan</div>
                        <h4 class="text-white fw-bold mb-3">{{ $membership['name'] }}</h4>
                        <div class="d-flex flex-wrap gap-4 mt-2">
                            <div>
                                <div class="text-secondary small">Start Date</div>
                                <div class="text-white fw-bold mt-1">{{ $membership['start_date'] }}</div>
                            </div>
                            <div>
                                <div class="text-secondary small">Expiry Date</div>
                                <div class="text-white fw-bold mt-1">{{ $membership['expiry_date'] }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5 text-md-end">
                        <div class="display-5 text-danger fw-bold">₹{{ number_format($membership['price']) }}</div>
                        <div class="text-secondary small">/ {{ $membership['duration'] }} billed</div>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <h6 class="text-white fw-bold mb-3"><i class="fas fa-check-circle text-danger me-2"></i>Included Features & Benefits</h6>
                <ul class="list-unstyled row g-3">
                    @foreach($membership['features'] as $f)
                    <div class="col-md-6">
                        <li class="text-secondary d-flex align-items-center gap-2">
                            <i class="fas fa-check text-success"></i> {{ $f }}
                        </li>
                    </div>
                    @endforeach
                </ul>
            </div>

            <div class="section-divider opacity-10 my-4" style="border-top: 1px solid var(--border);"></div>

            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="text-secondary small">Looking to purchase or renew a gym membership online?</div>
                <a href="{{ route('membership') }}" class="btn-user-primary">
                    <i class="fas fa-shopping-cart me-2"></i> Explore & Purchase Plans Online
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
