@extends('layouts.admin')
@section('title', 'Testimonials')
@section('page_title', 'Manage Testimonials')
@section('content')
<div class="admin-card-header mb-3" style="background:none;border:none;padding:0;">
    <h5 style="color:#fff;font-weight:800;margin:0;">Testimonials</h5>
    <a href="{{ route('admin.testimonials.create') }}" class="btn-admin-primary"><i class="fas fa-plus me-1"></i>Add Testimonial</a>
</div>
<div class="admin-card">
    <div class="table-responsive">
        <table class="admin-table">
            <thead><tr><th>#</th><th>Photo</th><th>Name</th><th>Designation</th><th>Rating</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($testimonials as $t)
                <tr>
                    <td style="color:#555;">{{ $t->id }}</td>
                    <td>@if($t->photo)<img src="{{ asset('uploads/testimonials/'.$t->photo) }}" style="width:36px;height:36px;border-radius:50%;object-fit:cover;border:2px solid #e63946;">
                        @else<div style="width:36px;height:36px;border-radius:50%;background:#2d0a0e;display:flex;align-items:center;justify-content:center;color:#e63946;font-size:0.8rem;"><i class="fas fa-user"></i></div>@endif</td>
                    <td><span style="font-weight:600;color:#fff;">{{ $t->name }}</span></td>
                    <td style="color:#aaa;font-size:0.83rem;">{{ $t->designation ?? '—' }}</td>
                    <td><span style="color:#ffd700;">{{ str_repeat('★', $t->rating) }}{{ str_repeat('☆', 5-$t->rating) }}</span></td>
                    <td><span class="{{ $t->is_active ? 'badge-active' : 'badge-inactive' }}">{{ $t->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td>
                        <a href="{{ route('admin.testimonials.edit', $t) }}" class="btn btn-sm btn-outline-warning btn-admin-sm me-1"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.testimonials.destroy', $t) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger btn-admin-sm btn-delete"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4" style="color:#555;">No testimonials yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $testimonials->links() }}</div>
</div>
@endsection
