@extends('layouts.user')
@section('title', 'Account Settings')
@section('page_title', 'Security Settings')

@section('content')
<div class="row g-4 justify-content-center">
    <div class="col-lg-8">
        <div class="user-card">
            <div class="user-card-header">
                <h6 class="user-card-title"><i class="fas fa-lock text-danger me-2"></i>Change Password</h6>
            </div>

            <form action="{{ route('user.settings.password') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="current_password" class="form-label text-secondary small fw-bold">Current Password</label>
                    <input type="password" name="current_password" id="current_password" class="form-control form-control-dark @error('current_password') is-invalid @enderror" required>
                    @error('current_password')
                        <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label text-secondary small fw-bold">New Password</label>
                    <input type="password" name="password" id="password" class="form-control form-control-dark @error('password') is-invalid @enderror" required>
                    @error('password')
                        <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label text-secondary small fw-bold">Confirm New Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control form-control-dark" required>
                </div>

                <button type="submit" class="btn-user-primary">
                    <i class="fas fa-key me-2"></i> Update Password Credentials
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
