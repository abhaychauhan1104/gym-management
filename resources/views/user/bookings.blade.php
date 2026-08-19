@extends('layouts.user')
@section('title', 'Weekly Workout Schedule')
@section('page_title', '1-Month Pass Workout Routine')

@section('content')
<div class="row g-4 justify-content-center">
    <div class="col-lg-12">
        <!-- PASS STATUS HEADER CARD -->
        <div class="user-card mb-4">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="p-3 rounded-circle bg-danger bg-opacity-10 text-danger fs-3">
                        <i class="fas fa-id-card-alt"></i>
                    </div>
                    <div>
                        <h5 class="text-white fw-bold mb-1">Fixed Weekly Workout Routine</h5>
                        <p class="text-secondary small mb-0">Your 1-Month Gym Pass includes full access to all pre-scheduled daily workouts & trainer slots.</p>
                    </div>
                </div>
                <div>
                    @if($hasActivePass)
                        <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-25 px-3 py-2 rounded-pill fs-6">
                            <i class="fas fa-check-circle me-1"></i> 1-Month Pass: Active (Valid till {{ $expiryDate }})
                        </span>
                    @else
                        <div class="text-end">
                            <span class="badge bg-danger bg-opacity-25 text-danger border border-danger border-opacity-25 px-3 py-2 rounded-pill fs-6 mb-2 d-inline-block">
                                <i class="fas fa-exclamation-circle me-1"></i> No Active Pass
                            </span>
                            <div>
                                <a href="{{ route('membership') }}" class="btn btn-sm btn-danger px-3 rounded-pill fw-bold">
                                    <i class="fas fa-fire me-1"></i> Get 1-Month Pass
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- WEEKLY SCHEDULE GRID -->
        <div class="user-card">
            <div class="user-card-header d-flex justify-content-between align-items-center">
                <h6 class="user-card-title"><i class="fas fa-calendar-alt text-danger me-2"></i>Official 7-Day Gym Schedule</h6>
                <span class="text-secondary small"><i class="fas fa-clock me-1 text-danger"></i>No manual booking required • Included in All Memberships</span>
            </div>

            <div class="table-responsive user-table-responsive">
                <table class="user-table align-middle">
                    <thead>
                        <tr>
                            <th style="width: 140px;">Day</th>
                            <th>Workout Focus</th>
                            <th>Schedule & Duration</th>
                            <th>Head Trainer</th>
                            <th>Included Exercises / Details</th>
                            <th class="text-end">Pass Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($schedules as $s)
                        @php $isToday = (strtolower($s->day_of_week) === strtolower($todayDay)); @endphp
                        <tr class="{{ $isToday ? 'bg-danger bg-opacity-10 border-start border-3 border-danger' : '' }}">
                            <td>
                                <div class="fw-bold text-white fs-6 mb-1">
                                    {{ $s->day_of_week }}
                                </div>
                                @if($isToday)
                                    <span class="badge bg-danger text-white px-2 py-1 rounded-pill" style="font-size:0.68rem;">
                                        <i class="fas fa-fire me-1"></i> TODAY
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="text-white fw-bold fs-6">{{ $s->workout_name }}</div>
                            </td>
                            <td>
                                <div class="text-white small mb-1"><i class="far fa-clock text-danger me-1"></i> {{ $s->time_slot }}</div>
                                <span class="badge bg-dark text-secondary border border-secondary border-opacity-25 px-2 py-1" style="font-size:0.75rem;">
                                    <i class="fas fa-stopwatch me-1 text-warning"></i>{{ $s->duration }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-dark text-white border border-secondary border-opacity-25 py-2 px-3 rounded-pill">
                                    <i class="fas fa-user-tie text-danger me-1"></i> {{ $s->trainer_name }}
                                </span>
                            </td>
                            <td>
                                <div class="text-secondary small" style="max-width: 320px; line-height: 1.4;">
                                    {{ $s->workout_description }}
                                </div>
                            </td>
                            <td class="text-end">
                                @if($hasActivePass)
                                    <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-25 px-3 py-1 rounded-pill fw-semibold">
                                        <i class="fas fa-lock-open me-1"></i> Access Unlocked
                                    </span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-25 text-secondary border border-secondary border-opacity-25 px-3 py-1 rounded-pill">
                                        <i class="fas fa-lock me-1"></i> Pass Required
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">No workout schedules configured yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4 text-secondary small border-top border-secondary border-opacity-10 pt-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div>
                    <i class="fas fa-info-circle text-info me-1"></i>
                    <span>All members with an active 1-Month Pass have open access to all daily workout sessions. No individual reservation needed.</span>
                </div>
                <a href="{{ route('membership') }}" class="text-danger fw-bold text-decoration-none small">
                    View Pass Plans <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
