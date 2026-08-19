@extends('layouts.admin')
@section('title', 'Trainers')
@section('page_title', 'Manage Trainers')

@section('content')
<div class="admin-card-header mb-3" style="background:none;border:none;padding:0;">
    <h5 style="color:#fff;font-weight:800;margin:0;">Trainers</h5>
    <a href="{{ route('admin.trainers.create') }}" class="btn-admin-primary"><i class="fas fa-plus me-1"></i>Add Trainer</a>
</div>

<div class="admin-card">
    <div class="table-responsive">
        <table class="admin-table">
            <thead><tr><th>#</th><th>Photo</th><th>Name</th><th>Designation</th><th>Experience</th><th>Status</th><th>Order</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($trainers as $trainer)
                <tr>
                    <td style="color:#555;">{{ $trainer->id }}</td>
                    <td>
                        @if($trainer->photo)
                        <img src="{{ asset('uploads/trainers/'.$trainer->photo) }}" style="width:40px;height:40px;border-radius:50%;object-fit:cover;border:2px solid #e63946;">
                        @else
                        <div style="width:40px;height:40px;border-radius:50%;background:#2d0a0e;display:flex;align-items:center;justify-content:center;color:#e63946;"><i class="fas fa-user"></i></div>
                        @endif
                    </td>
                    <td><span style="font-weight:600;color:#fff;">{{ $trainer->name }}</span></td>
                    <td style="color:#aaa;font-size:0.85rem;">{{ $trainer->designation }}</td>
                    <td style="color:#888;font-size:0.83rem;">{{ $trainer->experience ?? '—' }}</td>
                    <td><span class="{{ $trainer->is_active ? 'badge-active' : 'badge-inactive' }}">{{ $trainer->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td style="color:#888;">{{ $trainer->sort_order }}</td>
                    <td>
                        <a href="{{ route('admin.trainers.edit', $trainer) }}" class="btn btn-sm btn-outline-warning btn-admin-sm me-1"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.trainers.destroy', $trainer) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger btn-admin-sm btn-delete"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center py-4" style="color:#555;">No trainers found. <a href="{{ route('admin.trainers.create') }}" style="color:#e63946;">Add one now.</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $trainers->links() }}</div>
</div>
@endsection
