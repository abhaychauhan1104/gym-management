<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\User;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;

class WalletService
{
    /**
     * Credit money into User Wallet.
     */
    public function credit(User $user, float $amount, string $description, ?string $referenceId = null): WalletTransaction
    {
        return DB::transaction(function () use ($user, $amount, $description, $referenceId) {
            $user->refresh();
            $newBalance = round((float) $user->wallet_balance + $amount, 2);

            $user->update(['wallet_balance' => $newBalance]);

            return WalletTransaction::create([
                'user_id'       => $user->id,
                'type'          => 'credit',
                'amount'        => $amount,
                'balance_after' => $newBalance,
                'description'   => $description,
                'reference_id'  => $referenceId,
            ]);
        });
    }

    /**
     * Debit money from User Wallet.
     */
    public function debit(User $user, float $amount, string $description, ?string $referenceId = null): WalletTransaction
    {
        return DB::transaction(function () use ($user, $amount, $description, $referenceId) {
            $user->refresh();
            $currentBalance = (float) $user->wallet_balance;

            if ($currentBalance < $amount) {
                throw new \InvalidArgumentException("Insufficient wallet balance. Available: ₹" . number_format($currentBalance, 2));
            }

            $newBalance = round($currentBalance - $amount, 2);
            $user->update(['wallet_balance' => $newBalance]);

            return WalletTransaction::create([
                'user_id'       => $user->id,
                'type'          => 'debit',
                'amount'        => $amount,
                'balance_after' => $newBalance,
                'description'   => $description,
                'reference_id'  => $referenceId,
            ]);
        });
    }

    /**
     * Award Referral & Purchase Cashback Bonuses upon successful membership purchase.
     */
    public function processPurchaseCashbackAndReferral(User $user, Payment $payment): void
    {
        DB::transaction(function () use ($user, $payment) {
            // 1. Give 5% Cashback on membership purchase into user wallet
            $cashbackAmount = round((float) $payment->amount * 0.05, 2);
            if ($cashbackAmount > 0) {
                $this->credit(
                    $user,
                    $cashbackAmount,
                    "5% Cashback Bonus for Membership Payment #" . $payment->transaction_id,
                    'PAY-' . $payment->id
                );
            }

            // 2. Referral Rewards: If user was referred by someone and this is their first purchase
            if ($user->referred_by) {
                $referrer = User::find($user->referred_by);
                if ($referrer) {
                    $existingReferralReward = WalletTransaction::where('user_id', $referrer->id)
                        ->where('reference_id', 'REF-USER-' . $user->id)
                        ->exists();

                    if (!$existingReferralReward) {
                        // ₹200 to Referrer
                        $this->credit(
                            $referrer,
                            200.00,
                            "Referral Bonus for inviting " . $user->name,
                            'REF-USER-' . $user->id
                        );

                        // ₹100 Welcome Referral Bonus to New User
                        $this->credit(
                            $user,
                            100.00,
                            "Welcome Referral Signup Bonus",
                            'REF-WELCOME-' . $user->id
                        );
                    }
                }
            }
        });
    }
}
