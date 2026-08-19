<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\UserMembership;
use Illuminate\Http\Request;

class AdminPaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['user', 'membershipPlan'])->latest()->paginate(15);
        $totalRevenue = Payment::where('status', 'paid')->sum('amount');
        $activeMembershipsCount = UserMembership::where('status', 'active')->where('expiry_date', '>=', now()->toDateString())->count();

        return view('admin.payments.index', compact('payments', 'totalRevenue', 'activeMembershipsCount'));
    }

    /**
     * Approve Pending Cash Payment & Activate User Membership.
     */
    public function approve(Payment $payment)
    {
        if ($payment->status === 'paid') {
            return redirect()->back()->with('info', 'Payment is already marked as Paid.');
        }

        // Update Payment status to paid
        $payment->update([
            'status'  => 'paid',
            'paid_at' => now(),
        ]);

        $userMembership = UserMembership::where('payment_id', $payment->id)->first();
        $plan = $payment->membershipPlan;

        if ($userMembership && $plan) {
            // Check if user has an existing active membership to stack dates
            $existingActive = UserMembership::where('user_id', $payment->user_id)
                ->where('id', '!=', $userMembership->id)
                ->where('status', 'active')
                ->where('expiry_date', '>=', now()->toDateString())
                ->latest('expiry_date')
                ->first();

            if ($existingActive && $existingActive->expiry_date) {
                $startDate = \Carbon\Carbon::parse($existingActive->expiry_date);
            } else {
                $startDate = now();
            }

            $durationLower = strtolower($plan->duration ?? 'monthly');
            if (str_contains($durationLower, 'year') || str_contains($durationLower, 'annual')) {
                $expiryDate = (clone $startDate)->addYear();
            } elseif (str_contains($durationLower, 'quarter') || str_contains($durationLower, '3 month')) {
                $expiryDate = (clone $startDate)->addMonths(3);
            } else {
                $expiryDate = (clone $startDate)->addMonth();
            }

            // Activate membership with stacked dates
            $userMembership->update([
                'start_date'  => $startDate->toDateString(),
                'expiry_date' => $expiryDate->toDateString(),
                'status'      => 'active',
            ]);

            // Process Cashback & Referral Rewards into Wallet
            if ($payment->user) {
                $walletService = app(\App\Services\WalletService::class);
                $walletService->processPurchaseCashbackAndReferral($payment->user, $payment);
            }
        }

        return redirect()->back()->with('success', 'Cash Payment #' . $payment->transaction_id . ' Approved! Membership is now ACTIVE.');
    }

    /**
     * Reject Pending Cash Payment.
     */
    public function reject(Payment $payment)
    {
        $payment->update([
            'status' => 'rejected',
        ]);

        UserMembership::where('payment_id', $payment->id)->update([
            'status' => 'rejected',
        ]);

        return redirect()->back()->with('success', 'Payment request #' . $payment->transaction_id . ' has been Rejected.');
    }
}
