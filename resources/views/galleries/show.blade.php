@extends('layout.admin')

@section('title', 'Gallery Image Details')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Image Details</h4>
                        <div>
                            <a href="{{ route('galleries.index') }}" class="btn btn-sm btn-secondary">Back</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <img src="{{ $gallery->image_url }}" 
                             alt="{{ $gallery->title }}"
                             class="img-fluid rounded"
                             style="max-height: 500px;">
                    </div>
                    
                    <div class="mb-3">
                        <h5>{{ $gallery->title }}</h5>
                        @if($gallery->description)
                        <p class="text-muted">{{ $gallery->description }}</p>
                        @endif
                    </div>

                    <div class="row">
                      
                        <div class="col-md-6">
                            <p><strong>Uploaded on:</strong><br>
                            {{ $gallery->created_at->format('F j, Y \a\t g:i A') }}</p>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <div>
                            <a href="{{ route('galleries.index') }}" class="btn btn-secondary">Back to Gallery</a>
                        </div>
                        <div>
                            <form action="{{ route('galleries.destroy', $gallery) }}" 
                                  method="POST" 
                                  class="d-inline"
                                  onsubmit="return confirm('Delete this image?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Delete Image</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection