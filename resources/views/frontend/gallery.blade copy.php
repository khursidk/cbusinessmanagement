@extends('layout.frontend')

@section('title', 'Chandan Business Management - Gallery')

@section('content')
<section class="pt-5 pb-5" style="background-image:url(assets/images/element/map.svg); background-position: center left; background-size: cover;">
    <div class="container">
        <!-- Page Header -->
        <div class="row mb-5">
            <div class="col-lg-8 col-xl-6 text-center mx-auto">
                <h6 class="text-primary mb-2">Our Gallery</h6>
                <h1 class="mb-3">Captured Moments</h1>
                <p class="lead mb-0">Explore our collection of inspiring moments from classes, events, and achievements</p>
            </div>
        </div>

        <!-- Gallery Grid -->
        <div class="row g-4" id="gallery-grid">
            @forelse($galleries as $gallery)
            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="card gallery-card border-0 shadow-sm h-100 overflow-hidden">
                    <!-- Image Container -->
                    <div class="position-relative overflow-hidden" style="height: 250px;">
                        <img src="{{ $gallery->image_url }}" 
                             class="img-fluid w-100 h-100" 
                             alt="{{ $gallery->title }}"
                             style="object-fit: cover; transition: transform 0.5s ease;">
                        
                        <!-- Hover Overlay -->
                        <div class="gallery-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center"
                             style="background: linear-gradient(to bottom, rgba(0,0,0,0) 0%, rgba(0,0,0,0.8) 100%); opacity: 0; transition: opacity 0.3s ease;">
                            <div class="text-center text-white p-3">
                                <a href="{{ $gallery->image_url }}" 
                                   class="btn btn-light btn-sm rounded-circle mb-2 gallery-view"
                                   data-bs-toggle="modal" 
                                   data-bs-target="#galleryModal"
                                   data-title="{{ $gallery->title }}"
                                   data-description="{{ $gallery->description ?? '' }}"
                                   data-image="{{ $gallery->image_url }}">
                                    <i class="fas fa-expand"></i>
                                </a>
                                <h6 class="mb-0">{{ $gallery->title }}</h6>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Card Footer -->
                    <div class="card-footer bg-white border-0 pt-3">
                        <h6 class="card-title mb-2">{{ Str::limit($gallery->title, 30) }}</h6>
                        @if($gallery->description)
                        <p class="card-title small text-muted mb-2">{{ Str::limit($gallery->description, 70) }}</p>
                        @endif
                        <small class="text-muted d-block">
                            <i class="far fa-calendar me-1"></i>
                            {{ $gallery->created_at->format('M d, Y') }}
                        </small>
                    </div>
                </div>
            </div>
            @empty
            <!-- No Images Found -->
            <div class="col-12">
                <div class="text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-images fa-4x text-muted opacity-50"></i>
                    </div>
                    <h4 class="text-muted mb-3">No Gallery Images Yet</h4>
                    <p class="text-muted mb-4">We're preparing amazing content for you!</p>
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

<!-- Gallery Modal for Full-size View -->
<div class="modal fade" id="galleryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content border-0 bg-transparent">
            <div class="modal-header border-0">
                <button type="button" class="btn-close btn-close-white bg-white rounded-circle p-2" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-0">
                <img src="" alt="" class="img-fluid rounded shadow-lg" id="modalImage" style="max-height: 70vh;">
                <div class="bg-white rounded-bottom shadow-lg p-4 mt-3">
                    <h5 class="mb-2" id="modalTitle"></h5>
                    <p class="text-muted mb-0" id="modalDescription"></p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('styles')
