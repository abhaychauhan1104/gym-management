@extends('layouts.admin')
@section('title', 'Message Detail')
@section('page_title', 'View Message')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 style="color:#fff;font-weight:800;margin:0;">Message from {{ $contactMessage->name }}</h5>
    <a href="{{ route('admin.contact-messages.index') }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i>Back</a>
</div>
<div class="row g-3">
    <div class="col-lg-4">
        <div class="admin-card">
            <h6 class="admin-card-title mb-3">Sender Info</h6>
            <div class="mb-3">
                <div style="font-size:0.75rem;color:#888;text-transform:uppercase;letter-spacing:1px;">Name</div>
                <div style="color:#fff;font-weight:600;margin-top:3px;">{{ $contactMessage->name }}</div>
            </div>
            <div class="mb-3">
                <div style="font-size:0.75rem;color:#888;text-transform:uppercase;letter-spacing:1px;">Email</div>
                <div style="margin-top:3px;"><a href="mailto:{{ $contactMessage->email }}" style="color:#e63946;">{{ $contactMessage->email }}</a></div>
            </div>
            @if($contactMessage->phone)
            <div class="mb-3">
                <div style="font-size:0.75rem;color:#888;text-transform:uppercase;letter-spacing:1px;">Phone</div>
                <div style="color:#aaa;margin-top:3px;">{{ $contactMessage->phone }}</div>
            </div>
            @endif
            <div class="mb-3">
                <div style="font-size:0.75rem;color:#888;text-transform:uppercase;letter-spacing:1px;">Received</div>
                <div style="color:#aaa;margin-top:3px;">{{ $contactMessage->created_at->format('M d, Y H:i') }}</div>
            </div>
            <div class="mt-3 pt-3" style="border-top:1px solid rgba(255,255,255,0.06);">
                <form action="{{ route('admin.contact-messages.destroy', $contactMessage) }}" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger w-100 btn-delete"><i class="fas fa-trash me-1"></i>Delete Message</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="admin-card">
            @if($contactMessage->subject)
            <div style="font-size:0.75rem;color:#888;text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">Subject</div>
            <h6 style="color:#fff;font-weight:700;margin-bottom:1.5rem;">{{ $contactMessage->subject }}</h6>
            @endif
            <div style="font-size:0.75rem;color:#888;text-transform:uppercase;letter-spacing:1px;margin-bottom:8px;">Message</div>
            <div style="color:#ccc;line-height:1.9;background:#111;padding:1.5rem;border-radius:10px;border:1px solid rgba(255,255,255,0.05);white-space:pre-wrap;">{{ $contactMessage->message }}</div>
            <div class="mt-4">
                <a href="mailto:{{ $contactMessage->email }}?subject=Re: {{ $contactMessage->subject }}" class="btn-admin-primary"><i class="fas fa-reply me-2"></i>Reply via Email</a>
            </div>
        </div>
    </div>
</div>
@endsection
