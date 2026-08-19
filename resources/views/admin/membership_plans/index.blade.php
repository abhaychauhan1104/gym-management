@extends('layouts.admin')
@section('title', 'Membership Plans')
@section('page_title', 'Manage Membership Plans')
@section('content')
<div class="admin-card-header mb-3" style="background:none;border:none;padding:0;">
    <h5 style="color:#fff;font-weight:800;margin:0;">Membership Plans</h5>
    <a href="{{ route('admin.membership-plans.create') }}" class="btn-admin-primary"><i class="fas fa-plus me-1"></i>Add Plan</a>
</div>
<div class="admin-card">
    <div class="table-responsive">
        <table class="admin-table">
            <thead><tr><th>#</th><th>Name</th><th>Duration</th><th>Price</th><th>Featured</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($plans as $plan)
                <tr>
                    <td style="color:#555;">{{ $plan->id }}</td>
                    <td><span style="font-weight:600;color:#fff;">{{ $plan->name }}</span></td>
                    <td style="color:#aaa;">{{ $plan->duration }}</td>
                    <td style="color:#e63946;font-weight:700;">${{ number_format($plan->price, 2) }}</td>
                    <td>@if($plan->is_featured)<span class="badge-active">Featured</span>@else<span class="badge-inactive">No</span>@endif</td>
                    <td><span class="{{ $plan->is_active ? 'badge-active' : 'badge-inactive' }}">{{ $plan->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td>
                        <a href="{{ route('admin.membership-plans.edit', $plan) }}" class="btn btn-sm btn-outline-warning btn-admin-sm me-1"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.membership-plans.destroy', $plan) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger btn-admin-sm btn-delete"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4" style="color:#555;">No plans yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $plans->links() }}</div>
</div>
@endsection
