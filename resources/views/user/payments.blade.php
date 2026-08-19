@extends('layouts.user')
@section('title', 'Payment History')
@section('page_title', 'Transaction Receipts')

@section('content')
<div class="row g-4 justify-content-center">
    <div class="col-lg-10">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4 border-0 shadow-sm rounded-3" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <div class="user-card">
            <div class="user-card-header d-flex justify-content-between align-items-center">
                <h6 class="user-card-title"><i class="fas fa-file-invoice-dollar text-danger me-2"></i>My Payment Invoices</h6>
                <span class="text-secondary small">Total Records: {{ count($payments) }}</span>
            </div>

            <div class="table-responsive user-table-responsive">
                <table class="user-table">
                    <thead>
                        <tr>
                            <th>Transaction ID</th>
                            <th>Plan Purchased</th>
                            <th>Amount Paid</th>
                            <th>Payment Method</th>
                            <th>Billing Date</th>
                            <th>Status</th>
                            <th class="text-end">Invoice</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $p)
                        <tr>
                            <td class="text-white fw-bold">
                                <i class="fas fa-receipt text-danger me-2"></i>{{ $p->transaction_id ?? $p['txn_id'] ?? 'TXN' }}
                            </td>
                            <td class="text-white">
                                {{ $p->membershipPlan->name ?? $p['plan'] ?? 'Membership Plan' }}
                            </td>
                            <td class="text-danger fw-bold">₹{{ number_format($p->amount ?? $p['amount'], 2) }}</td>
                            <td class="text-secondary">{{ $p->payment_method ?? 'Razorpay' }}</td>
                            <td class="text-secondary small">{{ is_object($p) && isset($p->created_at) ? $p->created_at->format('d M Y') : ($p['date'] ?? '-') }}</td>
                            <td>
                                @php $st = is_object($p) ? strtolower($p->status) : strtolower($p['status'] ?? 'paid'); @endphp
                                @if($st === 'paid')
                                    <span class="badge bg-success text-white px-3 py-1 rounded-pill">Paid</span>
                                @elseif($st === 'pending')
                                    <span class="badge bg-warning text-dark px-3 py-1 rounded-pill"><i class="fas fa-clock me-1"></i>Pending Desk Approval</span>
                                @elseif($st === 'rejected')
                                    <span class="badge bg-danger text-white px-3 py-1 rounded-pill">Rejected</span>
                                @else
                                    <span class="badge bg-secondary text-white px-3 py-1 rounded-pill">{{ ucfirst($st) }}</span>
                                @endif
                            </td>
                            <td class="text-end">
                                @if(is_object($p) && strtolower($p->status) === 'paid')
                                    <a href="{{ route('user.invoice.show', $p->id) }}" target="_blank" class="btn btn-sm btn-outline-danger px-3 py-1 rounded-pill" style="font-size:0.78rem;">
                                        <i class="fas fa-file-pdf me-1"></i> Invoice
                                    </a>
                                @else
                                    <span class="text-secondary small">-</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">
                                <i class="fas fa-receipt fs-3 mb-2 d-block opacity-50"></i>
                                No payment history found. Subscribe to a membership plan to view invoices.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="mt-4 text-center text-secondary small border-top border-secondary border-opacity-10 pt-3">
                <i class="fas fa-info-circle me-1"></i> Tax invoices are generated automatically upon successful Razorpay online settlements.
            </div>
        </div>
    </div>
</div>
@endsection
