<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\UserMembership;
use App\Models\WorkoutSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class DashboardController extends Controller
{
    /**
     * Display user dashboard home.
     */
    public function index()
    {
        $user = Auth::user();
        
        $activeMembershipObj = UserMembership::where('user_id', $user->id)
            ->where('status', 'active')
            ->where('expiry_date', '>=', now()->toDateString())
            ->with('plan')
            ->latest('expiry_date')
            ->first();

        if ($activeMembershipObj) {
            $membership = [
                'name'        => $activeMembershipObj->plan->name ?? '1-Month Pass',
                'price'       => $activeMembershipObj->plan->price ?? 0,
                'duration'    => $activeMembershipObj->plan->duration ?? 'Monthly',
                'start_date'  => $activeMembershipObj->start_date->format('d M Y'),
                'expiry_date' => $activeMembershipObj->expiry_date->format('d M Y'),
                'status'      => 'Active',
            ];
            $hasActivePass = true;
        } else {
            $membership = [
                'name'        => 'No Active Pass',
                'price'       => 0,
                'duration'    => '-',
                'start_date'  => '-',
                'expiry_date' => '-',
                'status'      => 'Inactive',
            ];
            $hasActivePass = false;
        }

        $paymentsList = Payment::where('user_id', $user->id)
            ->with('membershipPlan')
            ->latest()
            ->take(5)
            ->get();

        $payments = $paymentsList->map(function ($p) {
            return [
                'id'       => $p->id,
                'txn_id'   => $p->transaction_id,
                'amount'   => $p->amount,
                'status'   => ucfirst($p->status),
                'date'     => $p->created_at->format('d M Y'),
                'plan'     => $p->membershipPlan->name ?? 'Plan',
            ];
        })->toArray();

        $showExpiryAlert = false;
        $daysRemaining = null;

        if ($activeMembershipObj) {
            $today = \Carbon\Carbon::today();
            $expiry = \Carbon\Carbon::parse($activeMembershipObj->expiry_date)->startOfDay();
            $daysRemaining = (int) $today->diffInDays($expiry, false);

            if ($daysRemaining >= 0 && $daysRemaining <= 5) {
                $showExpiryAlert = true;
            }
        }

        $schedules = WorkoutSchedule::where('is_active', true)->orderBy('sort_order', 'asc')->get();
        $todayDay = now()->format('l');

        return view('user.dashboard', compact(
            'user', 
            'membership', 
            'hasActivePass', 
            'payments', 
            'schedules', 
            'todayDay', 
            'showExpiryAlert', 
            'daysRemaining'
        ));
    }

    /**
     * Show profile update page.
     */
    public function profile()
    {
        $user = Auth::user();
        return view('user.profile', compact('user'));
    }

    /**
     * Update user profile.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:15'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->save();

        if ($request->filled('phone')) {
            session(['user_phone' => $request->phone]);
        }
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/avatars'), $filename);
            session(['user_photo' => 'uploads/avatars/' . $filename]);
        }

        return redirect()->route('user.profile')->with('success', 'Profile updated successfully!');
    }

    /**
     * Show membership details.
     */
    public function membership()
    {
        $user = Auth::user();
        $activeMembershipObj = UserMembership::where('user_id', $user->id)
            ->where('status', 'active')
            ->where('expiry_date', '>=', now()->toDateString())
            ->with('plan')
            ->latest('expiry_date')
            ->first();

        if ($activeMembershipObj) {
            $membership = [
                'id'          => $activeMembershipObj->id,
                'name'        => $activeMembershipObj->plan->name ?? 'Membership',
                'price'       => $activeMembershipObj->plan->price ?? 0,
                'duration'    => $activeMembershipObj->plan->duration ?? 'Monthly',
                'start_date'  => $activeMembershipObj->start_date->format('d M Y'),
                'expiry_date' => $activeMembershipObj->expiry_date->format('d M Y'),
                'status'      => 'Active',
                'features'    => is_array($activeMembershipObj->plan->features) ? $activeMembershipObj->plan->features : (json_decode($activeMembershipObj->plan->features, true) ?? ['Unlimited Gym Access', 'Fixed 7-Day Workout Routine', 'Locker Room & Sauna']),
            ];
        } else {
            $membership = [
                'id'          => null,
                'name'        => 'No Active Plan',
                'price'       => 0,
                'duration'    => 'N/A',
                'start_date'  => '-',
                'expiry_date' => '-',
                'status'      => 'Inactive',
                'features'    => ['Purchase a 1-Month Pass to unlock fixed daily workout routines'],
            ];
        }

        return view('user.membership', compact('membership'));
    }

    /**
     * Show payment history list.
     */
    public function payments()
    {
        $user = Auth::user();
        $payments = Payment::where('user_id', $user->id)
            ->with('membershipPlan')
            ->latest()
            ->get();

        return view('user.payments', compact('payments'));
    }

    /**
     * Show fixed weekly workout schedule included in 1-Month Pass.
     */
    public function bookings()
    {
        $user = Auth::user();
        $activeMembershipObj = UserMembership::where('user_id', $user->id)
            ->where('status', 'active')
            ->where('expiry_date', '>=', now()->toDateString())
            ->with('plan')
            ->latest('expiry_date')
            ->first();

        $hasActivePass = (bool) $activeMembershipObj;
        $expiryDate = $activeMembershipObj ? $activeMembershipObj->expiry_date->format('d M Y') : null;
        $schedules = WorkoutSchedule::where('is_active', true)->orderBy('sort_order', 'asc')->get();
        $todayDay = now()->format('l');

        return view('user.bookings', compact('schedules', 'hasActivePass', 'expiryDate', 'todayDay'));
    }

    /**
     * Show settings options.
     */
    public function settings()
    {
        return view('user.settings');
    }

    /**
     * Update user credentials password.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        $user = Auth::user();
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('user.settings')->with('success', 'Password updated successfully!');
    }
}
