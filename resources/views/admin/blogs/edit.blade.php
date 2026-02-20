@extends('layout.admin')
@section('title', 'Edit Blog Post')

@section('content')
<div class="dashboard-main-body">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <h6 class="fw-semibold mb-0">Edit: {{ Str::limit($blog->title, 50) }}</h6>
        <div class="d-flex gap-2">
            @if($blog->status === 'published')
            <a href="{{ route('blog.show', $blog->slug) }}" target="_blank"
               class="btn btn-outline-info radius-8">
                <iconify-icon icon="solar:eye-outline" class="me-1"></iconify-icon> Preview
            </a>
            @endif
            <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline-secondary radius-8">
                <iconify-icon icon="ep:arrow-left" class="me-1"></iconify-icon> Back
            </a>
        </div>
    </div>

    <form action="{{ route('admin.blogs.update', $blog) }}" method="POST"
          enctype="multipart/form-data" id="blog-form">
        @csrf
        @method('PUT')

        <div class="row gy-4">
            {{-- Left --}}
            <div class="col-lg-8">

                <div class="card p-0 radius-12 mb-24">
                    <div class="card-header border-bottom bg-base py-16 px-24">
                        <h6 class="fw-semibold mb-0">Post Content</h6>
                    </div>
                    <div class="card-body p-24">
                        <div class="mb-20">
                            <label class="form-label fw-medium">Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="blog-title"
                                   class="form-control radius-8 @error('title') is-invalid @enderror"
                                   placeholder="Enter blog title..."
                                   value="{{ old('title', $blog->title) }}">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-20">
                            <label class="form-label fw-medium">Excerpt</label>
                            <textarea name="excerpt" rows="3"
                                      class="form-control radius-8 @error('excerpt') is-invalid @enderror"
                                      placeholder="Short summary shown in listing...">{{ old('excerpt', $blog->excerpt) }}</textarea>
                            @error('excerpt')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-medium">Content <span class="text-danger">*</span></label>
                            @error('content')
                                <div class="text-danger text-sm mb-8">{{ $message }}</div>
                            @enderror

                            <div id="quill-toolbar">
                                <span class="ql-formats">
                                    <select class="ql-header">
                                        <option value="1">Heading 1</option>
                                        <option value="2">Heading 2</option>
                                        <option value="3">Heading 3</option>
                                        <option selected>Normal</option>
                                    </select>
                                </span>
                                <span class="ql-formats">
                                    <button class="ql-bold"></button>
                                    <button class="ql-italic"></button>
                                    <button class="ql-underline"></button>
                                    <button class="ql-strike"></button>
                                </span>
                                <span class="ql-formats">
                                    <button class="ql-list" value="ordered"></button>
                                    <button class="ql-list" value="bullet"></button>
                                </span>
                                <span class="ql-formats">
                                    <button class="ql-blockquote"></button>
                                    <button class="ql-code-block"></button>
                                </span>
                                <span class="ql-formats">
                                    <select class="ql-align">
                                        <option selected></option>
                                        <option value="center"></option>
                                        <option value="right"></option>
                                        <option value="justify"></option>
                                    </select>
                                </span>
                                <span class="ql-formats">
                                    <select class="ql-color"></select>
                                    <select class="ql-background"></select>
                                </span>
                                <span class="ql-formats">
                                    <button class="ql-link"></button>
                                    <button class="ql-image"></button>
                                </span>
                                <span class="ql-formats">
                                    <button class="ql-clean"></button>
                                </span>
                            </div>

                            <div id="quill-editor" style="min-height:380px;"></div>

                            {{-- Hidden textarea holds the actual HTML submitted --}}
                            <textarea name="content" id="content-input" style="display:none;">{{ old('content', $blog->content) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="card p-0 radius-12">
                    <div class="card-header border-bottom bg-base py-16 px-24">
                        <h6 class="fw-semibold mb-0">SEO Settings</h6>
                    </div>
                    <div class="card-body p-24">
                        <div class="mb-20">
                            <label class="form-label fw-medium">Meta Title</label>
                            <input type="text" name="meta_title" class="form-control radius-8"
                                   placeholder="Defaults to post title if empty"
                                   value="{{ old('meta_title', $blog->meta_title) }}">
                        </div>
                        <div class="mb-0">
                            <label class="form-label fw-medium">Meta Description</label>
                            <textarea name="meta_description" rows="3" class="form-control radius-8"
                                      placeholder="160 characters recommended...">{{ old('meta_description', $blog->meta_description) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right --}}
            <div class="col-lg-4">

                <div class="card p-0 radius-12 mb-24">
                    <div class="card-header border-bottom bg-base py-16 px-24">
                        <h6 class="fw-semibold mb-0">Publish</h6>
                    </div>
                    <div class="card-body p-24">
                        <div class="mb-16">
                            <label class="form-label fw-medium">Status</label>
                            <select name="status" class="form-select radius-8">
                                <option value="draft"     {{ old('status', $blog->status) === 'draft'     ? 'selected' : '' }}>
                                    📝 Draft
                                </option>
                                <option value="published" {{ old('status', $blog->status) === 'published' ? 'selected' : '' }}>
                                    ✅ Published
                                </option>
                            </select>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary radius-8 flex-grow-1">
                                <iconify-icon icon="mingcute:save-line" class="me-1"></iconify-icon>
                                Update Post
                            </button>
                            <a href="{{ route('admin.blogs.index') }}"
                               class="btn btn-outline-secondary radius-8">Cancel</a>
                        </div>
                    </div>
                </div>

                <div class="card p-0 radius-12 mb-24">
                    <div class="card-header border-bottom bg-base py-16 px-24">
                        <h6 class="fw-semibold mb-0">Thumbnail Image</h6>
                    </div>
                    <div class="card-body p-24">
                        {{-- Show current thumbnail --}}
                        <div id="thumb-preview-wrap" class="{{ $blog->thumbnail ? '' : 'd-none' }} mb-16">
                            <img id="thumb-preview"
                                 src="{{ $blog->thumbnail ? $blog->thumbnail_url : '' }}"
                                 alt="Thumbnail"
                                 class="w-100 radius-8"
                                 style="height:180px; object-fit:cover;">
                            <p class="text-xs text-secondary-light mt-4 mb-0">Current thumbnail</p>
                        </div>
                        <label class="form-label fw-medium">
                            {{ $blog->thumbnail ? 'Replace Image' : 'Upload Image' }}
                        </label>
                        <input type="file" name="thumbnail" id="thumbnail-input"
                               accept="image/jpeg,image/png,image/webp"
                               class="form-control radius-8 @error('thumbnail') is-invalid @enderror">
                        <p class="text-secondary-light text-xs mt-8 mb-0">JPG, PNG, WEBP — max 2MB</p>
                        @error('thumbnail')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="card p-0 radius-12">
                    <div class="card-header border-bottom bg-base py-16 px-24">
                        <h6 class="fw-semibold mb-0">Category</h6>
                    </div>
                    <div class="card-body p-24">
                        <input type="text" name="category" class="form-control radius-8"
                               placeholder="e.g. Business Strategy..."
                               value="{{ old('category', $blog->category) }}"
                               list="category-suggestions">
                        <datalist id="category-suggestions">
                            @foreach(\App\Models\Blog::distinct()->pluck('category')->filter() as $cat)
                                <option value="{{ $cat }}">
                            @endforeach
                        </datalist>
                    </div>
                </div>

            </div>
        </div>
    </form>
</div>
@endsection

@push('styles')
<link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
<style>
#quill-toolbar {
    border: 1px solid #dee2e6;
    border-bottom: none;
    border-radius: 8px 8px 0 0;
    background: #f8f9fa;
    padding: 8px;
}
#quill-editor {
    border: 1px solid #dee2e6;
    border-radius: 0 0 8px 8px;
    background: #fff;
}
#quill-editor .ql-editor {
    min-height: 380px;
    font-size: 15px;
    font-family: inherit;
    line-height: 1.75;
}
.ql-snow .ql-tooltip        { z-index: 9999 !important; }
.ql-snow .ql-picker-options { z-index: 9999 !important; }
.ql-snow .ql-stroke { stroke: #444; }
.ql-snow .ql-fill   { fill: #444; }
.ql-snow.ql-toolbar button:hover .ql-stroke,
.ql-snow.ql-toolbar button.ql-active .ql-stroke { stroke: #0d6efd; }
.ql-snow.ql-toolbar button:hover .ql-fill,
.ql-snow.ql-toolbar button.ql-active .ql-fill   { fill: #0d6efd; }
.ql-snow.ql-toolbar button.ql-active { background: rgba(13,110,253,0.08); border-radius: 4px; }
</style>
@endpush

@push('scripts')
<script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    var quill = new Quill('#quill-editor', {
        theme: 'snow',
        modules: {
            toolbar: '#quill-toolbar'
        },
        placeholder: 'Write your blog content here...'
    });

    // ── Load existing content into editor ─────────────────────────
    var existingContent = document.getElementById('content-input').value;
    if (existingContent && existingContent.trim() !== '') {
        quill.root.innerHTML = existingContent;
    }

    // ── Sync to hidden textarea before submit ─────────────────────
    document.getElementById('blog-form').addEventListener('submit', function (e) {
        if (quill.getText().trim().length === 0) {
            e.preventDefault();
            alert('Blog content cannot be empty.');
            return;
        }
        document.getElementById('content-input').value = quill.root.innerHTML;
    });

    // ── Thumbnail live preview ────────────────────────────────────
    document.getElementById('thumbnail-input').addEventListener('change', function (e) {
        var file = e.target.files[0];
        if (!file) return;
        var reader = new FileReader();
        reader.onload = function (ev) {
            document.getElementById('thumb-preview').src = ev.target.result;
            document.getElementById('thumb-preview-wrap').classList.remove('d-none');
        };
        reader.readAsDataURL(file);
    });

});
</script>
@endpush