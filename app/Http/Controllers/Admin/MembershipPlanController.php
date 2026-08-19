<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MembershipPlan;
use Illuminate\Http\Request;

class MembershipPlanController extends Controller
{
    public function index()
    {
        $plans = MembershipPlan::orderBy('sort_order')->paginate(10);
        return view('admin.membership_plans.index', compact('plans'));
    }

    public function create()
    {
        return view('admin.membership_plans.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100',
            'duration'    => 'required|string|max:50',
            'price'       => 'required|numeric|min:0',
            'features'    => 'nullable|string',
            'is_featured' => 'boolean',
            'is_active'   => 'boolean',
            'sort_order'  => 'integer',
        ]);

        $validated['is_featured'] = $request->has('is_featured') ? 1 : 0;
        $validated['is_active']   = $request->has('is_active') ? 1 : 0;

        MembershipPlan::create($validated);

        return redirect()->route('admin.membership-plans.index')->with('success', 'Membership plan added successfully!');
    }

    public function edit(MembershipPlan $membershipPlan)
    {
        return view('admin.membership_plans.edit', compact('membershipPlan'));
    }

    public function update(Request $request, MembershipPlan $membershipPlan)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100',
            'duration'    => 'required|string|max:50',
            'price'       => 'required|numeric|min:0',
            'features'    => 'nullable|string',
            'is_featured' => 'boolean',
            'is_active'   => 'boolean',
            'sort_order'  => 'integer',
        ]);

        $validated['is_featured'] = $request->has('is_featured') ? 1 : 0;
        $validated['is_active']   = $request->has('is_active') ? 1 : 0;

        $membershipPlan->update($validated);

        return redirect()->route('admin.membership-plans.index')->with('success', 'Membership plan updated successfully!');
    }

    public function destroy(MembershipPlan $membershipPlan)
    {
        $membershipPlan->delete();
        return redirect()->route('admin.membership-plans.index')->with('success', 'Membership plan deleted successfully!');
    }
}
