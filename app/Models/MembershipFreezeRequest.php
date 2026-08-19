<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MembershipFreezeRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'user_membership_id',
        'start_date',
        'end_date',
        'freeze_days',
        'reason',
        'status',
        'admin_notes',
    ];

    protected $casts = [
        'start_date'  => 'date',
        'end_date'    => 'date',
        'freeze_days' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function membership(): BelongsTo
    {
        return $this->belongsTo(UserMembership::class, 'user_membership_id');
    }
}
