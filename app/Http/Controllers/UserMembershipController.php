<?php

namespace App\Http\Controllers;

use App\Models\MembershipFreezeRequest;
use App\Models\MembershipPlan;
use App\Models\Payment;
use App\Models\UserMembership;
use App\Services\MembershipService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class UserMembershipController extends Controller
{
    protected MembershipService $membershipService;

    public function __construct(MembershipService $membershipService)
    {
        $this->membershipService = $membershipService;
    }

    /**
     * Show SaaS Membership Dashboard with Active, Queue, Freeze & Pause options.
     */
    public function index()
    {
        $user = Auth::user();

        // Process queue if needed
        $this->membershipService->processQueue($user->id);

        $activeMembership = UserMembership::where('user_id', $user->id)
            ->whereIn('status', ['active', 'paused', 'frozen'])
            ->with(['plan', 'payment'])
            ->latest('expiry_date')
            ->first();

        $queuedMemberships = UserMembership::where('user_id', $user->id)
            ->whereIn('status', ['queued', 'pending_queued'])
            ->with(['plan', 'payment'])
            ->orderBy('id', 'asc')
            ->get();

        $allMemberships = UserMembership::where('user_id', $user->id)
            ->with(['plan', 'payment'])
            ->latest()
            ->paginate(10);

        $freezeRequests = MembershipFreezeRequest::where('user_id', $user->id)
            ->with('membership.plan')
            ->latest()
            ->get();

        $availablePlans = MembershipPlan::active()->get();

        return view('user.membership_saas', compact(
            'user',
            'activeMembership',
            'queuedMemberships',
            'allMemberships',
            'freezeRequests',
            'availablePlans'
        ));
    }

    /**
     * Show Upgrade Calculation Page.
     */
    public function showUpgrade(MembershipPlan $plan)
    {
        $user = Auth::user();
        $activeMembership = UserMembership::where('user_id', $user->id)
            ->where('status', 'active')
            ->where('expiry_date', '>=', now()->toDateString())
            ->latest('expiry_date')
            ->first();

        if (!$activeMembership) {
            return redirect()->route('membership')->with('error', 'You must have an active membership to perform an upgrade.');
        }

        if ($activeMembership->membership_plan_id === $plan->id) {
            return redirect()->route('membership')->with('info', 'You are already subscribed to this plan.');
        }

        $calculation = $this->membershipService->calculateUpgrade($activeMembership, $plan);
        $razorpayKey = config('services.razorpay.key', env('RAZORPAY_KEY'));

        return view('user.membership_upgrade', compact('activeMembership', 'plan', 'calculation', 'razorpayKey'));
    }

    /**
     * Process Membership Upgrade (Razorpay or Cash).
     */
    public function processUpgrade(Request $request, MembershipPlan $plan)
    {
        $request->validate([
            'payment_method' => 'required|in:online,cash',
        ]);

        $user = Auth::user();
        $activeMembership = UserMembership::where('user_id', $user->id)
            ->where('status', 'active')
            ->where('expiry_date', '>=', now()->toDateString())
            ->latest('expiry_date')
            ->first();

        if (!$activeMembership) {
            return redirect()->route('membership')->with('error', 'No active membership found to upgrade.');
        }

        $calc = $this->membershipService->calculateUpgrade($activeMembership, $plan);
        $upgradePrice = $calc['upgrade_cost'];

        if ($request->payment_method === 'cash') {
            $txnId = 'UPG' . strtoupper(Str::random(8));
            $payment = Payment::create([
                'transaction_id'     => $txnId,
                'user_id'            => $user->id,
                'membership_plan_id' => $plan->id,
                'amount'             => $upgradePrice,
                'currency'           => 'INR',
                'status'             => 'pending',
                'payment_method'     => 'Cash (Upgrade)',
                'paid_at'            => null,
            ]);

            return redirect()->route('user.membership.saas')
                ->with('success', 'Upgrade request submitted! Pay ₹' . number_format($upgradePrice, 2) . ' at desk to finalize upgrade to ' . $plan->name . '.');
        }

        // Razorpay or instant completion
        $txnId = 'UPG' . strtoupper(Str::random(8));
        $payment = Payment::create([
            'transaction_id'      => $txnId,
            'user_id'             => $user->id,
            'membership_plan_id'  => $plan->id,
            'razorpay_payment_id' => $request->razorpay_payment_id ?? ('pay_upg_' . Str::random(10)),
            'razorpay_order_id'   => $request->razorpay_order_id ?? ('ord_upg_' . Str::random(10)),
            'razorpay_signature'  => $request->razorpay_signature ?? 'sig_upg_demo',
            'amount'              => $upgradePrice,
            'currency'            => 'INR',
            'status'              => 'paid',
            'payment_method'      => 'Razorpay (Upgrade)',
            'paid_at'             => now(),
        ]);

        $this->membershipService->applyUpgrade($activeMembership, $plan, $payment);

        return redirect()->route('user.membership.saas')
            ->with('success', 'Congratulations! Your membership has been upgraded to ' . $plan->name . ' successfully!');
    }

    /**
     * Pause Active Membership.
     */
    public function pause()
    {
        $user = Auth::user();
        $activeMembership = UserMembership::where('user_id', $user->id)
            ->where('status', 'active')
            ->latest('expiry_date')
            ->first();

        if (!$activeMembership) {
            return redirect()->back()->with('error', 'No active membership available to pause.');
        }

        $this->membershipService->pauseMembership($activeMembership);

        return redirect()->back()->with('success', 'Your membership has been PAUSED. Resume anytime from your dashboard.');
    }

    /**
     * Resume Paused Membership.
     */
    public function resume()
    {
        $user = Auth::user();
        $pausedMembership = UserMembership::where('user_id', $user->id)
            ->where('status', 'paused')
            ->first();

        if (!$pausedMembership) {
            return redirect()->back()->with('error', 'No paused membership found to resume.');
        }

        $this->membershipService->resumeMembership($pausedMembership);

        return redirect()->back()->with('success', 'Welcome back! Your membership has been RESUMED and expiry extended.');
    }

    /**
     * Submit Freeze Request.
     */
    public function storeFreeze(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date|after_or_equal:today',
            'end_date'   => 'required|date|after:start_date',
            'reason'     => 'nullable|string|max:500',
        ]);

        $user = Auth::user();
        $activeMembership = UserMembership::where('user_id', $user->id)
            ->whereIn('status', ['active', 'paused'])
            ->latest('expiry_date')
            ->first();

        if (!$activeMembership) {
            return redirect()->back()->with('error', 'You must have an active membership to request a freeze.');
        }

        $this->membershipService->requestFreeze(
            $activeMembership,
            $request->start_date,
            $request->end_date,
            $request->reason
        );

        return redirect()->back()->with('success', 'Membership Freeze request submitted! Admin will review and approve shorty.');
    }
}
