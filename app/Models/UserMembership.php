<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UserMembership extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'membership_plan_id',
        'payment_id',
        'start_date',
        'expiry_date',
        'status',
        'qr_code_token',
        'paused_at',
        'total_paused_days',
        'frozen_at',
        'freeze_end_date',
    ];

    protected static function booted()
    {
        static::creating(function ($membership) {
            if (empty($membership->qr_code_token)) {
                $membership->qr_code_token = 'MCRD-' . strtoupper(\Illuminate\Support\Str::random(12));
            }
        });
    }

    protected $casts = [
        'start_date'        => 'date',
        'expiry_date'       => 'date',
        'paused_at'         => 'datetime',
        'frozen_at'         => 'datetime',
        'freeze_end_date'   => 'date',
        'total_paused_days' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(MembershipPlan::class, 'membership_plan_id');
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    public function freezeRequests(): HasMany
    {
        return $this->hasMany(MembershipFreezeRequest::class, 'user_membership_id');
    }

    public function upgrades(): HasMany
    {
        return $this->hasMany(MembershipUpgrade::class, 'user_membership_id');
    }
}
