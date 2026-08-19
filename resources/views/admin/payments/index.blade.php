@extends('layouts.admin')
@section('title', 'Payments & Subscriptions')
@section('page_title', 'Manage Payments & Counter Cash Requests')

@section('content')
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show mb-4 border-0 shadow-sm rounded-3" role="alert">
    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if(session('info'))
<div class="alert alert-info alert-dismissible fade show mb-4 border-0 shadow-sm rounded-3" role="alert">
    <i class="fas fa-info-circle me-2"></i>{{ session('info') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="stat-card">
            <div class="stat-icon red"><i class="fas fa-wallet"></i></div>
            <div>
                <div class="stat-num">₹{{ number_format($totalRevenue, 2) }}</div>
                <div class="stat-lbl">Total Paid Membership Revenue</div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="stat-card">
            <div class="stat-icon green"><i class="fas fa-id-card"></i></div>
            <div>
                <div class="stat-num">{{ $activeMembershipsCount }}</div>
                <div class="stat-lbl">Active Paid Subscriptions</div>
            </div>
        </div>
    </div>
</div>

<div class="admin-card">
    <div class="admin-card-header d-flex justify-content-between align-items-center">
        <h5 class="admin-card-title"><i class="fas fa-file-invoice-dollar me-2 text-danger"></i>Transaction Logs & Cash Requests</h5>
    </div>

    <div class="table-responsive admin-table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Txn ID</th>
                    <th>Customer Name</th>
                    <th>Email</th>
                    <th>Plan</th>
                    <th>Amount</th>
                    <th>Method</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $p)
                <tr>
                    <td class="fw-bold text-white"><i class="fas fa-receipt me-2 text-danger"></i>{{ $p->transaction_id }}</td>
                    <td class="text-white">{{ $p->user->name ?? 'N/A' }}</td>
                    <td class="text-secondary small">{{ $p->user->email ?? 'N/A' }}</td>
                    <td class="text-white fw-semibold">{{ $p->membershipPlan->name ?? 'Membership' }}</td>
                    <td class="text-danger fw-bold">₹{{ number_format($p->amount, 2) }}</td>
                    <td>
                        @if($p->payment_method === 'Cash')
                            <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-25 px-2 py-1"><i class="fas fa-money-bill-wave me-1"></i>Cash</span>
                        @else
                            <span class="badge bg-danger bg-opacity-25 text-danger border border-danger border-opacity-25 px-2 py-1"><i class="fas fa-bolt me-1"></i>Razorpay</span>
                        @endif
                    </td>
                    <td class="text-secondary small">{{ $p->created_at->format('d M Y, h:i A') }}</td>
                    <td>
                        @if($p->status === 'paid')
                            <span class="badge bg-success text-white px-3 py-1 rounded-pill">Paid</span>
                        @elseif($p->status === 'pending')
                            <span class="badge bg-warning text-dark px-3 py-1 rounded-pill"><i class="fas fa-clock me-1"></i>Pending</span>
                        @elseif($p->status === 'rejected')
                            <span class="badge bg-danger text-white px-3 py-1 rounded-pill">Rejected</span>
                        @else
                            <span class="badge bg-secondary text-white px-3 py-1 rounded-pill">{{ ucfirst($p->status) }}</span>
                        @endif
                    </td>
                    <td class="text-end">
                        @if($p->status === 'pending')
                            <div class="d-inline-flex gap-2">
                                <form action="{{ route('admin.payments.approve', $p->id) }}" method="POST" onsubmit="return confirm('Accept ₹{{ number_format($p->amount) }} cash payment from {{ $p->user->name ?? 'User' }} and activate membership?');">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success px-3 py-1 rounded-pill text-white fw-bold">
                                        <i class="fas fa-check me-1"></i> Accept
                                    </button>
                                </form>
                                <form action="{{ route('admin.payments.reject', $p->id) }}" method="POST" onsubmit="return confirm('Reject this cash payment request?');">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-danger px-3 py-1 rounded-pill fw-bold">
                                        <i class="fas fa-times me-1"></i> Reject
                                    </button>
                                </form>
                            </div>
                        @elseif($p->status === 'paid')
                            <a href="{{ route('user.invoice.show', $p->id) }}" target="_blank" class="btn-admin-outline btn-admin-sm">
                                <i class="fas fa-file-invoice me-1"></i> Invoice
                            </a>
                        @else
                            <span class="text-secondary small">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center text-muted py-4">No payment records found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $payments->links() }}
    </div>
</div>
@endsection