<style>
    /* Gallery Card Styles */
    .gallery-card {
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border-radius: 15px;
        overflow: hidden;
        cursor: pointer;
    }
    
    .gallery-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15) !important;
    }
    
    .gallery-card:hover .gallery-overlay {
        opacity: 1 !important;
    }
    
    .gallery-card:hover img {
        transform: scale(1.1);
    }
    
    /* Image Container */
    .gallery-card > div:first-child {
        position: relative;
        overflow: hidden;
    }
    
    /* View Button */
    .gallery-view {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.9);
        border: none;
    }
    
    .gallery-view:hover {
        transform: scale(1.15);
        background: white !important;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }
    
    /* Modal Styles */
    .modal-content.bg-transparent {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
    }
    
    .btn-close.btn-close-white {
        position: absolute;
        top: -15px;
        right: -15px;
        z-index: 1001;
        opacity: 1;
        filter: invert(1);
    }
    
    /* Pagination Styles */
    .pagination .page-link {
        border-radius: 8px;
        margin: 0 3px;
        border: 1px solid #dee2e6;
        color: #495057;
        transition: all 0.3s ease;
    }
    
    .pagination .page-link:hover {
        background-color: #0d6efd;
        color: white;
        border-color: #0d6efd;
    }
    
    .pagination .page-item.active .page-link {
        background-color: #0d6efd;
        border-color: #0d6efd;
    }
    
    /* Responsive Grid */
    @media (max-width: 768px) {
        #gallery-grid .col-md-6 {
            padding-left: 8px;
            padding-right: 8px;
        }
        
        .gallery-card {
            margin-bottom: 16px;
        }
    }
    
    /* Loading Animation */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .gallery-item {
        animation: fadeInUp 0.6s ease forwards;
        opacity: 0;
    }
    
    .gallery-item:nth-child(1) { animation-delay: 0.1s; }
    .gallery-item:nth-child(2) { animation-delay: 0.2s; }
    .gallery-item:nth-child(3) { animation-delay: 0.3s; }
    .gallery-item:nth-child(4) { animation-delay: 0.4s; }
    .gallery-item:nth-child(5) { animation-delay: 0.5s; }
    .gallery-item:nth-child(6) { animation-delay: 0.6s; }
</style>
@endsection

@section('scripts')
<script>
    // Gallery Modal Functionality
    document.addEventListener('DOMContentLoaded', function() {
        const galleryViewButtons = document.querySelectorAll('.gallery-view');
        const galleryModal = new bootstrap.Modal(document.getElementById('galleryModal'));
        const modalTitle = document.getElementById('modalTitle');
        const modalImage = document.getElementById('modalImage');
        const modalDescription = document.getElementById('modalDescription');
        
        galleryViewButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                
                const title = this.getAttribute('data-title');
                const image = this.getAttribute('data-image');
                const description = this.getAttribute('data-description');
                
                modalTitle.textContent = title;
                modalImage.src = image;
                modalImage.alt = title;
                modalDescription.textContent = description;
                
                galleryModal.show();
            });
        });
        
        // Click on image to open modal
        const galleryCards = document.querySelectorAll('.gallery-card');
        galleryCards.forEach(card => {
            card.addEventListener('click', function(e) {
                if (!e.target.closest('.gallery-view')) {
                    const viewButton = this.querySelector('.gallery-view');
                    if (viewButton) {
                        viewButton.click();
                    }
                }
            });
        });
        
        // Modal keyboard navigation
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                galleryModal.hide();
            }
        });
    });
    
    // Lazy loading images with Intersection Observer
    document.addEventListener('DOMContentLoaded', function() {
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        const src = img.getAttribute('data-src');
                        if (src) {
                            img.src = src;
                        }
                        observer.unobserve(img);
                    }
                });
            });
            
            // Add data-src attribute to images for lazy loading
            const images = document.querySelectorAll('.gallery-card img');
            images.forEach(img => {
                const src = img.src;
                img.setAttribute('data-src', src);
                img.src = 'data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 300 200"%3E%3Crect width="300" height="200" fill="%23f8f9fa"/%3E%3C/svg%3E';
                imageObserver.observe(img);
            });
        }
    });
    
    // Smooth scroll to top when pagination is clicked
    document.addEventListener('DOMContentLoaded', function() {
        const paginationLinks = document.querySelectorAll('.pagination a');
        paginationLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        });
    });
</script>
@endsection