@extends('layouts.admin')
@section('title', 'Membership Freeze Requests')
@section('page_title', 'Freeze Requests Management')

@section('content')
<div class="card bg-dark border-secondary border-opacity-10 text-white rounded-4 shadow-sm">
    <div class="card-header border-secondary border-opacity-10 bg-transparent d-flex justify-content-between align-items-center py-3">
        <h5 class="fw-bold mb-0 text-white"><i class="fas fa-snowflake text-info me-2"></i>Membership Freeze Requests</h5>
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
                        <th>Member Name</th>
                        <th>Plan Name</th>
                        <th>Freeze Range</th>
                        <th>Duration</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($freezes as $f)
                    <tr>
                        <td class="ps-4 font-monospace text-secondary small">#FRZ-{{ $f->id }}</td>
                        <td>
                            <div class="fw-bold text-white">{{ $f->user->name ?? 'N/A' }}</div>
                            <div class="text-secondary small">{{ $f->user->email ?? '' }}</div>
                        </td>
                        <td><span class="badge bg-dark border border-secondary text-white">{{ $f->membership->plan->name ?? 'Plan' }}</span></td>
                        <td class="small text-secondary">
                            {{ $f->start_date->format('d M Y') }} — <strong class="text-white">{{ $f->end_date->format('d M Y') }}</strong>
                        </td>
                        <td><span class="badge bg-info bg-opacity-25 text-info px-2 py-1">{{ $f->freeze_days }} Days</span></td>
                        <td class="small text-secondary" style="max-width:200px;">{{ $f->reason ?? 'No reason specified' }}</td>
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
                                <form action="{{ route('admin.memberships.freezes.approve', $f->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success rounded-pill px-3 fw-bold" onclick="return confirm('Approve this freeze request and extend membership by {{ $f->freeze_days }} days?')">
                                        <i class="fas fa-check me-1"></i> Approve
                                    </button>
                                </form>
                                <form action="{{ route('admin.memberships.freezes.reject', $f->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Reject this freeze request?')">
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
                        <td colspan="8" class="text-center text-muted py-4">No freeze requests submitted yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($freezes->hasPages())
    <div class="card-footer border-secondary border-opacity-10 bg-transparent py-3">
        {{ $freezes->links() }}
    </div>
    @endif
</div>
@endsection
