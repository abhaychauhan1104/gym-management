@extends('layouts.admin')
@section('title', 'SaaS Memberships Management')
@section('page_title', 'All Memberships & Queues')

@section('content')
<!-- STATS CARDS -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
            <div>
                <div class="stat-num">{{ $activeCount }}</div>
                <div class="stat-lbl">Active Memberships</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon orange"><i class="fas fa-layer-group"></i></div>
            <div>
                <div class="stat-num">{{ $queuedCount }}</div>
                <div class="stat-lbl">Queued Memberships</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="fas fa-pause-circle"></i></div>
            <div>
                <div class="stat-num">{{ $pausedCount }}</div>
                <div class="stat-lbl">Paused Memberships</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon red"><i class="fas fa-snowflake"></i></div>
            <div>
                <div class="stat-num">{{ $frozenCount }}</div>
                <div class="stat-lbl">Frozen Memberships</div>
            </div>
        </div>
    </div>
</div>

<div class="card bg-dark border-secondary border-opacity-10 text-white rounded-4 shadow-sm">
    <div class="card-header border-secondary border-opacity-10 bg-transparent d-flex justify-content-between align-items-center py-3">
        <h5 class="fw-bold mb-0 text-white"><i class="fas fa-id-card text-danger me-2"></i>User Memberships Master Table</h5>
        <a href="{{ route('admin.memberships.freezes') }}" class="btn btn-sm btn-info rounded-pill px-3 text-white fw-bold">
            <i class="fas fa-snowflake me-1"></i> Freeze Requests
        </a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Member Name</th>
                        <th>Plan</th>
                        <th>Start Date</th>
                        <th>Expiry Date</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($memberships as $m)
                    <tr>
                        <td class="ps-4 font-monospace text-secondary small">#{{ $m->id }}</td>
                        <td>
                            <div class="fw-bold text-white">{{ $m->user->name ?? 'N/A' }}</div>
                            <div class="text-secondary small">{{ $m->user->email ?? '' }}</div>
                        </td>
                        <td><span class="badge bg-dark border border-secondary text-white">{{ $m->plan->name ?? 'Plan' }}</span></td>
                        <td class="small text-secondary">{{ $m->start_date ? $m->start_date->format('d M Y') : '-' }}</td>
                        <td class="small text-white fw-bold">{{ $m->expiry_date ? $m->expiry_date->format('d M Y') : '-' }}</td>
                        <td>
                            @if($m->status === 'active')
                                <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-25">Active</span>
                            @elseif($m->status === 'queued')
                                <span class="badge bg-warning bg-opacity-25 text-warning border border-warning border-opacity-25">Queued</span>
                            @elseif($m->status === 'paused')
                                <span class="badge bg-info bg-opacity-25 text-info border border-info border-opacity-25">Paused</span>
                            @elseif($m->status === 'frozen')
                                <span class="badge bg-primary bg-opacity-25 text-primary border border-primary border-opacity-25">Frozen</span>
                            @else
                                <span class="badge bg-secondary bg-opacity-25 text-secondary">{{ ucfirst($m->status) }}</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            @if(in_array($m->status, ['active', 'paused']))
                            <form action="{{ route('admin.memberships.toggle_pause', $m->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm {{ $m->status === 'active' ? 'btn-outline-warning' : 'btn-outline-success' }} rounded-pill px-3">
                                    <i class="fas {{ $m->status === 'active' ? 'fa-pause' : 'fa-play' }} me-1"></i>
                                    {{ $m->status === 'active' ? 'Pause' : 'Resume' }}
                                </button>
                            </form>
                            @else
                                <span class="text-secondary small">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No memberships found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($memberships->hasPages())
    <div class="card-footer border-secondary border-opacity-10 bg-transparent py-3">
        {{ $memberships->links() }}
    </div>
    @endif
</div>
@endsection
