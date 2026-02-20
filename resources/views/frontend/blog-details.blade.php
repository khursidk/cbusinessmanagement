@extends('layout.frontend')

@section('title', $blog->meta_title ?? $blog->title . ' - Chandan Business Management')

@section('content')

{{-- Inner Hero --}}
<div class="inner-hero" style="background-image: url({{ asset('assets/img/bg/inner-hero-bg.jpg') }});">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 m-auto text-center">
                <div class="inner-main-heading">
                    <h1>Blog Details</h1>
                    <div class="breadcrumbs-pages">
                        <ul>
                            <li><a href="{{ url('/') }}">Home</a></li>
                            <li class="angle"><i class="fa-solid fa-angle-right"></i></li>
                            <li><a href="{{ route('blog.index') }}">Blog</a></li>
                            <li class="angle"><i class="fa-solid fa-angle-right"></i></li>
                            <li>{{ Str::limit($blog->title, 40) }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Blog Detail + Sidebar --}}
<div class="blog-details sp">
    <div class="container">
        <div class="row gy-5">

            {{-- ── Main Content ── --}}
            <div class="col-lg-8">
                <article class="blog-details-item heading2">

                    {{-- Thumbnail --}}
                    <div class="blog-details-thumb image-anime overflow-hidden mb-30">
                        <img class="w-full object-fit-cover rounded-3"
                             src="{{ $blog->thumbnail_url }}"
                             alt="{{ $blog->title }}"
                             style="max-height: 480px; width: 100%; object-fit: cover;">
                    </div>

                    {{-- Meta --}}
                    <div class="vl-blog11-meta pb-20 mb-20 border-bottom d-flex flex-wrap gap-3 align-items-center">
                        @if($blog->category)
                        <a href="{{ route('blog.index', ['category' => $blog->category]) }}" class="blog-cat-pill">
                            {{ $blog->category }}
                        </a>
                        @endif
                        <a href="#" class="date">
                            <img src="{{ asset('assets/img/icons/date1.svg') }}" alt="">
                            {{ $blog->published_at->format('d M Y') }}
                        </a>
                        <a href="#" class="author">
                            <img src="{{ asset('assets/img/icons/author1.svg') }}" alt="">
                            {{ $blog->author->name ?? 'Admin' }}
                        </a>
                    </div>

                    {{-- Title --}}
                    <h2 class="mb-20">{{ $blog->title }}</h2>

                    {{-- Excerpt --}}
                    @if($blog->excerpt)
                    <p class="blog-excerpt mb-24">{{ $blog->excerpt }}</p>
                    @endif

                    {{-- Content (from Quill editor) --}}
                    <div class="blog-content">
                        {!! $blog->content !!}
                    </div>

                    {{-- Share --}}
                    <div class="blog-share mt-40 pt-24 border-top d-flex align-items-center gap-3 flex-wrap">
                        <span class="fw-semibold">Share this post:</span>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                           target="_blank" class="share-btn facebook">
                            <i class="fab fa-facebook-f"></i> Facebook
                        </a>
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($blog->title) }}"
                           target="_blank" class="share-btn twitter">
                            <i class="fab fa-twitter"></i> Twitter
                        </a>
                        <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(url()->current()) }}"
                           target="_blank" class="share-btn linkedin">
                            <i class="fab fa-linkedin-in"></i> LinkedIn
                        </a>
                    </div>

                    {{-- Prev / Next Navigation --}}
                    @if($prev || $next)
                    <div class="blog-nav mt-40 pt-24 border-top d-flex justify-content-between gap-3 flex-wrap">
                        @if($prev)
                        <a href="{{ route('blog.show', $prev->slug) }}" class="blog-nav-link prev">
                            <span class="label"><i class="fa-solid fa-angle-left me-1"></i> Previous</span>
                            <span class="title">{{ Str::limit($prev->title, 50) }}</span>
                        </a>
                        @else <div></div>
                        @endif

                        @if($next)
                        <a href="{{ route('blog.show', $next->slug) }}" class="blog-nav-link next text-end">
                            <span class="label">Next <i class="fa-solid fa-angle-right ms-1"></i></span>
                            <span class="title">{{ Str::limit($next->title, 50) }}</span>
                        </a>
                        @endif
                    </div>
                    @endif

                </article>
            </div>

            {{-- ── Sidebar ── --}}
            <div class="col-lg-4">
                <div class="blog-sidebar">

                    {{-- Recent Posts --}}
                    <div class="sidebar-widget mb-30">
                        <h5 class="sidebar-widget-title">Recent Posts</h5>
                        @foreach(\App\Models\Blog::published()->where('id','!=',$blog->id)->latest('published_at')->take(5)->get() as $recent)
                        <div class="recent-post-item d-flex gap-3 {{ !$loop->last ? 'mb-20 pb-20 border-bottom' : '' }}">
                            <a href="{{ route('blog.show', $recent->slug) }}" class="flex-shrink-0">
                                <img src="{{ $recent->thumbnail_url }}"
                                     alt="{{ $recent->title }}"
                                     class="rounded-2 object-fit-cover"
                                     style="width:72px; height:72px; object-fit:cover;">
                            </a>
                            <div>
                                <a href="{{ route('blog.show', $recent->slug) }}"
                                   class="fw-semibold text-dark text-decoration-none recent-post-title">
                                    {{ Str::limit($recent->title, 55) }}
                                </a>
                                <p class="text-secondary text-sm mb-0 mt-4">
                                    <img src="{{ asset('assets/img/icons/date1.svg') }}" alt="" style="width:14px;">
                                    {{ $recent->published_at->format('d M Y') }}
                                </p>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    {{-- Categories --}}
                    @php $cats = \App\Models\Blog::published()->distinct()->pluck('category')->filter(); @endphp
                    @if($cats->count())
                    <div class="sidebar-widget mb-30">
                        <h5 class="sidebar-widget-title">Categories</h5>
                        <ul class="sidebar-cat-list">
                            @foreach($cats as $cat)
                            <li>
                                <a href="{{ route('blog.index', ['category' => $cat]) }}"
                                   class="{{ request('category') === $cat ? 'active' : '' }}">
                                    <i class="fa-solid fa-angle-right me-2"></i> {{ $cat }}
                                    <span>({{ \App\Models\Blog::published()->where('category',$cat)->count() }})</span>
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    {{-- Related Posts --}}
                    @if($related->count())
                    <div class="sidebar-widget">
                        <h5 class="sidebar-widget-title">Related Posts</h5>
                        @foreach($related as $rel)
                        <div class="recent-post-item d-flex gap-3 {{ !$loop->last ? 'mb-20 pb-20 border-bottom' : '' }}">
                            <a href="{{ route('blog.show', $rel->slug) }}" class="flex-shrink-0">
                                <img src="{{ $rel->thumbnail_url }}"
                                     alt="{{ $rel->title }}"
                                     class="rounded-2 object-fit-cover"
                                     style="width:72px; height:72px; object-fit:cover;">
                            </a>
                            <div>
                                <a href="{{ route('blog.show', $rel->slug) }}"
                                   class="fw-semibold text-dark text-decoration-none recent-post-title">
                                    {{ Str::limit($rel->title, 55) }}
                                </a>
                                <p class="text-secondary text-sm mb-0 mt-4">
                                    <img src="{{ asset('assets/img/icons/date1.svg') }}" alt="" style="width:14px;">
                                    {{ $rel->published_at->format('d M Y') }}
                                </p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif

                </div>
            </div>

        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
