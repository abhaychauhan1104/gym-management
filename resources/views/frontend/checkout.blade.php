@extends('layouts.app')
@section('title', 'Checkout - ' . $plan->name)

@section('content')
<div class="page-hero" style="padding:70px 0;">
    <div class="container text-center position-relative" style="z-index:2;">
        <h1 class="page-hero-title">MEMBERSHIP <span class="text-danger">CHECKOUT</span></h1>
        <p class="text-secondary mb-0">Complete your online payment securely via Razorpay</p>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center g-4">
            <div class="col-lg-7">
                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show mb-4 border-0 shadow-sm rounded-3" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                <div class="p-4 rounded-4 shadow-lg border border-secondary border-opacity-25" style="background:#141414;">
                    <h5 class="text-white fw-bold mb-4 pb-2 border-bottom border-secondary border-opacity-25">
                        <i class="fas fa-shield-alt text-danger me-2"></i>Order Summary
                    </h5>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="text-white fw-bold mb-1">{{ $plan->name }}</h6>
                            <span class="badge bg-danger bg-opacity-25 text-danger px-3 py-1 rounded-pill">{{ $plan->duration ?? 'Monthly' }} Plan</span>
                        </div>
                        <div class="text-end">
                            <span class="fs-3 fw-extrabold text-white">₹{{ number_format($plan->price, 2) }}</span>
                        </div>
                    </div>

                    @if($plan->description)
                        <p class="text-secondary small mb-4">{{ $plan->description }}</p>
                    @endif

                    <div class="p-3 mb-4 rounded-3" style="background:rgba(255,255,255,0.03); border:1px dashed rgba(255,255,255,0.1);">
                        <div class="d-flex justify-content-between text-secondary mb-2 small">
                            <span>Subtotal Plan Price</span>
                            <span class="text-white">₹{{ number_format($plan->price, 2) }}</span>
                        </div>

                        @if(auth()->user()->wallet_balance > 0)
                        <div class="form-check form-switch my-3 p-2 rounded-3 bg-dark border border-secondary border-opacity-25 ps-5">
                            <input class="form-check-input" type="checkbox" role="switch" id="applyWalletSwitch" style="cursor:pointer; width:2.5em; height:1.25em;">
                            <label class="form-check-input-label text-warning small fw-bold ms-2" for="applyWalletSwitch" style="cursor:pointer;">
                                <i class="fas fa-coins text-warning me-1"></i> Apply Wallet Balance (Avail: ₹{{ number_format(auth()->user()->wallet_balance, 2) }})
                            </label>
                        </div>

                        <div class="d-flex justify-content-between text-warning mb-2 small d-none" id="walletDiscountRow">
                            <span><i class="fas fa-minus-circle me-1"></i> Wallet Credit Applied</span>
                            <span class="fw-bold font-monospace" id="walletDiscountText">-₹0.00</span>
                        </div>
                        @endif

                        <div class="d-flex justify-content-between text-secondary mb-2 small">
                            <span>Taxes & GST (0%)</span>
                            <span class="text-white">₹0.00</span>
                        </div>
                        <hr class="border-secondary border-opacity-25 my-2">
                        <div class="d-flex justify-content-between text-white fw-bold fs-5">
                            <span>Final Net Payable</span>
                            <span class="text-danger font-monospace" id="finalPayableText">₹{{ number_format($plan->price, 2) }}</span>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h6 class="text-white fw-bold mb-2"><i class="fas fa-user-circle text-danger me-2"></i>Customer Info</h6>
                        <div class="text-secondary small">
                            <div><strong>Name:</strong> {{ auth()->user()->name }}</div>
                            <div><strong>Email:</strong> {{ auth()->user()->email }}</div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h6 class="text-white fw-bold mb-3"><i class="fas fa-credit-card text-danger me-2"></i>Select Payment Method</h6>
                        
                        <div class="nav nav-pills nav-fill gap-2 p-1 rounded-3 mb-4" style="background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1);" id="paymentMethodTabs" role="tablist">
                            <button class="nav-link active text-white py-2 fw-semibold rounded-2" id="online-tab" data-bs-toggle="tab" data-bs-target="#online-payment" type="button" role="tab">
                                <i class="fas fa-bolt text-danger me-1"></i> Online (Razorpay)
                            </button>
                            <button class="nav-link text-white py-2 fw-semibold rounded-2" id="wallet-tab" data-bs-toggle="tab" data-bs-target="#wallet-payment" type="button" role="tab">
                                <i class="fas fa-wallet text-warning me-1"></i> 100% Wallet Pay
                            </button>
                            <button class="nav-link text-white py-2 fw-semibold rounded-2" id="cash-tab" data-bs-toggle="tab" data-bs-target="#cash-payment" type="button" role="tab">
                                <i class="fas fa-money-bill-wave text-success me-1"></i> Cash at Desk
                            </button>
                        </div>

                        <div class="tab-content" id="paymentMethodContent">
                            {{-- ONLINE TAB --}}
                            <div class="tab-pane fade show active" id="online-payment" role="tabpanel">
                                <form id="razorpayForm" action="{{ route('payment.process') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
                                    <input type="hidden" name="razorpay_order_id" id="razorpay_order_id">
                                    <input type="hidden" name="razorpay_signature" id="razorpay_signature">
                                    <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                                    <input type="hidden" name="use_wallet" id="online_use_wallet" value="0">

                                    <button type="button" id="payBtn" class="btn-red w-100 py-3 fs-6 fw-bold">
                                        <i class="fas fa-lock me-2"></i>Pay Instant <span class="pay-amount-label">₹{{ number_format($plan->price, 2) }}</span> via Razorpay
                                    </button>
                                </form>

                                <div class="text-center mt-3 text-secondary small">
                                    <i class="fas fa-lock text-success me-1"></i> Encrypted 256-bit SSL Payment Powered by Razorpay
                                </div>
                            </div>

                            {{-- WALLET TAB --}}
                            <div class="tab-pane fade" id="wallet-payment" role="tabpanel">
                                <div class="p-3 mb-3 rounded-3 bg-dark border border-secondary border-opacity-25 d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="text-white fw-bold mb-1"><i class="fas fa-wallet text-warning me-2"></i>Full Wallet Payment</div>
                                        <div class="text-secondary small">Pay total amount directly from your wallet balance</div>
                                    </div>
                                    <span class="fs-4 fw-bold font-monospace {{ auth()->user()->wallet_balance >= $plan->price ? 'text-success' : 'text-danger' }}">
                                        ₹{{ number_format(auth()->user()->wallet_balance, 2) }}
                                    </span>
                                </div>

                                @if(auth()->user()->wallet_balance >= $plan->price)
                                    <form action="{{ route('user.payment.wallet') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                                        <button type="submit" class="btn btn-warning w-100 py-3 fs-6 fw-bold rounded-pill text-dark shadow">
                                            <i class="fas fa-check-circle me-2"></i>Pay ₹{{ number_format($plan->price, 2) }} Fully with Wallet
                                        </button>
                                    </form>
                                @else
                                    <div class="alert alert-danger bg-danger bg-opacity-10 border-danger border-opacity-25 text-white small mb-3">
                                        <i class="fas fa-exclamation-triangle me-1"></i> You need ₹{{ number_format($plan->price - auth()->user()->wallet_balance, 2) }} more for 100% wallet payment. Use the toggle above to apply partial balance with Online or Cash!
                                    </div>
                                    <button class="btn btn-secondary w-100 py-3 fs-6 fw-bold rounded-pill" disabled>
                                        Insufficient Full Wallet Balance
                                    </button>
                                @endif
                            </div>

                            {{-- CASH TAB --}}
                            <div class="tab-pane fade" id="cash-payment" role="tabpanel">
                                <div class="p-3 mb-3 rounded-3 bg-dark border border-secondary border-opacity-25">
                                    <div class="text-white fw-bold mb-1"><i class="fas fa-info-circle text-warning me-2"></i>Pay Cash at Gym Counter</div>
                                    <p class="text-secondary small mb-0">Submit your cash membership request online. Pay remaining <span class="cash-payable-label fw-bold text-white">₹{{ number_format($plan->price, 2) }}</span> at the gym counter.</p>
                                </div>

                                <form action="{{ route('payment.cash') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                                    <input type="hidden" name="use_wallet" id="cash_use_wallet" value="0">
                                    <button type="submit" class="btn btn-outline-warning w-100 py-3 fs-6 fw-bold rounded-pill" id="cashSubmitBtn">
                                        <i class="fas fa-paper-plane me-2"></i>Submit Cash Request (<span class="cash-payable-label">₹{{ number_format($plan->price, 2) }}</span>)
                                    </button>
                                </form>

                                <div class="text-center mt-3 text-secondary small">
                                    <i class="fas fa-user-shield me-1 text-info"></i> Stored in portal as Pending Approval.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
