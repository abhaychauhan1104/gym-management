<?php

namespace App\Http\Controllers;

use App\Models\FamilyMember;
use App\Models\MembershipPlan;
use App\Models\Payment;
use App\Services\MembershipService;
use App\Services\WalletService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class UserWalletController extends Controller
{
    protected WalletService $walletService;
    protected MembershipService $membershipService;

    public function __construct(WalletService $walletService, MembershipService $membershipService)
    {
        $this->walletService = $walletService;
        $this->membershipService = $membershipService;
    }

    /**
     * Display Wallet, Referrals & Family Hub.
     */
    public function index()
    {
        $user = Auth::user();
        $user->refresh();

        if (empty($user->referral_code)) {
            $user->update(['referral_code' => 'FIT' . strtoupper(Str::random(6))]);
        }

        $referralUrl = route('register') . '?ref=' . $user->referral_code;

        $walletTransactions = $user->walletTransactions()->paginate(10);
        $familyMembers = $user->familyMembers;
        $referrals = $user->referrals()->with('memberships')->get();

        return view('user.wallet', compact(
            'user',
            'referralUrl',
            'walletTransactions',
            'familyMembers',
            'referrals'
        ));
    }

    /**
     * Process payment using Wallet Balance.
     */
    public function payWithWallet(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|exists:membership_plans,id',
        ]);

        $user = Auth::user();
        $plan = MembershipPlan::findOrFail($request->plan_id);

        if ((float) $user->wallet_balance < (float) $plan->price) {
            return redirect()->back()->with('error', 'Insufficient wallet balance. Available: ₹' . number_format($user->wallet_balance, 2));
        }

        $txnId = 'WLT' . strtoupper(Str::random(10));

        // Create Paid Payment record using Wallet
        $payment = Payment::create([
            'transaction_id'      => $txnId,
            'user_id'             => $user->id,
            'membership_plan_id'  => $plan->id,
            'razorpay_payment_id' => 'wallet_' . Str::random(12),
            'razorpay_order_id'   => 'ord_wlt_' . Str::random(12),
            'razorpay_signature'  => 'sig_wlt_internal',
            'amount'              => $plan->price,
            'currency'            => 'INR',
            'status'              => 'paid',
            'payment_method'      => 'Wallet Balance',
            'paid_at'             => now(),
        ]);

        // Debit Wallet
        $this->walletService->debit(
            $user,
            (float) $plan->price,
            "Purchased " . $plan->name . " via Wallet",
            'PAY-' . $payment->id
        );

        // Process SaaS Membership purchase
        $userMembership = $this->membershipService->purchaseOrQueuePlan($user, $plan, $payment, false);

        // Process Cashback & Referrals
        $this->walletService->processPurchaseCashbackAndReferral($user, $payment);

        return redirect()->route('user.invoice.show', $payment->id)
            ->with('success', 'Payment successful using Wallet Balance! 5% Cashback added to wallet.');
    }

    /**
     * Submit Family Member request.
     */
    public function storeFamilyMember(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'relationship' => 'required|string|max:100',
            'phone'        => 'nullable|string|max:20',
            'email'        => 'nullable|email|max:255',
        ]);

        $user = Auth::user();

        FamilyMember::create([
            'primary_user_id' => $user->id,
            'name'            => $request->name,
            'relationship'    => $request->relationship,
            'phone'           => $request->phone,
            'email'           => $request->email,
            'status'          => 'pending',
        ]);

        return redirect()->back()->with('success', 'Family member request submitted! Awaiting Admin approval.');
    }
}
