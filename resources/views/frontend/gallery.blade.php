@extends('layout.frontend')

@section('title', 'Chandan Business Management - Gallery')

@section('content')
<section class="pt-5 pb-5">
    <div class="container">
        <!-- Page Header -->
        <div class="row mb-5">
            <div class="col-lg-8 col-xl-6 text-center mx-auto">
                <h1 class="text-primary mb-2">Our Gallery</h1>
                <p class="lead mb-0">Explore our collection of inspiring moments from classes, events, and achievements</p>
            </div>
        </div>

        <!-- Gallery Grid -->
        <div class="row g-4">
            @forelse($galleries as $gallery)
            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="gallery-item">
                    <div class="image-box">
                        <img src="{{ $gallery->image_url }}" 
                             alt="{{ $gallery->title }}">
                        <div class="zoom-icon">
                            <i class="fas fa-search-plus"></i>
                        </div>
                    </div>
                    <div class="image-info">
                        <h6>{{ Str::limit($gallery->title, 30) }}</h6>
                        <small>
                            <i class="far fa-calendar me-1"></i>
                            {{ $gallery->created_at->format('M d, Y') }}
                        </small>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-images fa-4x text-primary opacity-50 mb-3"></i>
                    <h4>No Gallery Images Yet</h4>
                    <p class="text-muted">We're preparing amazing content for you!</p>
                </div>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($galleries->hasPages())
        <div class="row mt-5">
            <div class="col-12">
                <div class="d-flex justify-content-center">
                    {{ $galleries->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
        @endif
    </div>
</section>

<style>
/* Simple Gallery Styles - Guaranteed to Work */
.gallery-item {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    height: 100%;
}

.gallery-item:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(13, 110, 253, 0.15);
}

.image-box {
    position: relative;
    height: 220px;
    overflow: hidden;
    margin: 15px 15px 0 15px;
    border-radius: 12px;
}

.image-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
    display: block;
}

/* HOVER ZOOM EFFECT - 1.5x */
.image-box:hover img {
    transform: scale(1.5);
}

.zoom-icon {
    position: absolute;
    top: 15px;
    right: 15px;
    width: 40px;
    height: 40px;
    background: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #0d6efd;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.image-box:hover .zoom-icon {
    opacity: 1;
    animation: pulse 1.5s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(13,110,253,0.7); }
    70% { transform: scale(1.1); box-shadow: 0 0 0 10px rgba(13,110,253,0); }
    100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(13,110,253,0); }
}

.image-info {
    padding: 20px 15px;
    text-align: center;
}

.image-info h6 {
    margin-bottom: 8px;
    color: #2c3e50;
    font-weight: 600;
}

.image-info small {
    color: #6c757d;
}

/* Responsive */
@media (max-width: 768px) {
    .image-box {
        height: 180px;
    }
    .image-box:hover img {
        transform: scale(1.3);
    }
}

@media (max-width: 576px) {
    .image-box {
        height: 160px;
    }
    .image-box:hover img {
        transform: scale(1.2);
    }
}

/* Pagination Styles */
.pagination {
    gap: 5px;
}

.pagination .page-link {
    border-radius: 8px;
    border: 1px solid #dee2e6;
    color: #495057;
    padding: 8px 16px;
    transition: all 0.3s ease;
}

.pagination .page-link:hover {
    background-color: #0d6efd;
    color: white;
    border-color: #0d6efd;
    transform: translateY(-2px);
}

.pagination .page-item.active .page-link {
    background-color: #0d6efd;
    border-color: #0d6efd;
    color: white;
}
</style>
@endsection