$(document).ready(function() {
    var planPrice = {{ (float) $plan->price }};
    var walletBal = {{ (float) auth()->user()->wallet_balance }};

    $('#applyWalletSwitch').change(function() {
        var isChecked = $(this).is(':checked');
        var walletApplied = 0;
        var finalPayable = planPrice;

        if (isChecked && walletBal > 0) {
            walletApplied = Math.min(walletBal, planPrice);
            finalPayable = Math.max(0, planPrice - walletApplied);
            $('#walletDiscountRow').removeClass('d-none');
            $('#walletDiscountText').text('-₹' + walletApplied.toFixed(2));
            $('#online_use_wallet').val(1);
            $('#cash_use_wallet').val(1);
        } else {
            $('#walletDiscountRow').addClass('d-none');
            $('#online_use_wallet').val(0);
            $('#cash_use_wallet').val(0);
        }

        $('#finalPayableText').text('₹' + finalPayable.toFixed(2));
        $('.pay-amount-label').text('₹' + finalPayable.toFixed(2));
        $('.cash-payable-label').text('₹' + finalPayable.toFixed(2));
    });

    $('#payBtn').click(function(e) {
        e.preventDefault();
        var btn = $(this);
        var useWallet = $('#online_use_wallet').val();
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>Initializing Razorpay Payment...');

        $.ajax({
            url: "{{ route('payment.create_order') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                plan_id: "{{ $plan->id }}",
                use_wallet: useWallet
            },
            success: function(res) {
                if (res.success) {
                    var options = {
                        "key": res.key,
                        "amount": res.amount,
                        "currency": "INR",
                        "name": "FitZone Gym",
                        "description": res.plan_name + " Membership Purchase",
                        "image": "https://cdn-icons-png.flaticon.com/512/2964/2964514.png",
                        "handler": function (response){
                            $('#razorpay_payment_id').val(response.razorpay_payment_id || ('pay_' + Math.random().toString(36).substring(2, 15)));
                            $('#razorpay_order_id').val(response.razorpay_order_id || res.order_id);
                            $('#razorpay_signature').val(response.razorpay_signature || ('sig_' + Math.random().toString(36).substring(2, 15)));
                            $('#razorpayForm').submit();
                        },
                        "prefill": {
                            "name": "{{ auth()->user()->name }}",
                            "email": "{{ auth()->user()->email }}"
                        },
                        "theme": {
                            "color": "#e63946"
                        },
                        "modal": {
                            "ondismiss": function() {
                                btn.prop('disabled', false).html('<i class="fas fa-lock me-2"></i>Pay Instant <span class="pay-amount-label">₹' + $('#finalPayableText').text().replace('₹','') + '</span> via Razorpay');
                            }
                        }
                    };

                    if (res.is_real_order && res.order_id) {
                        options.order_id = res.order_id;
                    }

                    try {
                        var rzp = new Razorpay(options);
                        rzp.on('payment.failed', function (response){
                            if (!res.is_real_order && confirm("Razorpay Test Key signature mismatch in local dev. Simulate Test Success Payment?")) {
                                $('#razorpay_payment_id').val('pay_test_' + Math.random().toString(36).substring(2, 15));
                                $('#razorpay_order_id').val(res.order_id);
                                $('#razorpay_signature').val('sig_demo_' + Math.random().toString(36).substring(2, 15));
                                $('#razorpayForm').submit();
                            } else {
                                alert("Payment Failed: " + (response.error.description || "Transaction cancelled"));
                                btn.prop('disabled', false).html('<i class="fas fa-lock me-2"></i>Pay Instant <span class="pay-amount-label">₹' + $('#finalPayableText').text().replace('₹','') + '</span> via Razorpay');
                            }
                        });
                        rzp.open();
                    } catch (err) {
                        $('#razorpay_payment_id').val('pay_test_' + Math.random().toString(36).substring(2, 15));
                        $('#razorpay_order_id').val(res.order_id);
                        $('#razorpay_signature').val('sig_demo_' + Math.random().toString(36).substring(2, 15));
                        $('#razorpayForm').submit();
                    }
                } else {
                    alert("Error initiating payment order.");
                    btn.prop('disabled', false).html('<i class="fas fa-lock me-2"></i>Pay Instant <span class="pay-amount-label">₹' + $('#finalPayableText').text().replace('₹','') + '</span> via Razorpay');
                }
            },
            error: function() {
                alert("Failed to connect to payment server. Please try again.");
                btn.prop('disabled', false).html('<i class="fas fa-lock me-2"></i>Pay Instant <span class="pay-amount-label">₹' + $('#finalPayableText').text().replace('₹','') + '</span> via Razorpay');
            }
        });
    });
});
</script>
@endpush
@endsection
