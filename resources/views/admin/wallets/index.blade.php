@extends('layouts.admin')
@section('title', 'User Wallets Management')
@section('page_title', 'Wallets & Manual Credit/Debit')

@section('content')
<div class="card bg-dark border-secondary border-opacity-10 text-white rounded-4 shadow-sm">
    <div class="card-header border-secondary border-opacity-10 bg-transparent py-3">
        <h5 class="fw-bold mb-0 text-white"><i class="fas fa-wallet text-warning me-2"></i>User Wallets Master List</h5>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">User</th>
                        <th>Email</th>
                        <th>Referral Code</th>
                        <th>Wallet Balance</th>
                        <th class="text-end pe-4">Manual Adjustment</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $u)
                    <tr>
                        <td class="ps-4 fw-bold text-white">{{ $u->name }}</td>
                        <td class="text-secondary small">{{ $u->email }}</td>
                        <td><span class="badge bg-dark border border-secondary text-white font-monospace">{{ $u->referral_code ?? 'N/A' }}</span></td>
                        <td class="text-success fw-bold font-monospace fs-6">₹{{ number_format($u->wallet_balance, 2) }}</td>
                        <td class="text-end pe-4">
                            <button type="button" class="btn btn-sm btn-outline-warning rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#walletModal{{ $u->id }}">
                                <i class="fas fa-edit me-1"></i> Adjust Balance
                            </button>

                            <!-- ADJUSTMENT MODAL -->
                            <div class="modal fade text-start" id="walletModal{{ $u->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content text-white rounded-4 border border-secondary border-opacity-25" style="background:#141414;">
                                        <form action="{{ route('admin.wallets.adjust', $u->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-header border-bottom border-secondary border-opacity-25 py-3">
                                                <h5 class="modal-title fw-bold text-white"><i class="fas fa-coins text-warning me-2"></i>Adjust Wallet for {{ $u->name }}</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <div class="mb-3">
                                                    <label class="form-label text-white small">Action Type</label>
                                                    <select name="type" class="form-select bg-dark border-secondary text-white" required>
                                                        <option value="credit">Credit (+) Add Funds</option>
                                                        <option value="debit">Debit (-) Deduct Funds</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label text-white small">Amount (₹)</label>
                                                    <input type="number" step="0.01" min="1" name="amount" class="form-control bg-dark border-secondary text-white" placeholder="100.00" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label text-white small">Reason / Note</label>
                                                    <input type="text" name="description" class="form-control bg-dark border-secondary text-white" placeholder="Manual bonus credit / cash desk deposit" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-top border-secondary border-opacity-25 p-3">
                                                <button type="button" class="btn btn-secondary btn-sm rounded-pill" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-warning btn-sm rounded-pill px-4 fw-bold">Execute Adjustment</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No users registered yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($users->hasPages())
    <div class="card-footer border-secondary border-opacity-10 bg-transparent py-3">
        {{ $users->links() }}
    </div>
    @endif
</div>
@endsection
