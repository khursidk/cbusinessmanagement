@extends('layout.admin')

@section('title', 'Gallery')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Gallery</h1>
        <a href="{{ route('galleries.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Upload Image
        </a>
    </div>

    @if($galleries->isEmpty())
    <div class="alert alert-info text-center">
        <h4>No images in gallery yet.</h4>
        <p class="mb-0">Click the "Upload Image" button to add your first image.</p>
    </div>
    @else
    <div class="row">
        @foreach($galleries as $gallery)
        <div class="col-md-4 col-lg-3 mb-4">
            <div class="card gallery-card h-100">
                <div class="card-img-top-container" style="height: 200px; overflow: hidden;">
                    <img src="{{ $gallery->image_url }}" 
                         class="card-img-top" 
                         alt="{{ $gallery->title }}"
                         style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div class="card-body">
                    <h5 class="card-title">{{ Str::limit($gallery->title, 20) }}</h5>
                    @if($gallery->description)
                    <p class="card-text text-muted small">{{ Str::limit($gallery->description, 50) }}</p>
                    @endif
                    <p class="card-text">
                        <small class="text-muted">
                        
                            {{ $gallery->created_at->format('M d, Y') }}
                        </small>
                    </p>
                </div>
                <div class="card-footer bg-transparent">
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('galleries.show', $gallery) }}" 
                           class="btn btn-sm btn-outline-primary">View</a>
                        <form action="{{ route('galleries.destroy', $gallery) }}" 
                              method="POST" 
                              class="d-inline"
                              onsubmit="return confirm('Delete this image?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $galleries->links() }}
    </div>
    @endif
</div>

<style>
.gallery-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.gallery-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}
</style>
@endsection