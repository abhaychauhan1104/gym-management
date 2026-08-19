<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Trainer;
use App\Models\MembershipPlan;
use App\Models\Gallery;
use App\Models\Testimonial;
use App\Models\ContactMessage;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'trainers'    => Trainer::count(),
            'services'    => Service::count(),
            'plans'       => MembershipPlan::count(),
            'galleries'   => Gallery::count(),
            'testimonials'=> Testimonial::count(),
            'messages'    => ContactMessage::count(),
            'unread'      => ContactMessage::where('is_read', false)->count(),
        ];

        $recentMessages = ContactMessage::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentMessages'));
    }
}
