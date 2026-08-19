@extends('layouts.admin')
@section('title', 'Manage Pages')
@section('page_title', 'Manage Pages - All Pages')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <h4 style="color:#fff;font-weight:800;margin:0;">All Pages</h4>
        <p class="text-muted mb-0" style="font-size:0.85rem;">Manage dynamic site pages, terms, policy, and custom content pages.</p>
    </div>
    <a href="{{ route('admin.pages.create') }}" class="btn-admin-primary">
        <i class="fas fa-plus-circle me-1"></i> Add New Page
    </a>
</div>

<div class="admin-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <form action="{{ route('admin.pages.index') }}" method="GET" class="d-flex gap-2 align-items-center" style="max-width:350px;width:100%;">
            <div class="input-group">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search pages..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-outline-secondary btn-sm"><i class="fas fa-search"></i></button>
            </div>
            @if(request('search'))
                <a href="{{ route('admin.pages.index') }}" class="btn btn-sm btn-outline-danger" title="Clear Search"><i class="fas fa-times"></i></a>
            @endif
        </form>
    </div>

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Page Title</th>
                    <th>URL Slug</th>
                    <th>Meta Title</th>
                    <th>Status</th>
                    <th>Last Updated</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pages as $page)
                <tr>
                    <td style="color:#555;">{{ $page->id }}</td>
                    <td>
                        <span style="font-weight:700;color:#fff;">{{ $page->title }}</span>
                    </td>
                    <td>
                        <code style="color:#e63946;background:rgba(230,57,70,0.1);padding:3px 8px;border-radius:4px;font-size:0.8rem;">/page/{{ $page->slug }}</code>
                    </td>
                    <td style="color:#aaa;font-size:0.83rem;">
                        {{ $page->meta_title ?: 'N/A' }}
                    </td>
                    <td>
                        <span class="{{ $page->is_active ? 'badge-active' : 'badge-inactive' }}">
                            {{ $page->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td style="color:#888;font-size:0.82rem;">
                        {{ $page->updated_at ? $page->updated_at->format('M d, Y H:i') : 'N/A' }}
                    </td>
                    <td class="text-end">
                        <a href="{{ route('page.show', $page->slug) }}" target="_blank" class="btn btn-sm btn-outline-info btn-admin-sm me-1" title="View Live Page">
                            <i class="fas fa-external-link-alt"></i>
                        </a>
                        <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-sm btn-outline-warning btn-admin-sm me-1" title="Edit Page">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.pages.destroy', $page) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this page?');">
                            @csrf 
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger btn-admin-sm btn-delete" title="Delete Page">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4" style="color:#6b7280;">
                        No pages found. <a href="{{ route('admin.pages.create') }}" style="color:#e63946;font-weight:600;">Create your first page.</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($pages->hasPages())
        <div class="mt-3">
            {{ $pages->links() }}
        </div>
    @endif
</div>
@endsection
