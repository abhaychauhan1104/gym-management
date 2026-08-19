@extends('layouts.user')
@section('title', 'Upgrade Membership')
@section('page_title', 'Membership Upgrade')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="user-card">
            <div class="user-card-header d-flex justify-content-between align-items-center">
                <h6 class="user-card-title"><i class="fas fa-level-up-alt text-danger me-2"></i>Prorated Plan Upgrade Calculation</h6>
                <a href="{{ route('user.membership.saas') }}" class="btn btn-sm btn-outline-secondary text-white rounded-pill px-3">
                    <i class="fas fa-arrow-left me-1"></i> Back to Portal
                </a>
            </div>

            <!-- COMPARISON SUMMARY -->
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="p-3 rounded-3 bg-dark border border-secondary border-opacity-10">
                        <div class="text-secondary small mb-1">Current Active Plan</div>
                        <h5 class="text-white fw-bold mb-1">{{ $activeMembership->plan->name }}</h5>
                        <div class="text-danger small">Expires: {{ $activeMembership->expiry_date->format('d M Y') }}</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 rounded-3 bg-danger bg-opacity-10 border border-danger border-opacity-25">
                        <div class="text-secondary small mb-1">Target Upgrade Plan</div>
                        <h5 class="text-white fw-bold mb-1">{{ $plan->name }}</h5>
                        <div class="text-success small">Full Price: ₹{{ number_format($plan->price) }} / {{ $plan->duration }}</div>
                    </div>
                </div>
            </div>

            <!-- PRORATED CALCULATION BREAKDOWN TABLE -->
            <div class="table-responsive user-table-responsive mb-4">
                <table class="user-table align-middle">
                    <thead>
                        <tr>
                            <th>Calculation Item</th>
                            <th class="text-end">Value</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-white">Total Active Plan Days</td>
                            <td class="text-end text-white font-monospace">{{ $calculation['total_days'] }} Days</td>
                        </tr>
                        <tr>
                            <td class="text-white">Remaining Active Days</td>
                            <td class="text-end text-white font-monospace">{{ $calculation['remaining_days'] }} Days</td>
                        </tr>
                        <tr>
                            <td class="text-white">Prorated Remaining Credit Value</td>
                            <td class="text-end text-success font-monospace fw-bold">- ₹{{ number_format($calculation['remaining_value'], 2) }}</td>
                        </tr>
                        <tr>
                            <td class="text-white">New Plan Price</td>
                            <td class="text-end text-white font-monospace">₹{{ number_format($calculation['new_plan_price'], 2) }}</td>
                        </tr>
                        <tr class="table-active border-top border-secondary border-opacity-25">
                            <td class="text-white fw-bold fs-6">Net Upgrade Amount to Pay</td>
                            <td class="text-end text-danger fw-bold fs-5 font-monospace">₹{{ number_format($calculation['upgrade_cost'], 2) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- PAYMENT OPTIONS FOR UPGRADE -->
            <form action="{{ route('user.membership.upgrade.process', $plan->id) }}" method="POST" id="upgradeForm">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <button type="submit" name="payment_method" value="online" class="btn btn-danger w-100 py-3 rounded-3 fw-bold shadow">
                            <i class="fas fa-credit-card me-2"></i> Pay ₹{{ number_format($calculation['upgrade_cost'], 2) }} Online
                        </button>
                    </div>
                    <div class="col-md-6">
                        <button type="submit" name="payment_method" value="cash" class="btn btn-outline-light w-100 py-3 rounded-3 fw-bold border-secondary">
                            <i class="fas fa-money-bill-wave me-2"></i> Pay at Counter (Desk Cash)
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
