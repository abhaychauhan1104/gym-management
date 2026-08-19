<?php

namespace App\Services;

use App\Models\MembershipFreezeRequest;
use App\Models\MembershipPlan;
use App\Models\MembershipUpgrade;
use App\Models\Payment;
use App\Models\User;
use App\Models\UserMembership;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class MembershipService
{
    /**
     * Helper to calculate expiry date from a given base date and plan duration string.
     */
    public static function calculateExpiryDate(Carbon $baseDate, string $duration): Carbon
    {
        $durationLower = strtolower($duration);
        $date = (clone $baseDate);

        if (str_contains($durationLower, 'year') || str_contains($durationLower, 'annual')) {
            return $date->addYear();
        } elseif (str_contains($durationLower, 'quarter') || str_contains($durationLower, '3 month')) {
            return $date->addMonths(3);
        } else {
            return $date->addMonth();
        }
    }

    /**
     * Process queue: If active membership expired, activate next queued plan.
     */
    public function processQueue(int $userId): ?UserMembership
    {
        return DB::transaction(function () use ($userId) {
            $active = UserMembership::where('user_id', $userId)
                ->where('status', 'active')
                ->where('expiry_date', '>=', now()->toDateString())
                ->first();

            if ($active) {
                return $active;
            }

            // Mark expired active ones
            UserMembership::where('user_id', $userId)
                ->where('status', 'active')
                ->where('expiry_date', '<', now()->toDateString())
                ->update(['status' => 'expired']);

            // Find next queued membership
            $queued = UserMembership::where('user_id', $userId)
                ->where('status', 'queued')
                ->orderBy('id', 'asc')
                ->first();

            if ($queued) {
                $startDate = now();
                $expiryDate = self::calculateExpiryDate($startDate, $queued->plan->duration ?? 'Monthly');

                $queued->update([
                    'start_date'  => $startDate->toDateString(),
                    'expiry_date' => $expiryDate->toDateString(),
                    'status'      => 'active',
                ]);

                return $queued;
            }

            return null;
        });
    }

    /**
     * Handle purchasing a plan: Active vs Renewal vs Queueing.
     */
    public function purchaseOrQueuePlan(User $user, MembershipPlan $plan, Payment $payment, bool $isCash = false): UserMembership
    {
        return DB::transaction(function () use ($user, $plan, $payment, $isCash) {
            $active = UserMembership::where('user_id', $user->id)
                ->where('status', 'active')
                ->where('expiry_date', '>=', now()->toDateString())
                ->latest('expiry_date')
                ->first();

            if (!$active) {
                // Case 1: No active membership -> New Active (or Pending if Cash)
                $startDate = now();
                $expiryDate = self::calculateExpiryDate($startDate, $plan->duration ?? 'Monthly');

                return UserMembership::create([
                    'user_id'            => $user->id,
                    'membership_plan_id' => $plan->id,
                    'payment_id'         => $payment->id,
                    'start_date'         => $startDate->toDateString(),
                    'expiry_date'        => $expiryDate->toDateString(),
                    'status'             => $isCash ? 'pending' : 'active',
                ]);
            }

            // Case 2: Active membership exists
            if ($active->membership_plan_id === $plan->id) {
                // RENEWAL: Extend current active membership expiry date
                $currentExpiry = Carbon::parse($active->expiry_date);
                $newExpiry = self::calculateExpiryDate($currentExpiry, $plan->duration ?? 'Monthly');

                if (!$isCash) {
                    $active->update(['expiry_date' => $newExpiry->toDateString()]);
                }

                return UserMembership::create([
                    'user_id'            => $user->id,
                    'membership_plan_id' => $plan->id,
                    'payment_id'         => $payment->id,
                    'start_date'         => $currentExpiry->toDateString(),
                    'expiry_date'        => $newExpiry->toDateString(),
                    'status'             => $isCash ? 'pending' : 'active',
                ]);
            }

            // Case 3: Different plan -> Add to Membership QUEUE
            $lastQueuedOrActive = UserMembership::where('user_id', $user->id)
                ->whereIn('status', ['active', 'queued'])
                ->latest('expiry_date')
                ->first();

            $baseDate = $lastQueuedOrActive ? Carbon::parse($lastQueuedOrActive->expiry_date) : now();
            $expiryDate = self::calculateExpiryDate($baseDate, $plan->duration ?? 'Monthly');

            return UserMembership::create([
                'user_id'            => $user->id,
                'membership_plan_id' => $plan->id,
                'payment_id'         => $payment->id,
                'start_date'         => $baseDate->toDateString(),
                'expiry_date'        => $expiryDate->toDateString(),
                'status'             => $isCash ? 'pending_queued' : 'queued',
            ]);
        });
    }

    /**
     * Calculate membership upgrade remaining value & upgrade price.
     */
    public function calculateUpgrade(UserMembership $activeMembership, MembershipPlan $newPlan): array
    {
        $startDate = Carbon::parse($activeMembership->start_date);
        $expiryDate = Carbon::parse($activeMembership->expiry_date);
        $today = Carbon::today();

        $totalDays = max(1, $startDate->diffInDays($expiryDate));
        $remainingDays = max(0, $today->diffInDays($expiryDate, false));

        $originalPrice = (float) ($activeMembership->plan->price ?? 0);
        $dailyRate = $originalPrice / $totalDays;
        $remainingValue = round($remainingDays * $dailyRate, 2);

        $newPrice = (float) $newPlan->price;
        $upgradeCost = max(0, round($newPrice - $remainingValue, 2));

        return [
            'total_days'      => $totalDays,
            'remaining_days'  => $remainingDays,
            'remaining_value' => $remainingValue,
            'new_plan_price'  => $newPrice,
            'upgrade_cost'    => $upgradeCost,
        ];
    }

    /**
     * Apply membership upgrade.
     */
    public function applyUpgrade(UserMembership $activeMembership, MembershipPlan $newPlan, Payment $payment): MembershipUpgrade
    {
        return DB::transaction(function () use ($activeMembership, $newPlan, $payment) {
            $upgradeData = $this->calculateUpgrade($activeMembership, $newPlan);

            $upgrade = MembershipUpgrade::create([
                'user_id'            => $activeMembership->user_id,
                'user_membership_id' => $activeMembership->id,
                'from_plan_id'       => $activeMembership->membership_plan_id,
                'to_plan_id'         => $newPlan->id,
                'remaining_value'    => $upgradeData['remaining_value'],
                'amount_paid'        => $payment->amount,
                'payment_id'         => $payment->id,
                'status'             => 'completed',
            ]);

            $startDate = now();
            $expiryDate = self::calculateExpiryDate($startDate, $newPlan->duration ?? 'Monthly');

            $activeMembership->update([
                'membership_plan_id' => $newPlan->id,
                'payment_id'         => $payment->id,
                'start_date'         => $startDate->toDateString(),
                'expiry_date'        => $expiryDate->toDateString(),
                'status'             => 'active',
            ]);

            return $upgrade;
        });
    }

    /**
     * Pause an active membership.
     */
    public function pauseMembership(UserMembership $membership): bool
    {
        if ($membership->status !== 'active') {
            return false;
        }

        return $membership->update([
            'status'    => 'paused',
            'paused_at' => now(),
        ]);
    }

    /**
     * Resume a paused membership.
     */
    public function resumeMembership(UserMembership $membership): bool
    {
        if ($membership->status !== 'paused' || !$membership->paused_at) {
            return false;
        }

        $pausedDays = max(1, (int) Carbon::parse($membership->paused_at)->diffInDays(now()));
        $newExpiry = Carbon::parse($membership->expiry_date)->addDays($pausedDays);

        return $membership->update([
            'status'            => 'active',
            'expiry_date'       => $newExpiry->toDateString(),
            'paused_at'         => null,
            'total_paused_days' => $membership->total_paused_days + $pausedDays,
        ]);
    }

    /**
     * Request membership freeze.
     */
    public function requestFreeze(UserMembership $membership, string $startDate, string $endDate, ?string $reason): MembershipFreezeRequest
    {
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        $freezeDays = max(1, $start->diffInDays($end) + 1);

        return MembershipFreezeRequest::create([
            'user_id'            => $membership->user_id,
            'user_membership_id' => $membership->id,
            'start_date'         => $start->toDateString(),
            'end_date'           => $end->toDateString(),
            'freeze_days'        => $freezeDays,
            'reason'             => $reason,
            'status'             => 'pending',
        ]);
    }

    /**
     * Approve membership freeze.
     */
    public function approveFreeze(MembershipFreezeRequest $freezeRequest, ?string $adminNotes = null): bool
    {
        return DB::transaction(function () use ($freezeRequest, $adminNotes) {
            $membership = $freezeRequest->membership;
            $newExpiry = Carbon::parse($membership->expiry_date)->addDays($freezeRequest->freeze_days);

            $membership->update([
                'status'          => 'frozen',
                'frozen_at'       => now(),
                'freeze_end_date' => $freezeRequest->end_date,
                'expiry_date'     => $newExpiry->toDateString(),
            ]);

            return $freezeRequest->update([
                'status'      => 'approved',
                'admin_notes' => $adminNotes,
            ]);
        });
    }

    /**
     * Reject membership freeze.
     */
    public function rejectFreeze(MembershipFreezeRequest $freezeRequest, ?string $adminNotes = null): bool
    {
        return $freezeRequest->update([
            'status'      => 'rejected',
            'admin_notes' => $adminNotes,
        ]);
    }
}
