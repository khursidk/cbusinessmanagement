{{-- Shared form partial used by both create and edit --}}
@php $isEdit = isset($blog); @endphp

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
                    <input type="text" name="title" class="form-control radius-8 @error('title') is-invalid @enderror"
                           placeholder="Enter blog title..." value="{{ old('title', $blog->title ?? '') }}">
                    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-20">
                    <label class="form-label fw-medium">Excerpt</label>
                    <textarea name="excerpt" rows="3" class="form-control radius-8 @error('excerpt') is-invalid @enderror"
                              placeholder="Short description (shown in blog listing)...">{{ old('excerpt', $blog->excerpt ?? '') }}</textarea>
                    @error('excerpt') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-0">
                    <label class="form-label fw-medium">Content <span class="text-danger">*</span></label>
                    <textarea id="blog-editor" name="content" class="@error('content') is-invalid @enderror"
                              style="min-height:400px;">{{ old('content', $blog->content ?? '') }}</textarea>
                    @error('content') <div class="text-danger text-sm mt-1">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        {{-- SEO --}}
        <div class="card p-0 radius-12">
            <div class="card-header border-bottom bg-base py-16 px-24">
                <h6 class="fw-semibold mb-0">SEO Settings</h6>
            </div>
            <div class="card-body p-24">
                <div class="mb-20">
                    <label class="form-label fw-medium">Meta Title</label>
                    <input type="text" name="meta_title" class="form-control radius-8"
                           placeholder="SEO title (defaults to post title if empty)"
                           value="{{ old('meta_title', $blog->meta_title ?? '') }}">
                </div>
                <div class="mb-0">
                    <label class="form-label fw-medium">Meta Description</label>
                    <textarea name="meta_description" rows="3" class="form-control radius-8"
                              placeholder="SEO description (160 chars recommended)...">{{ old('meta_description', $blog->meta_description ?? '') }}</textarea>
                </div>
            </div>
        </div>
    </div>

    {{-- Right: Sidebar Options --}}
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
                        <option value="draft"     {{ old('status', $blog->status ?? 'draft') === 'draft'     ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ old('status', $blog->status ?? 'draft') === 'published' ? 'selected' : '' }}>Published</option>
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary radius-8 flex-grow-1">
                        <iconify-icon icon="mingcute:save-line" class="me-1"></iconify-icon>
                        {{ $isEdit ? 'Update Post' : 'Save Post' }}
                    </button>
                    <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline-secondary radius-8">Cancel</a>
                </div>
            </div>
        </div>

        {{-- Thumbnail --}}
        <div class="card p-0 radius-12 mb-24">
            <div class="card-header border-bottom bg-base py-16 px-24">
                <h6 class="fw-semibold mb-0">Thumbnail Image</h6>
            </div>
            <div class="card-body p-24">
                @if($isEdit && $blog->thumbnail)
                    <img src="{{ $blog->thumbnail_url }}" alt="Current thumbnail"
                         class="w-100 radius-8 mb-16 object-fit-cover" style="height:160px;" id="thumb-preview">
                @else
                    <img src="" alt="Preview" class="w-100 radius-8 mb-16 d-none object-fit-cover"
                         style="height:160px;" id="thumb-preview">
                @endif
                <input type="file" name="thumbnail" id="thumbnail-input" accept="image/*"
                       class="form-control radius-8 @error('thumbnail') is-invalid @enderror">
                <p class="text-secondary-light text-xs mt-8 mb-0">JPG, PNG, WEBP — max 2MB</p>
                @error('thumbnail') <div class="invalid-feedback">{{ $message }}</div> @enderror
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
                       value="{{ old('category', $blog->category ?? '') }}"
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