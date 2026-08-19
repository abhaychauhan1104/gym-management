<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MembershipUpgrade extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'user_membership_id',
        'from_plan_id',
        'to_plan_id',
        'remaining_value',
        'amount_paid',
        'payment_id',
        'status',
    ];

    protected $casts = [
        'remaining_value' => 'decimal:2',
        'amount_paid'     => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function membership(): BelongsTo
    {
        return $this->belongsTo(UserMembership::class, 'user_membership_id');
    }

    public function fromPlan(): BelongsTo
    {
        return $this->belongsTo(MembershipPlan::class, 'from_plan_id');
    }

    public function toPlan(): BelongsTo
    {
        return $this->belongsTo(MembershipPlan::class, 'to_plan_id');
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }
}
