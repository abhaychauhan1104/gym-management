<?php

namespace App\Http\Controllers;

use App\Models\UserMembership;
use Illuminate\Http\Request;

class QrVerificationController extends Controller
{
    /**
     * Display Digital Membership Card with QR Code and download options.
     */
    public function card(UserMembership $membership)
    {
        $membership->load(['user', 'plan']);

        if (empty($membership->qr_code_token)) {
            $membership->update(['qr_code_token' => 'MCRD-' . strtoupper(\Illuminate\Support\Str::random(12))]);
        }

        $verifyUrl = route('membership.qr.verify', $membership->qr_code_token);

        return view('user.membership_card', compact('membership', 'verifyUrl'));
    }

    /**
     * Public or Admin QR Verification Page.
     */
    public function verify($token)
    {
        $membership = UserMembership::where('qr_code_token', $token)->with(['user', 'plan'])->first();

        $isValid = false;
        $statusMessage = 'INVALID / UNKNOWN CARD';

        if ($membership) {
            if ($membership->status === 'active' && $membership->expiry_date->isFuture()) {
                $isValid = true;
                $statusMessage = 'VERIFIED ACTIVE MEMBER';
            } elseif ($membership->status === 'paused') {
                $statusMessage = 'MEMBERSHIP PAUSED';
            } elseif ($membership->status === 'frozen') {
                $statusMessage = 'MEMBERSHIP FROZEN';
            } else {
                $statusMessage = 'MEMBERSHIP EXPIRED';
            }
        }

        return view('frontend.qr_verify', compact('membership', 'isValid', 'statusMessage', 'token'));
    }
}
