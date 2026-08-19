@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
<div class="mb-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
    <div>
        <h4 style="color:#fff;font-weight:800;margin:0;">Welcome back, <span class="text-danger">Admin</span> 👋</h4>
        <p style="color:var(--text-secondary);font-size:0.88rem;margin:4px 0 0 0;">Here's what's happening at FitZone today.</p>
    </div>
    <div class="text-secondary small bg-dark-2 border border-secondary border-opacity-10 px-3 py-2 rounded-3">
        <i class="fas fa-clock text-danger me-2"></i>System Status: <span class="text-success fw-bold">Active</span>
    </div>
</div>

<!-- STAT CARDS -->
<div class="row g-3 mb-4">
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon red"><i class="fas fa-user-tie"></i></div>
            <div>
                <div class="stat-num">{{ $stats['trainers'] }}</div>
                <div class="stat-lbl">Trainers</div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="fas fa-cogs"></i></div>
            <div>
                <div class="stat-num">{{ $stats['services'] }}</div>
                <div class="stat-lbl">Services</div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon green"><i class="fas fa-id-card"></i></div>
            <div>
                <div class="stat-num">{{ $stats['plans'] }}</div>
                <div class="stat-lbl">Plans</div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon orange"><i class="fas fa-envelope"></i></div>
            <div>
                <div class="stat-num">{{ $stats['messages'] }}</div>
                <div class="stat-lbl">Messages</div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon purple"><i class="fas fa-images"></i></div>
            <div>
                <div class="stat-num">{{ $stats['galleries'] }}</div>
                <div class="stat-lbl">Gallery</div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="fas fa-quote-left"></i></div>
            <div>
                <div class="stat-num">{{ $stats['testimonials'] }}</div>
                <div class="stat-lbl">Reviews</div>
            </div>
        </div>
    </div>
</div>

<!-- ANALYTICS CHARTS -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="admin-card-header">
                <h6 class="admin-card-title"><i class="fas fa-chart-line text-danger me-2"></i>Inquiries & Message Trends</h6>
                <span class="badge badge-active">Live Metrics</span>
            </div>
            <div style="height: 300px; position: relative;">
                <canvas id="trendsChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="admin-card">
            <div class="admin-card-header">
                <h6 class="admin-card-title"><i class="fas fa-chart-pie text-danger me-2"></i>Content Distribution</h6>
            </div>
            <div style="height: 300px; position: relative;">
                <canvas id="distributionChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- QUICK ACTIONS & RECENT MESSAGES -->
<div class="row g-4">
    <div class="col-lg-4">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <h6 class="admin-card-title"><i class="fas fa-bolt text-danger me-2"></i>Quick Actions</h6>
            </div>
            <div class="d-grid gap-3">
                <a href="{{ route('admin.trainers.create') }}" class="btn-admin-primary justify-content-start gap-3 py-3">
                    <i class="fas fa-plus-circle fs-5"></i>Add New Trainer
                </a>
                <a href="{{ route('admin.services.create') }}" class="btn-admin-primary justify-content-start gap-3 py-3" style="background: linear-gradient(135deg, #1e3a8a, #3b82f6);">
                    <i class="fas fa-plus-circle fs-5"></i>Add New Service
                </a>
                <a href="{{ route('admin.membership-plans.create') }}" class="btn-admin-primary justify-content-start gap-3 py-3" style="background: linear-gradient(135deg, #065f46, #10b981);">
                    <i class="fas fa-plus-circle fs-5"></i>Add Membership Plan
                </a>
                <a href="{{ route('admin.gallery.create') }}" class="btn-admin-primary justify-content-start gap-3 py-3" style="background: linear-gradient(135deg, #581c87, #a855f7);">
                    <i class="fas fa-plus-circle fs-5"></i>Upload Gallery Image
                </a>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <h6 class="admin-card-title"><i class="fas fa-envelope-open-text text-danger me-2"></i>Recent Messages</h6>
                <a href="{{ route('admin.contact-messages.index') }}" class="btn-admin-outline btn-admin-sm">View All Messages</a>
            </div>
            @if($recentMessages->count())
            <div class="table-responsive admin-table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Sender Info</th>
                            <th>Subject</th>
                            <th>Received At</th>
                            <th class="text-end">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentMessages as $msg)
                        <tr>
                            <td>
                                <a href="{{ route('admin.contact-messages.show', $msg) }}" class="text-white fw-bold d-block mb-1">{{ $msg->name }}</a>
                                <span class="text-secondary small">{{ $msg->email }}</span>
                            </td>
                            <td class="text-secondary">{{ Str::limit($msg->subject ?? 'No Subject', 35) }}</td>
                            <td class="text-muted small">{{ $msg->created_at->diffForHumans() }}</td>
                            <td class="text-end">
                                <span class="{{ $msg->is_read ? 'badge-active' : 'badge-unread' }}">
                                    {{ $msg->is_read ? 'Read' : 'New Message' }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-5 text-muted">
                <i class="fas fa-inbox mb-3 fs-1 opacity-25 text-danger"></i>
                <div class="fw-bold">All caught up!</div>
                <div class="small">No unread contact inquiries.</div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Trends Line Chart
    const trendsCtx = document.getElementById('trendsChart').getContext('2d');
    
    // Generate gradient for the line chart fill
    const redGradient = trendsCtx.createLinearGradient(0, 0, 0, 300);
    redGradient.addColorStop(0, 'rgba(230, 57, 70, 0.4)');
    redGradient.addColorStop(1, 'rgba(230, 57, 70, 0.0)');

    new Chart(trendsCtx, {
        type: 'line',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            datasets: [{
                label: 'Inquiries',
                data: [3, 7, 5, 12, 8, 15, {{ $stats['messages'] }}],
                borderColor: '#e63946',
                borderWidth: 3,
                backgroundColor: redGradient,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#e63946',
                pointBorderColor: '#fff',
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    grid: { color: 'rgba(255, 255, 255, 0.05)' },
                    ticks: { color: '#9ca3af' }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#9ca3af' }
                }
            }
        }
    });

    // 2. Distribution Doughnut Chart
    const distCtx = document.getElementById('distributionChart').getContext('2d');
    new Chart(distCtx, {
        type: 'doughnut',
        data: {
            labels: ['Trainers', 'Services', 'Plans', 'Reviews', 'Gallery'],
            datasets: [{
                data: [
                    {{ $stats['trainers'] }},
                    {{ $stats['services'] }},
                    {{ $stats['plans'] }},
                    {{ $stats['testimonials'] }},
                    {{ $stats['galleries'] }}
                ],
                backgroundColor: [
                    '#e63946', // Trainers
                    '#3b82f6', // Services
                    '#10b981', // Plans
                    '#f59e0b', // Reviews
                    '#8b5cf6'  // Gallery
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { color: '#9ca3af', padding: 15 }
                }
            },
            cutout: '70%'
        }
    });
});
</script>
@endpush
