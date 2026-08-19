@extends('layouts.app')
@section('title', $page->meta_title ?: $page->title)
@section('content')

{{-- Hero Banner --}}
<div class="page-hero" style="background: linear-gradient(rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.95)), url('https://images.unsplash.com/photo-1517838277536-f5f99be501cd?q=80&w=1200&auto=format&fit=crop') no-repeat center center/cover; padding: 90px 0;">
    <div class="container text-center position-relative" style="z-index:2;">
        <h1 class="page-hero-title text-uppercase">{{ $page->title }}</h1>
        <nav aria-label="breadcrumb" class="mt-2">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active text-danger">{{ $page->title }}</li>
            </ol>
        </nav>
    </div>
</div>

{{-- Page Body Content --}}
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="p-4 p-md-5 rounded-4" style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.06); box-shadow: 0 10px 30px rgba(0,0,0,0.5);">
                    <div class="page-content text-light" style="line-height: 1.8; font-size: 1.05rem;">
                        {!! $page->content !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
