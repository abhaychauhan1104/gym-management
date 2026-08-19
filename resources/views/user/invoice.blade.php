@extends('layouts.app')
@section('title', 'Tax Invoice - ' . $payment->transaction_id)

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            {{-- Print & Back Action Bar --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <a href="{{ route('user.payments') }}" class="btn btn-outline-light btn-sm rounded-pill px-3">
                    <i class="fas fa-arrow-left me-2"></i>Back to Payments
                </a>
                <button onclick="window.print()" class="btn btn-danger btn-sm rounded-pill px-4 fw-bold">
                    <i class="fas fa-print me-2"></i>Print / Download Invoice
                </button>
            </div>

            {{-- Printable Tax Invoice Card --}}
            <div class="card bg-dark text-white border border-secondary border-opacity-25 rounded-4 shadow-lg p-4 p-md-5" id="printableInvoice">
                {{-- Header --}}
                <div class="row align-items-center mb-4 pb-4 border-bottom border-secondary border-opacity-25">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <h2 class="fw-extrabold text-danger mb-0" style="font-family:'Bebas Neue',sans-serif;letter-spacing:2px;font-size:2.5rem;">
                            <i class="fas fa-dumbbell me-2"></i>FITZONE GYM
                        </h2>
                        <p class="text-secondary small mb-0">123 Fitness Avenue, Muscle City, NY 10001</p>
                        <p class="text-secondary small mb-0">Email: billing@fitzone.com | Phone: +1 (800) 123-4567</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-50 px-3 py-2 fs-6 rounded-pill mb-2">
                            <i class="fas fa-check-circle me-1"></i> PAID TAX INVOICE
                        </span>
                        <div class="text-secondary small">Invoice No: <strong class="text-white">#INV-{{ $payment->id }}</strong></div>
                        <div class="text-secondary small">Date: <strong class="text-white">{{ $payment->created_at->format('d M Y, h:i A') }}</strong></div>
                    </div>
                </div>

                {{-- Billed To / Transaction Info --}}
                <div class="row mb-4">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <h6 class="text-uppercase text-secondary fw-bold fs-7 mb-2" style="letter-spacing:1px;">BILLED TO</h6>
                        <h5 class="fw-bold text-white mb-1">{{ $payment->user->name }}</h5>
                        <p class="text-secondary small mb-0">{{ $payment->user->email }}</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <h6 class="text-uppercase text-secondary fw-bold fs-7 mb-2" style="letter-spacing:1px;">PAYMENT DETAILS</h6>
                        <p class="text-secondary small mb-0">Txn ID: <span class="font-monospace text-white">{{ $payment->transaction_id }}</span></p>
                        <p class="text-secondary small mb-0">Razorpay ID: <span class="font-monospace text-white">{{ $payment->razorpay_payment_id ?? 'N/A' }}</span></p>
                        <p class="text-secondary small mb-0">Method: <span class="text-white">{{ $payment->payment_method }}</span></p>
                    </div>
                </div>

                {{-- Purchased Plan Details Table --}}
                <div class="table-responsive mb-4">
                    <table class="table table-dark table-borderless align-middle mb-0" style="background:rgba(255,255,255,0.02);border-radius:12px;">
                        <thead class="border-bottom border-secondary border-opacity-25">
                            <tr class="text-secondary small text-uppercase">
                                <th class="py-3 px-3">Membership Description</th>
                                <th class="py-3 px-3">Duration</th>
                                <th class="py-3 px-3 text-end">Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="py-3 px-3">
                                    <div class="fw-bold text-white">{{ $payment->membershipPlan->name ?? 'FitZone Membership' }}</div>
                                    <div class="text-secondary small">Access to gym floor, workout classes, locker room & facilities.</div>
                                </td>
                                <td class="py-3 px-3 text-secondary">{{ $payment->membershipPlan->duration ?? 'Monthly' }}</td>
                                <td class="py-3 px-3 text-end fw-bold fs-5 text-white">₹{{ number_format($payment->amount, 2) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- Totals --}}
                <div class="row justify-content-end mb-4">
                    <div class="col-md-5">
                        <div class="p-3 rounded-3" style="background:rgba(230,57,70,0.05);border:1px solid rgba(230,57,70,0.2);">
                            <div class="d-flex justify-content-between text-secondary mb-2 small">
                                <span>Subtotal</span>
                                <span class="text-white">₹{{ number_format($payment->amount, 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between text-secondary mb-2 small">
                                <span>GST (0%)</span>
                                <span class="text-white">₹0.00</span>
                            </div>
                            <hr class="border-secondary border-opacity-25 my-2">
                            <div class="d-flex justify-content-between text-white fw-bold fs-5">
                                <span>Total Paid</span>
                                <span class="text-danger">₹{{ number_format($payment->amount, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Footer note --}}
                <div class="pt-3 border-top border-secondary border-opacity-25 text-center text-secondary small">
                    <p class="mb-1"><i class="fas fa-heart text-danger me-1"></i> Thank you for choosing FitZone Gym! Present this digital invoice at the reception if needed.</p>
                    <p class="mb-0 text-muted" style="font-size:0.75rem;">This is a computer-generated invoice and does not require a physical signature.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    nav, footer, .d-flex.justify-content-between.align-items-center.mb-4 {
        display: none !important;
    }
    body {
        background: #fff !important;
        color: #000 !important;
    }
    #printableInvoice {
        border: 1px solid #ddd !important;
        background: #fff !important;
        color: #000 !important;
        box-shadow: none !important;
    }
    #printableInvoice * {
        color: #000 !important;
    }
    .text-danger {
        color: #e63946 !important;
    }
}
</style>
@endsection