/* ── Blog Content Styles ── */
.blog-content { font-size: 16px; line-height: 1.85; color: #444; }
.blog-content h1, .blog-content h2, .blog-content h3 { margin-top: 28px; margin-bottom: 14px; font-weight: 700; }
.blog-content p  { margin-bottom: 18px; }
.blog-content ul, .blog-content ol { padding-left: 24px; margin-bottom: 18px; }
.blog-content li { margin-bottom: 8px; }
.blog-content blockquote {
    border-left: 4px solid var(--primary-color, #e63a27);
    background: #f9f9f9;
    padding: 16px 20px;
    margin: 24px 0;
    border-radius: 0 8px 8px 0;
    font-style: italic;
    color: #555;
}
.blog-content img { max-width: 100%; border-radius: 10px; margin: 16px 0; }
.blog-content a   { color: var(--primary-color, #e63a27); text-decoration: underline; }

/* ── Excerpt ── */
.blog-excerpt {
    font-size: 17px;
    color: #666;
    font-style: italic;
    padding: 16px 20px;
    border-left: 4px solid var(--primary-color, #e63a27);
    background: #fafafa;
    border-radius: 0 8px 8px 0;
}

/* ── Category pill ── */
.blog-cat-pill {
    display: inline-block;
    background: var(--primary-color, #e63a27);
    color: #fff;
    font-size: 12px;
    font-weight: 600;
    padding: 4px 16px;
    border-radius: 30px;
    text-decoration: none;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* ── Share Buttons ── */
.share-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 18px;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    transition: opacity 0.2s;
}
.share-btn:hover { opacity: 0.85; }
.share-btn.facebook { background: #1877f2; color: #fff; }
.share-btn.twitter  { background: #1da1f2; color: #fff; }
.share-btn.linkedin { background: #0077b5; color: #fff; }

/* ── Prev/Next Navigation ── */
.blog-nav-link {
    display: flex;
    flex-direction: column;
    gap: 6px;
    text-decoration: none;
    max-width: 48%;
}
.blog-nav-link .label {
    font-size: 13px;
    color: var(--primary-color, #e63a27);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.blog-nav-link .title {
    font-size: 15px;
    color: #333;
    font-weight: 600;
    line-height: 1.4;
    transition: color 0.2s;
}
.blog-nav-link:hover .title { color: var(--primary-color, #e63a27); }

/* ── Sidebar ── */
.sidebar-widget {
    background: #fff;
    border: 1px solid #eee;
    border-radius: 12px;
    padding: 28px 24px;
}
.sidebar-widget-title {
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 20px;
    padding-bottom: 12px;
    border-bottom: 2px solid var(--primary-color, #e63a27);
    display: inline-block;
}
.recent-post-title {
    font-size: 14px;
    line-height: 1.5;
    transition: color 0.2s;
}
.recent-post-title:hover { color: var(--primary-color, #e63a27) !important; }
.sidebar-cat-list { list-style: none; padding: 0; margin: 0; }
.sidebar-cat-list li { margin-bottom: 10px; }
.sidebar-cat-list li a {
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: #555;
    text-decoration: none;
    font-size: 15px;
    transition: color 0.2s;
}
.sidebar-cat-list li a:hover,
.sidebar-cat-list li a.active { color: var(--primary-color, #e63a27); font-weight: 600; }
.sidebar-cat-list li a span { font-size: 13px; color: #999; }
</style>
@endpush