<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'user_id',
        'membership_plan_id',
        'razorpay_payment_id',
        'razorpay_order_id',
        'razorpay_signature',
        'amount',
        'wallet_amount_used',
        'currency',
        'status',
        'payment_method',
        'paid_at',
    ];

    protected $casts = [
        'amount'             => 'decimal:2',
        'wallet_amount_used' => 'decimal:2',
        'paid_at'            => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function membershipPlan(): BelongsTo
    {
        return $this->belongsTo(MembershipPlan::class, 'membership_plan_id');
    }

    public function userMembership(): BelongsTo
    {
        return $this->belongsTo(UserMembership::class, 'id', 'payment_id');
    }
}
