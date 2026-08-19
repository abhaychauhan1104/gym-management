@extends('layouts.admin')
@section('title', 'Family Member Approvals')
@section('page_title', 'Family Pass Approvals')

@section('content')
<div class="card bg-dark border-secondary border-opacity-10 text-white rounded-4 shadow-sm">
    <div class="card-header border-secondary border-opacity-10 bg-transparent d-flex justify-content-between align-items-center py-3">
        <h5 class="fw-bold mb-0 text-white"><i class="fas fa-users text-info me-2"></i>Family Pass Requests</h5>
        <span class="badge bg-warning bg-opacity-25 text-warning border border-warning border-opacity-25 px-3 py-2 rounded-pill">
            Pending: {{ $pendingCount }}
        </span>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Request ID</th>
                        <th>Primary Account</th>
                        <th>Family Member Name</th>
                        <th>Relationship</th>
                        <th>Contact</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($familyMembers as $f)
                    <tr>
                        <td class="ps-4 font-monospace text-secondary small">#FAM-{{ $f->id }}</td>
                        <td>
                            <div class="fw-bold text-white">{{ $f->primaryUser->name ?? 'N/A' }}</div>
                            <div class="text-secondary small">{{ $f->primaryUser->email ?? '' }}</div>
                        </td>
                        <td class="fw-bold text-info">{{ $f->name }}</td>
                        <td><span class="badge bg-dark border border-secondary text-white">{{ $f->relationship }}</span></td>
                        <td class="small text-secondary">{{ $f->phone ?? $f->email ?? '-' }}</td>
                        <td>
                            @if($f->status === 'approved')
                                <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-25">Approved</span>
                            @elseif($f->status === 'rejected')
                                <span class="badge bg-danger bg-opacity-25 text-danger border border-danger border-opacity-25">Rejected</span>
                            @else
                                <span class="badge bg-warning bg-opacity-25 text-warning border border-warning border-opacity-25">Pending</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            @if($f->status === 'pending')
                            <div class="d-inline-flex gap-2">
                                <form action="{{ route('admin.family.approve', $f->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success rounded-pill px-3 fw-bold" onclick="return confirm('Approve family member link?')">
                                        <i class="fas fa-check me-1"></i> Approve
                                    </button>
                                </form>
                                <form action="{{ route('admin.family.reject', $f->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Reject family request?')">
                                        <i class="fas fa-times me-1"></i> Reject
                                    </button>
                                </form>
                            </div>
                            @else
                                <span class="text-secondary small">Processed</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No family member requests submitted yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($familyMembers->hasPages())
    <div class="card-footer border-secondary border-opacity-10 bg-transparent py-3">
        {{ $familyMembers->links() }}
    </div>
    @endif
</div>
@endsection
