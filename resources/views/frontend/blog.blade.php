@extends('layout.frontend')

@section('title', 'Chandan Business Management - Our Blog')

@section('content')

{{-- Inner Hero --}}
<div class="inner-hero" style="background-image: url({{ asset('assets/img/bg/inner-hero-bg.jpg') }});">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 m-auto text-center">
                <div class="inner-main-heading">
                    <h1>Our Blog</h1>
                    <div class="breadcrumbs-pages">
                        <ul>
                            <li><a href="{{ url('/') }}">Home</a></li>
                            <li class="angle"><i class="fa-solid fa-angle-right"></i></li>
                            <li>Our Blog</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Blog Listing --}}
<div class="blog2 sp">
    <div class="container">

        {{-- Category Filter --}}
        @if($categories->count())
        <div class="d-flex flex-wrap gap-2 justify-content-center mb-40">
            <a href="{{ route('blog.index') }}"
               class="{{ !request('category') ? 'theme-btn3' : 'blog-filter-btn' }} px-20 py-10 radius-30">
                All Posts
            </a>
            @foreach($categories as $cat)
            <a href="{{ route('blog.index', ['category' => $cat]) }}"
               class="{{ request('category') === $cat ? 'theme-btn3' : 'blog-filter-btn' }} px-20 py-10 radius-30">
                {{ $cat }}
            </a>
            @endforeach
        </div>
        @endif

        {{-- Blog Grid --}}
        <div class="row">
            @forelse($blogs as $blog)
            <div class="col-lg-6 col-md-6">
                <div class="vl-blog-11-item mt-30" data-aos="fade-up" data-aos-duration="900">
                    <div class="vl-blog-11-thumb image-anime overflow-hidden _relative">
                        <a href="{{ route('blog.show', $blog->slug) }}">
                            <img class="w-full object-fit-cover"
                                 src="{{ $blog->thumbnail_url }}"
                                 alt="{{ $blog->title }}"
                                 style="height: 280px; object-fit: cover;">
                        </a>
                        @if($blog->category)
                        <span class="blog-cat-badge">{{ $blog->category }}</span>
                        @endif
                    </div>
                    <div class="vl-blog-11-content heading2">
                        <div class="vl-blog11-meta pb-16">
                            <a href="#" class="date">
                                <img src="{{ asset('assets/img/icons/date1.svg') }}" alt="">
                                {{ $blog->published_at->format('d/m/Y') }}
                            </a>
                            <a href="#" class="author">
                                <img src="{{ asset('assets/img/icons/author1.svg') }}" alt="">
                                {{ $blog->author->name ?? 'Admin' }}
                            </a>
                        </div>
                        <h4>
                            <a href="{{ route('blog.show', $blog->slug) }}">
                                {{ Str::limit($blog->title, 80) }}
                            </a>
                        </h4>
                        @if($blog->excerpt)
                            <p class="mt-10 mb-16">{{ Str::limit($blog->excerpt, 120) }}</p>
                        @endif
                        <a href="{{ route('blog.show', $blog->slug) }}" class="learn">
                            Read More
                            <span class="arrow1"><i class="fa-solid fa-arrow-right"></i></span>
                            <span class="arrow2"><i class="fa-solid fa-arrow-right"></i></span>
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-60">
                <p class="text-secondary fs-5">No blog posts published yet. Check back soon!</p>
            </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($blogs->hasPages())
        <div class="space40"></div>
        <div class="row">
            <div class="col-12 m-auto">
                <div class="theme-pagination text-center">
                    <ul>
                        {{-- Previous --}}
                        <li>
                            @if($blogs->onFirstPage())
                                <span><i class="fa-solid fa-angle-left"></i></span>
                            @else
                                <a href="{{ $blogs->previousPageUrl() }}"><i class="fa-solid fa-angle-left"></i></a>
                            @endif
                        </li>

                        {{-- Page Numbers --}}
                        @foreach($blogs->getUrlRange(1, $blogs->lastPage()) as $page => $url)
                            <li>
                                <a class="{{ $page == $blogs->currentPage() ? 'active' : '' }}"
                                   href="{{ $url }}">
                                    {{ str_pad($page, 2, '0', STR_PAD_LEFT) }}
                                </a>
                            </li>
                        @endforeach

                        {{-- Next --}}
                        <li>
                            @if($blogs->hasMorePages())
                                <a href="{{ $blogs->nextPageUrl() }}"><i class="fa-solid fa-angle-right"></i></a>
                            @else
                                <span><i class="fa-solid fa-angle-right"></i></span>
                            @endif
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        @endif

    </div>
</div>

@endsection

@push('styles')
<style>
.blog-filter-btn {
    display: inline-block;
    border: 1px solid #ddd;
    border-radius: 30px;
    padding: 10px 20px;
    color: #555;
    text-decoration: none;
    transition: all 0.3s ease;
}
.blog-filter-btn:hover {
    border-color: var(--primary-color, #e63a27);
    color: var(--primary-color, #e63a27);
}
.blog-cat-badge {
    position: absolute;
    top: 16px;
    left: 16px;
    background: var(--primary-color, #e63a27);
    color: #fff;
    font-size: 12px;
    font-weight: 600;
    padding: 4px 14px;
    border-radius: 30px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.vl-blog-11-thumb { position: relative; }
</style>
@endpush