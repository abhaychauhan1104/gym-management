@extends('layouts.app')
@section('title', 'Gallery')
@section('content')

{{-- Hero Banner --}}
<div class="page-hero" style="background: linear-gradient(rgba(0, 0, 0, 0.75), rgba(0, 0, 0, 0.9)), url('https://images.unsplash.com/photo-1540575467063-178a50c2df87?q=80&w=1200&auto=format&fit=crop') no-repeat center center/cover; padding: 100px 0;">
    <div class="container text-center position-relative" style="z-index:2;">
        <h1 class="page-hero-title">OUR <span class="text-danger">GALLERY</span></h1>
        <nav aria-label="breadcrumb" class="mt-2">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active text-danger">Gallery</li>
            </ol>
        </nav>
    </div>
</div>

{{-- Gallery Grid Section --}}
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <p class="section-subtitle">Visual Journey</p>
            <h2 class="section-title">INSIDE <span class="text-danger">FITZONE</span></h2>
            <div class="section-divider center"></div>
            <p class="text-secondary max-w-600 mx-auto">Take a virtual tour of our premium gym flooring, advanced workout spaces, and dynamic class environments.</p>
        </div>

        {{-- Filter Buttons --}}
        @if(isset($categories) && count($categories) > 0)
        <div class="d-flex flex-wrap justify-content-center gap-2 mb-5 filter-btn-group">
            <button class="btn btn-sm btn-danger px-4 rounded-pill active-filter" data-gallery-filter="all">All</button>
            @foreach($categories as $cat)
            <button class="btn btn-sm btn-outline-danger px-4 rounded-pill" data-gallery-filter="{{ $cat }}">{{ ucfirst($cat) }}</button>
            @endforeach
        </div>
        @else
        <div class="d-flex flex-wrap justify-content-center gap-2 mb-5 filter-btn-group">
            <button class="btn btn-sm btn-danger px-4 rounded-pill active-filter" data-gallery-filter="all">All</button>
            <button class="btn btn-sm btn-outline-danger px-4 rounded-pill" data-gallery-filter="facilities">Facilities</button>
            <button class="btn btn-sm btn-outline-danger px-4 rounded-pill" data-gallery-filter="strength">Strength</button>
            <button class="btn btn-sm btn-outline-danger px-4 rounded-pill" data-gallery-filter="cardio">Cardio</button>
            <button class="btn btn-sm btn-outline-danger px-4 rounded-pill" data-gallery-filter="classes">Classes</button>
        </div>
        @endif

        {{-- Grid --}}
        <div class="row g-4 gallery-grid">
            @forelse($galleries as $gallery)
            <div class="col-lg-3 col-md-4 col-sm-6 gallery-card" data-category="{{ $gallery->category }}">
                <div class="gallery-item-wrap position-relative overflow-hidden rounded-4 cursor-pointer" onclick="openLightbox('{{ $gallery->image_url }}', '{{ $gallery->title }}')">
                    <img src="{{ $gallery->image_url }}" alt="{{ $gallery->title ?? 'Gallery Image' }}" class="w-100 object-fit-cover gallery-img transition-all" style="height: 260px;">
                    <div class="gallery-hover-overlay position-absolute top-0 start-0 w-100 h-100 d-flex flex-column align-items-center justify-content-center opacity-0 transition-all" style="background: rgba(0,0,0,0.75);">
                        <i class="fas fa-search-plus text-danger fs-3 mb-2"></i>
                        <span class="text-white fw-bold">{{ $gallery->title ?? 'Zoom Image' }}</span>
                        <span class="text-secondary small mt-1" style="text-transform: uppercase; letter-spacing: 1px;">{{ $gallery->category }}</span>
                    </div>
                </div>
            </div>
            @empty
            @foreach([
                ['Modern Gym Floor', 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?q=80&w=800', 'facilities'],
                ['Premium Dumbbell Rack', 'https://images.unsplash.com/photo-1517838277536-f5f99be501cd?q=80&w=800', 'strength'],
                ['Endurance Cardio Row', 'https://images.unsplash.com/photo-1518611012118-696072aa579a?q=80&w=800', 'cardio'],
                ['Group Yoga Session', 'https://images.unsplash.com/photo-1518310383802-640c2de311b2?q=80&w=800', 'classes'],
                ['State of the Art Cardio Area', 'https://images.unsplash.com/photo-1571902943202-507ec2618e8f?q=80&w=800', 'facilities'],
                ['Heavy Deadlift Platform', 'https://images.unsplash.com/photo-1581009146145-b5ef050c2e1e?q=80&w=800', 'strength'],
                ['Custom Fit Exercise Cycle', 'https://images.unsplash.com/photo-1574680096145-d05b474e2155?q=80&w=800', 'cardio'],
                ['HIIT Group Conditioning', 'https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?q=80&w=800', 'classes']
            ] as $g)
            <div class="col-lg-3 col-md-4 col-sm-6 gallery-card" data-category="{{ $g[2] }}">
                <div class="gallery-item-wrap position-relative overflow-hidden rounded-4 cursor-pointer" onclick="openLightbox('{{ $g[1] }}', '{{ $g[0] }}')">
                    <img src="{{ $g[1] }}" alt="{{ $g[0] }}" class="w-100 object-fit-cover gallery-img transition-all" style="height: 260px;">
                    <div class="gallery-hover-overlay position-absolute top-0 start-0 w-100 h-100 d-flex flex-column align-items-center justify-content-center opacity-0 transition-all" style="background: rgba(0,0,0,0.75);">
                        <i class="fas fa-search-plus text-danger fs-3 mb-2"></i>
                        <span class="text-white fw-bold">{{ $g[0] }}</span>
                        <span class="text-secondary small mt-1" style="text-transform: uppercase; letter-spacing: 1px;">{{ $g[2] }}</span>
                    </div>
                </div>
            </div>
            @endforeach
            @endforelse
        </div>
    </div>
</section>

{{-- Lightbox Modal --}}
<div class="modal fade" id="lightboxModal" tabindex="-1" aria-hidden="true" style="background: rgba(0,0,0,0.9);">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-transparent border-0 text-center">
            <div class="modal-header border-0 p-0 justify-content-end">
                <button type="button" class="btn text-white fs-3" data-bs-dismiss="modal" aria-label="Close" style="opacity: 0.8; outline: none; box-shadow: none;">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body p-0">
                <img id="lightboxImage" src="" class="img-fluid rounded-3 shadow-lg" style="max-height: 80vh; object-fit: contain;">
                <h5 id="lightboxTitle" class="text-white mt-3 fw-bold"></h5>
            </div>
        </div>
    </div>
</div>

{{-- Custom Style for Gallery --}}
<style>
.cursor-pointer {
    cursor: pointer;
}
.gallery-item-wrap {
    border: 1px solid rgba(255, 255, 255, 0.05);
    box-shadow: 0 4px 10px rgba(0,0,0,0.3);
}
.gallery-img {
    transition: transform 0.5s ease;
}
.gallery-item-wrap:hover .gallery-img {
    transform: scale(1.1);
}
.gallery-hover-overlay {
    transition: all 0.3s ease;
}
.gallery-item-wrap:hover .gallery-hover-overlay {
    opacity: 1 !important;
}
.filter-btn-group button {
    transition: all 0.3s ease;
}
.filter-btn-group .active-filter {
    background-color: #e63946 !important;
    border-color: #e63946 !important;
    color: #fff !important;
}
</style>

{{-- Filtering Javascript --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('.filter-btn-group button');
    const galleryCards = document.querySelectorAll('.gallery-card');

    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove active classes
            filterButtons.forEach(btn => {
                btn.classList.remove('active-filter');
                btn.classList.remove('btn-danger');
                btn.classList.add('btn-outline-danger');
            });

            // Set active class
            this.classList.add('active-filter');
            this.classList.remove('btn-outline-danger');
            this.classList.add('btn-danger');

            const filterValue = this.getAttribute('data-gallery-filter');

            galleryCards.forEach(card => {
                const category = card.getAttribute('data-category');
                if (filterValue === 'all' || category === filterValue) {
                    card.style.display = 'block';
                    card.classList.add('visible'); // Force visible class so it isn't hidden by .animated class opacity
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
});

function openLightbox(url, title) {
    document.getElementById('lightboxImage').src = url;
    document.getElementById('lightboxTitle').textContent = title || '';
    const lightboxModal = new bootstrap.Modal(document.getElementById('lightboxModal'));
    lightboxModal.show();
}
</script>

@endsection
