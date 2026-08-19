<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MembershipFreezeRequest;
use App\Models\UserMembership;
use App\Services\MembershipService;
use Illuminate\Http\Request;

class MembershipManagementController extends Controller
{
    protected MembershipService $membershipService;

    public function __construct(MembershipService $membershipService)
    {
        $this->membershipService = $membershipService;
    }

    /**
     * Display all SaaS Memberships (Active, Queued, Paused, Frozen, Expired).
     */
    public function index()
    {
        $memberships = UserMembership::with(['user', 'plan', 'payment'])
            ->latest()
            ->paginate(15);

        $activeCount = UserMembership::where('status', 'active')->count();
        $queuedCount = UserMembership::where('status', 'queued')->count();
        $pausedCount = UserMembership::where('status', 'paused')->count();
        $frozenCount = UserMembership::where('status', 'frozen')->count();

        return view('admin.memberships.index', compact(
            'memberships',
            'activeCount',
            'queuedCount',
            'pausedCount',
            'frozenCount'
        ));
    }

    /**
     * Display all Freeze Requests.
     */
    public function freezes()
    {
        $freezes = MembershipFreezeRequest::with(['user', 'membership.plan'])
            ->latest()
            ->paginate(15);

        $pendingCount = MembershipFreezeRequest::where('status', 'pending')->count();

        return view('admin.memberships.freezes', compact('freezes', 'pendingCount'));
    }

    /**
     * Approve Freeze Request.
     */
    public function approveFreeze(Request $request, MembershipFreezeRequest $freeze)
    {
        if ($freeze->status !== 'pending') {
            return redirect()->back()->with('error', 'This freeze request has already been processed.');
        }

        $this->membershipService->approveFreeze($freeze, $request->input('admin_notes'));

        return redirect()->back()->with('success', 'Freeze request approved! Membership extended by ' . $freeze->freeze_days . ' days.');
    }

    /**
     * Reject Freeze Request.
     */
    public function rejectFreeze(Request $request, MembershipFreezeRequest $freeze)
    {
        if ($freeze->status !== 'pending') {
            return redirect()->back()->with('error', 'This freeze request has already been processed.');
        }

        $this->membershipService->rejectFreeze($freeze, $request->input('admin_notes'));

        return redirect()->back()->with('success', 'Freeze request has been rejected.');
    }

    /**
     * Admin Toggle Pause / Resume.
     */
    public function togglePause(UserMembership $membership)
    {
        if ($membership->status === 'active') {
            $this->membershipService->pauseMembership($membership);
            return redirect()->back()->with('success', 'Membership paused by Admin.');
        } elseif ($membership->status === 'paused') {
            $this->membershipService->resumeMembership($membership);
            return redirect()->back()->with('success', 'Membership resumed by Admin.');
        }

        return redirect()->back()->with('error', 'Only active or paused memberships can be toggled.');
    }
}
