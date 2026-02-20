<?php

namespace App\Http\Controllers;


use App\Http\Requests\BlogRequest;
use App\Models\Blog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = Blog::with('author')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $query->where('title', 'LIKE', '%' . $request->search . '%');
        }

        $blogs = $query->paginate(10);
        return view('admin.blogs.index', compact('blogs'));
    }

    public function create()
    {
        return view('admin.blogs.create');
    }

    public function store(BlogRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id']      = Auth::id();
        $data['slug']         = Blog::generateSlug($data['title']);
        $data['published_at'] = $data['status'] === 'published' ? now() : null;

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('blogs', 'public');
        }

        Blog::create($data);

        return redirect()->route('admin.blogs.index')
                         ->with('success', 'Blog post created successfully!');
    }

    public function edit(Blog $blog)
    {
        return view('admin.blogs.edit', compact('blog'));
    }

    public function update(BlogRequest $request, Blog $blog): RedirectResponse
    {
        $data = $request->validated();
        $data['slug']         = $blog->title !== $data['title']
                                    ? Blog::generateSlug($data['title'])
                                    : $blog->slug;
        $data['published_at'] = $data['status'] === 'published'
                                    ? ($blog->published_at ?? now())
                                    : null;

        if ($request->hasFile('thumbnail')) {
            if ($blog->thumbnail) Storage::disk('public')->delete($blog->thumbnail);
            $data['thumbnail'] = $request->file('thumbnail')->store('blogs', 'public');
        }

        $blog->update($data);

        return redirect()->route('admin.blogs.index')
                         ->with('success', 'Blog post updated successfully!');
    }

    public function destroy(Blog $blog): RedirectResponse
    {
        if ($blog->thumbnail) Storage::disk('public')->delete($blog->thumbnail);
        $blog->delete();

        return redirect()->route('admin.blogs.index')
                         ->with('success', 'Blog post deleted.');
    }

    // ─── PUBLIC (WEBSITE) METHODS ────────────────────────────────────

    public function publicIndex(Request $request)
    {
        $query = Blog::published()->with('author')->latest('published_at');

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('search')) {
            $query->where('title', 'LIKE', '%' . $request->search . '%');
        }

        $blogs      = $query->paginate(9);
        $categories = Blog::published()->distinct()->pluck('category')->filter();
        $featured   = Blog::published()->latest('published_at')->first();

        return view('frontend.blog', compact('blogs', 'categories', 'featured'));
    }

    // app/Http/Controllers/BlogController.php

public function publicShow(string $slug)
{
    $blog = Blog::published()->where('slug', $slug)->firstOrFail();

    $related = Blog::published()
                   ->where('id', '!=', $blog->id)
                   ->where('category', $blog->category)
                   ->latest('published_at')
                   ->take(3)
                   ->get();

    // Previous post (older)
    $prev = Blog::published()
                ->where('published_at', '<', $blog->published_at)
                ->latest('published_at')
                ->first();

    // Next post (newer)
    $next = Blog::published()
                ->where('published_at', '>', $blog->published_at)
                ->oldest('published_at')
                ->first();

    return view('frontend.blog-details', compact('blog', 'related', 'prev', 'next'));
}
}
