@extends('layout.admin')
@section('title', 'Create Blog Post')

@section('content')
<div class="dashboard-main-body">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <h6 class="fw-semibold mb-0">Create Blog Post</h6>
        <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline-secondary radius-8">
            <iconify-icon icon="ep:arrow-left" class="me-1"></iconify-icon> Back
        </a>
    </div>

    <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data" id="blog-form">
        @csrf

        <div class="row gy-4">
            {{-- Left: Main Content --}}
            <div class="col-lg-8">

                {{-- Title --}}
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
                                   value="{{ old('title') }}">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-20">
                            <label class="form-label fw-medium">Excerpt
                                <small class="text-secondary fw-normal">(Short description shown in listing)</small>
                            </label>
                            <textarea name="excerpt" rows="3"
                                      class="form-control radius-8 @error('excerpt') is-invalid @enderror"
                                      placeholder="Write a short summary of this post...">{{ old('excerpt') }}</textarea>
                            @error('excerpt')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-medium">Content <span class="text-danger">*</span></label>
                            @error('content')
                                <div class="text-danger text-sm mb-8">{{ $message }}</div>
                            @enderror

                            {{-- Quill toolbar container --}}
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
                                    <button class="ql-bold" title="Bold"></button>
                                    <button class="ql-italic" title="Italic"></button>
                                    <button class="ql-underline" title="Underline"></button>
                                    <button class="ql-strike" title="Strikethrough"></button>
                                </span>
                                <span class="ql-formats">
                                    <button class="ql-list" value="ordered" title="Ordered List"></button>
                                    <button class="ql-list" value="bullet" title="Bullet List"></button>
                                </span>
                                <span class="ql-formats">
                                    <button class="ql-blockquote" title="Blockquote"></button>
                                    <button class="ql-code-block" title="Code Block"></button>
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
                                    <select class="ql-color" title="Text Color"></select>
                                    <select class="ql-background" title="Background Color"></select>
                                </span>
                                <span class="ql-formats">
                                    <button class="ql-link" title="Insert Link"></button>
                                    <button class="ql-image" title="Insert Image"></button>
                                </span>
                                <span class="ql-formats">
                                    <button class="ql-clean" title="Remove Formatting"></button>
                                </span>
                            </div>

                            {{-- Quill editor container --}}
                            <div id="quill-editor" style="min-height: 380px; font-size: 15px;"></div>

                            {{-- Hidden textarea that gets submitted --}}
                            <textarea name="content" id="content-input" style="display:none;">{{ old('content') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- SEO --}}
                <div class="card p-0 radius-12">
                    <div class="card-header border-bottom bg-base py-16 px-24">
                        <h6 class="fw-semibold mb-0">SEO Settings <small class="text-secondary fw-normal">(Optional)</small></h6>
                    </div>
                    <div class="card-body p-24">
                        <div class="mb-20">
                            <label class="form-label fw-medium">Meta Title</label>
                            <input type="text" name="meta_title" class="form-control radius-8"
                                   placeholder="Defaults to post title if empty"
                                   value="{{ old('meta_title') }}">
                        </div>
                        <div class="mb-0">
                            <label class="form-label fw-medium">Meta Description</label>
                            <textarea name="meta_description" rows="3" class="form-control radius-8"
                                      placeholder="160 characters recommended...">{{ old('meta_description') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right: Sidebar --}}
            <div class="col-lg-4">

                {{-- Publish --}}
                <div class="card p-0 radius-12 mb-24">
                    <div class="card-header border-bottom bg-base py-16 px-24">
                        <h6 class="fw-semibold mb-0">Publish</h6>
                    </div>
                    <div class="card-body p-24">
                        <div class="mb-16">
                            <label class="form-label fw-medium">Status</label>
                            <select name="status" class="form-select radius-8">
                                <option value="draft"     {{ old('status', 'draft') === 'draft'     ? 'selected' : '' }}>
                                    📝 Draft (not visible on site)
                                </option>
                                <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>
                                    ✅ Published (visible on site)
                                </option>
                            </select>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary radius-8 flex-grow-1">
                                <iconify-icon icon="mingcute:save-line" class="me-1"></iconify-icon>
                                Save Post
                            </button>
                            <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline-secondary radius-8">
                                Cancel
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Thumbnail --}}
                <div class="card p-0 radius-12 mb-24">
                    <div class="card-header border-bottom bg-base py-16 px-24">
                        <h6 class="fw-semibold mb-0">Thumbnail Image</h6>
                    </div>
                    <div class="card-body p-24">
                        <div id="thumb-preview-wrap" class="mb-16 d-none">
                            <img id="thumb-preview" src="" alt="Preview"
                                 class="w-100 radius-8 object-fit-cover" style="height:180px; object-fit:cover;">
                        </div>
                        <label class="form-label fw-medium">Upload Image</label>
                        <input type="file" name="thumbnail" id="thumbnail-input"
                               accept="image/jpeg,image/png,image/webp"
                               class="form-control radius-8 @error('thumbnail') is-invalid @enderror">
                        <p class="text-secondary-light text-xs mt-8 mb-0">JPG, PNG, WEBP — max 2MB</p>
                        @error('thumbnail')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Category --}}
                <div class="card p-0 radius-12">
                    <div class="card-header border-bottom bg-base py-16 px-24">
                        <h6 class="fw-semibold mb-0">Category</h6>
                    </div>
                    <div class="card-body p-24">
                        <input type="text" name="category" class="form-control radius-8"
                               placeholder="e.g. Business Strategy, HR Tips..."
                               value="{{ old('category') }}"
                               list="category-suggestions">
                        <datalist id="category-suggestions">
                            @foreach(\App\Models\Blog::distinct()->pluck('category')->filter() as $cat)
                                <option value="{{ $cat }}">
                            @endforeach
                        </datalist>
                        <p class="text-secondary-light text-xs mt-8 mb-0">Type or select an existing category.</p>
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
/* Fix Quill toolbar z-index in admin panel */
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
#quill-editor .ql-editor p { margin-bottom: 10px; }
.ql-snow .ql-tooltip { z-index: 9999 !important; }
.ql-snow .ql-picker-options { z-index: 9999 !important; }

