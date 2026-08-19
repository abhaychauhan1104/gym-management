@extends('layouts.admin')
@section('title', 'Services')
@section('page_title', 'Manage Services')
@section('content')
<div class="admin-card-header mb-3" style="background:none;border:none;padding:0;">
    <h5 style="color:#fff;font-weight:800;margin:0;">Services</h5>
    <a href="{{ route('admin.services.create') }}" class="btn-admin-primary"><i class="fas fa-plus me-1"></i>Add Service</a>
</div>
<div class="admin-card">
    <div class="table-responsive">
        <table class="admin-table">
            <thead><tr><th>#</th><th>Icon</th><th>Name</th><th>Short Description</th><th>Status</th><th>Order</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($services as $service)
                <tr>
                    <td style="color:#555;">{{ $service->id }}</td>
                    <td><i class="{{ $service->icon ?? 'fas fa-dumbbell' }} text-danger" style="font-size:1.3rem;"></i></td>
                    <td><span style="font-weight:600;color:#fff;">{{ $service->name }}</span></td>
                    <td style="color:#aaa;font-size:0.83rem;">{{ Str::limit($service->short_description, 50) }}</td>
                    <td><span class="{{ $service->is_active ? 'badge-active' : 'badge-inactive' }}">{{ $service->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td style="color:#888;">{{ $service->sort_order }}</td>
                    <td>
                        <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-sm btn-outline-warning btn-admin-sm me-1"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger btn-admin-sm btn-delete"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4" style="color:#555;">No services yet. <a href="{{ route('admin.services.create') }}" style="color:#e63946;">Add one.</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $services->links() }}</div>
</div>
@endsection
