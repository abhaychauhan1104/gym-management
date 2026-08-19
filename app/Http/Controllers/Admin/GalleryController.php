<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::orderBy('sort_order')->paginate(12);
        return view('admin.gallery.index', compact('galleries'));
    }

    public function create()
    {
        return view('admin.gallery.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'      => 'nullable|string|max:150',
            'image'      => 'required|image|mimes:jpg,jpeg,png,webp|max:3072',
            'category'   => 'nullable|string|max:50',
            'is_active'  => 'boolean',
            'sort_order' => 'integer',
        ]);

        $validated['image']     = $this->uploadFile($request->file('image'), 'gallery');
        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        Gallery::create($validated);

        return redirect()->route('admin.gallery.index')->with('success', 'Image added to gallery successfully!');
    }

    public function edit(Gallery $gallery)
    {
        return view('admin.gallery.edit', compact('gallery'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $validated = $request->validate([
            'title'      => 'nullable|string|max:150',
            'image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'category'   => 'nullable|string|max:50',
            'is_active'  => 'boolean',
            'sort_order' => 'integer',
        ]);

        if ($request->hasFile('image')) {
            if ($gallery->image) {
                @unlink(public_path('uploads/gallery/' . $gallery->image));
            }
            $validated['image'] = $this->uploadFile($request->file('image'), 'gallery');
        }

        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        $gallery->update($validated);

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery image updated successfully!');
    }

    public function destroy(Gallery $gallery)
    {
        if ($gallery->image) {
            @unlink(public_path('uploads/gallery/' . $gallery->image));
        }
        $gallery->delete();
        return redirect()->route('admin.gallery.index')->with('success', 'Gallery image deleted successfully!');
    }

    private function uploadFile($file, string $folder): string
    {
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/' . $folder), $filename);
        return $filename;
    }
}