/* Make toolbar buttons clearly visible */
.ql-snow .ql-stroke { stroke: #444; }
.ql-snow .ql-fill  { fill: #444; }
.ql-snow.ql-toolbar button:hover .ql-stroke,
.ql-snow.ql-toolbar button.ql-active .ql-stroke { stroke: #0d6efd; }
.ql-snow.ql-toolbar button:hover .ql-fill,
.ql-snow.ql-toolbar button.ql-active .ql-fill   { fill: #0d6efd; }
.ql-snow.ql-toolbar button.ql-active            { background: rgba(13,110,253,0.08); border-radius: 4px; }
</style>
@endpush

@push('scripts')
<script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ── Initialize Quill ──────────────────────────────────────────
    var quill = new Quill('#quill-editor', {
        theme: 'snow',
        modules: {
            toolbar: '#quill-toolbar'   // point to our custom toolbar
        },
        placeholder: 'Write your blog content here...'
    });

    // If there is old content (after validation fail), load it back
    var existingContent = document.getElementById('content-input').value;
    if (existingContent && existingContent.trim() !== '') {
        quill.root.innerHTML = existingContent;
    }

    // ── Sync Quill → hidden textarea on submit ────────────────────
    document.getElementById('blog-form').addEventListener('submit', function (e) {
        var content = quill.root.innerHTML;

        // Prevent submitting empty editor (Quill outputs <p><br></p> when empty)
        if (quill.getText().trim().length === 0) {
            e.preventDefault();
            alert('Blog content cannot be empty.');
            return;
        }

        document.getElementById('content-input').value = content;
    });

    // ── Thumbnail preview ─────────────────────────────────────────
    document.getElementById('thumbnail-input').addEventListener('change', function (e) {
        var file = e.target.files[0];
        if (!file) return;

        var reader = new FileReader();
        reader.onload = function (ev) {
            var preview = document.getElementById('thumb-preview');
            var wrap    = document.getElementById('thumb-preview-wrap');
            preview.src = ev.target.result;
            wrap.classList.remove('d-none');
        };
        reader.readAsDataURL(file);
    });

    // ── Auto-fill meta title from post title ──────────────────────
    document.getElementById('blog-title').addEventListener('input', function () {
        var metaTitle = document.querySelector('input[name="meta_title"]');
        if (metaTitle && metaTitle.value.trim() === '') {
            metaTitle.placeholder = this.value || 'Defaults to post title if empty';
        }
    });

});
</script>
@endpush