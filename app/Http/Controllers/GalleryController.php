<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gallery;
 use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
class GalleryController extends Controller
{
     

    /**
     * Display a listing of gallery images.
     */
    public function index()
    {
        $galleries = Gallery::latest()->paginate(12);
        return view('galleries.index', compact('galleries'));
    }

    /**
     * Show the form for creating a new gallery image.
     */
    public function create()
    {
        return view('galleries.create');
    }

    /**
     * Store a newly created gallery image in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120', // 5MB max
            'description' => 'nullable|string',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('gallery', 'public');
            
            // Create gallery record
            Gallery::create([
                'title' => $request->title,
                'image_path' => $imagePath,
                'description' => $request->description,
                'user_id' => Auth::id(),
            ]);
        }

        return redirect()->route('galleries.index')
            ->with('success', 'Image uploaded successfully.');
    }

    /**
     * Display the specified gallery image.
     */
    public function show(Gallery $gallery)
    {
        return view('galleries.show', compact('gallery'));
    }

    /**
     * Remove the specified gallery image from storage.
     */
    public function destroy(Gallery $gallery)
    {
        // Delete the image file from storage
        if (Storage::disk('public')->exists($gallery->image_path)) {
            Storage::disk('public')->delete($gallery->image_path);
        }

        // Delete the database record
        $gallery->delete();

        return redirect()->route('galleries.index')
            ->with('success', 'Image deleted successfully.');
    }
}
