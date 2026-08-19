@extends('layouts.admin')
@section('title', 'Gallery')
@section('page_title', 'Manage Gallery')
@section('content')
<div class="admin-card-header mb-3" style="background:none;border:none;padding:0;">
    <h5 style="color:#fff;font-weight:800;margin:0;">Gallery</h5>
    <a href="{{ route('admin.gallery.create') }}" class="btn-admin-primary"><i class="fas fa-plus me-1"></i>Upload Image</a>
</div>
<div class="admin-card">
    <div class="row g-3">
        @forelse($galleries as $gallery)
        <div class="col-lg-3 col-md-4 col-6">
            <div style="position:relative;border-radius:10px;overflow:hidden;background:#111;border:1px solid rgba(255,255,255,0.06);">
                <img src="{{ asset('uploads/gallery/'.$gallery->image) }}" alt="{{ $gallery->title }}" style="width:100%;height:160px;object-fit:cover;">
                <div style="padding:0.75rem;">
                    <div style="font-size:0.8rem;color:#fff;font-weight:600;">{{ $gallery->title ?? '—' }}</div>
                    @if($gallery->category)<div style="font-size:0.72rem;color:#e63946;">{{ $gallery->category }}</div>@endif
                    <span class="{{ $gallery->is_active ? 'badge-active' : 'badge-inactive' }} mt-1 d-inline-block">{{ $gallery->is_active ? 'Active' : 'Inactive' }}</span>
                </div>
                <div style="padding:0 0.75rem 0.75rem;display:flex;gap:0.4rem;">
                    <a href="{{ route('admin.gallery.edit', $gallery) }}" class="btn btn-sm btn-outline-warning btn-admin-sm flex-fill text-center"><i class="fas fa-edit"></i></a>
                    <form action="{{ route('admin.gallery.destroy', $gallery) }}" method="POST" class="flex-fill">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger btn-admin-sm w-100 btn-delete"><i class="fas fa-trash"></i></button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5" style="color:#555;">
            <i class="fas fa-images mb-3" style="font-size:3rem;"></i>
            <div>No gallery images. <a href="{{ route('admin.gallery.create') }}" style="color:#e63946;">Upload one.</a></div>
        </div>
        @endforelse
    </div>
    <div class="mt-3">{{ $galleries->links() }}</div>
</div>
@endsection
