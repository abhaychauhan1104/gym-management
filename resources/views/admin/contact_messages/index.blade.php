@extends('layouts.admin')
@section('title', 'Contact Messages')
@section('page_title', 'Contact Messages')
@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h6 class="admin-card-title">All Messages</h6>
    </div>
    <div class="table-responsive">
        <table class="admin-table">
            <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Subject</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($messages as $msg)
                <tr style="{{ !$msg->is_read ? 'background:rgba(230,57,70,0.03);' : '' }}">
                    <td style="color:#555;">{{ $msg->id }}</td>
                    <td><span style="font-weight:{{ !$msg->is_read ? '700' : '400' }};color:#fff;">{{ $msg->name }}</span></td>
                    <td style="color:#aaa;font-size:0.83rem;">{{ $msg->email }}</td>
                    <td style="color:#aaa;font-size:0.83rem;">{{ Str::limit($msg->subject ?? 'No Subject', 35) }}</td>
                    <td style="color:#666;font-size:0.8rem;">{{ $msg->created_at->format('M d, Y') }}</td>
                    <td><span class="{{ $msg->is_read ? 'badge-active' : 'badge-unread' }}">{{ $msg->is_read ? 'Read' : 'Unread' }}</span></td>
                    <td>
                        <a href="{{ route('admin.contact-messages.show', $msg) }}" class="btn btn-sm btn-outline-info btn-admin-sm me-1"><i class="fas fa-eye"></i></a>
                        <form action="{{ route('admin.contact-messages.destroy', $msg) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger btn-admin-sm btn-delete"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4" style="color:#555;"><i class="fas fa-inbox me-2"></i>No messages yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $messages->links() }}</div>
</div>
@endsection
