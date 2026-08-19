<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FamilyMember;
use App\Models\User;
use App\Services\WalletService;
use Illuminate\Http\Request;

class WalletAndFamilyController extends Controller
{
    protected WalletService $walletService;

    public function __construct(WalletService $walletService)
    {
        $this->walletService = $walletService;
    }

    /**
     * Admin Wallet Management view.
     */
    public function wallets()
    {
        $users = User::latest()->paginate(15);
        return view('admin.wallets.index', compact('users'));
    }

    /**
     * Admin Manual Credit/Debit to User Wallet.
     */
    public function adjustWallet(Request $request, User $user)
    {
        $request->validate([
            'type'        => 'required|in:credit,debit',
            'amount'      => 'required|numeric|min:1',
            'description' => 'required|string|max:255',
        ]);

        $amount = (float) $request->amount;
        $desc = "Admin Adjustment: " . $request->description;

        try {
            if ($request->type === 'credit') {
                $this->walletService->credit($user, $amount, $desc, 'ADMIN-' . auth()->id());
                return redirect()->back()->with('success', 'Credited ₹' . number_format($amount, 2) . ' to ' . $user->name . "'s wallet.");
            } else {
                $this->walletService->debit($user, $amount, $desc, 'ADMIN-' . auth()->id());
                return redirect()->back()->with('success', 'Debited ₹' . number_format($amount, 2) . ' from ' . $user->name . "'s wallet.");
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Admin Family Members requests view.
     */
    public function familyMembers()
    {
        $familyMembers = FamilyMember::with('primaryUser')->latest()->paginate(15);
        $pendingCount = FamilyMember::where('status', 'pending')->count();

        return view('admin.family.index', compact('familyMembers', 'pendingCount'));
    }

    /**
     * Approve Family Member.
     */
    public function approveFamily(Request $request, FamilyMember $family)
    {
        $family->update([
            'status'      => 'approved',
            'admin_notes' => $request->input('admin_notes'),
        ]);

        return redirect()->back()->with('success', 'Family member approved successfully.');
    }

    /**
     * Reject Family Member.
     */
    public function rejectFamily(Request $request, FamilyMember $family)
    {
        $family->update([
            'status'      => 'rejected',
            'admin_notes' => $request->input('admin_notes'),
        ]);

        return redirect()->back()->with('success', 'Family member request rejected.');
    }
}
