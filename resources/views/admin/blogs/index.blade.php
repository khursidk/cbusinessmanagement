@extends('layout.admin')
@section('title', 'Blog Posts')

@section('content')
<div class="dashboard-main-body">

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <h6 class="fw-semibold mb-0">Blog Posts</h6>
        <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary radius-8">
            <iconify-icon icon="mingcute:add-line" class="me-1"></iconify-icon> New Post
        </a>
    </div>

    <div class="card h-100 p-0 radius-12">
        {{-- Filters --}}
        <div class="card-header border-bottom bg-base py-16 px-24 d-flex align-items-center flex-wrap gap-3">
            <form method="GET" action="{{ route('admin.blogs.index') }}" class="d-flex align-items-center gap-3 flex-wrap">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search posts..." class="form-control form-control-sm w-200-px">
                <select name="status" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                    <option value="">All Status</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft"     {{ request('status') === 'draft'     ? 'selected' : '' }}>Draft</option>
                </select>
                <button type="submit" class="btn btn-sm btn-outline-primary radius-8">Filter</button>
                @if(request('search') || request('status'))
                    <a href="{{ route('admin.blogs.index') }}" class="btn btn-sm btn-outline-secondary radius-8">Clear</a>
                @endif
            </form>
            <div class="ms-auto">
                <span class="text-secondary-light text-sm">Total: {{ $blogs->total() }} posts</span>
            </div>
        </div>

        <div class="card-body p-24">
            <div class="table-responsive scroll-sm">
                <table class="table bordered-table sm-table mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Thumbnail</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Author</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($blogs as $blog)
                        <tr>
                            <td>{{ $loop->iteration + (($blogs->currentPage() - 1) * $blogs->perPage()) }}</td>
                            <td>
                                <img src="{{ $blog->thumbnail_url }}" alt="{{ $blog->title }}"
                                     class="w-48-px h-48-px object-fit-cover rounded-8 border">
                            </td>
                            <td>
                                <h6 class="fw-medium mb-0" style="max-width:200px;">{{ Str::limit($blog->title, 50) }}</h6>
                                <span class="text-secondary-light text-xs">/blog/{{ $blog->slug }}</span>
                            </td>
                            <td>
                                @if($blog->category)
                                    <span class="bg-primary-focus text-primary-main px-10 py-4 rounded-pill text-sm">
                                        {{ $blog->category }}
                                    </span>
                                @else
                                    <span class="text-secondary-light">—</span>
                                @endif
                            </td>
                            <td>{{ $blog->author->name ?? '—' }}</td>
                            <td>
                                @if($blog->status === 'published')
                                    <span class="bg-success-focus text-success-main px-10 py-4 rounded-pill text-sm">Published</span>
                                @else
                                    <span class="bg-warning-focus text-warning-main px-10 py-4 rounded-pill text-sm">Draft</span>
                                @endif
                            </td>
                            <td>
                                <span class="text-secondary-light text-sm">
                                    {{ $blog->published_at ? $blog->published_at->format('d M Y') : $blog->created_at->format('d M Y') }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex align-items-center justify-content-center gap-2">
                                    <a href="{{ route('blog.show', $blog->slug) }}" target="_blank"
                                       class="w-32-px h-32-px bg-info-focus text-info-main rounded-circle d-flex align-items-center justify-content-center"
                                       title="View on site">
                                        <iconify-icon icon="solar:eye-outline"></iconify-icon>
                                    </a>
                                    <a href="{{ route('admin.blogs.edit', $blog) }}"
                                       class="w-32-px h-32-px bg-success-focus text-success-main rounded-circle d-flex align-items-center justify-content-center"
                                       title="Edit">
                                        <iconify-icon icon="lucide:edit"></iconify-icon>
                                    </a>
                                    <form action="{{ route('admin.blogs.destroy', $blog) }}" method="POST"
                                          onsubmit="return confirm('Delete this blog post?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                            class="w-32-px h-32-px bg-danger-focus text-danger-main rounded-circle d-flex align-items-center justify-content-center border-0"
                                            title="Delete">
                                            <iconify-icon icon="mingcute:delete-2-line"></iconify-icon>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-40">
                                <iconify-icon icon="solar:inbox-out-line" class="text-4xl text-secondary-light mb-2 d-block"></iconify-icon>
                                <p class="text-secondary-light mb-0">No blog posts found.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mt-24">
                <span class="text-secondary-light text-sm">
                    Showing {{ $blogs->firstItem() ?? 0 }} to {{ $blogs->lastItem() ?? 0 }} of {{ $blogs->total() }}
                </span>
{{ $blogs->withQueryString()->links() }}
            </div>
        </div>
    </div>
</div>
@endsection