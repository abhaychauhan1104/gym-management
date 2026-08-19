<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::orderBy('sort_order')->paginate(10);
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create()
    {
        return view('admin.testimonials.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100',
            'designation' => 'nullable|string|max:100',
            'message'     => 'required|string',
            'rating'      => 'required|integer|min:1|max:5',
            'photo'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active'   => 'boolean',
            'sort_order'  => 'integer',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $this->uploadFile($request->file('photo'), 'testimonials');
        }

        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        Testimonial::create($validated);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial added successfully!');
    }

    public function edit(Testimonial $testimonial)
    {
        return view('admin.testimonials.edit', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100',
            'designation' => 'nullable|string|max:100',
            'message'     => 'required|string',
            'rating'      => 'required|integer|min:1|max:5',
            'photo'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active'   => 'boolean',
            'sort_order'  => 'integer',
        ]);

        if ($request->hasFile('photo')) {
            if ($testimonial->photo) {
                @unlink(public_path('uploads/testimonials/' . $testimonial->photo));
            }
            $validated['photo'] = $this->uploadFile($request->file('photo'), 'testimonials');
        }

        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        $testimonial->update($validated);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial updated successfully!');
    }

    public function destroy(Testimonial $testimonial)
    {
        if ($testimonial->photo) {
            @unlink(public_path('uploads/testimonials/' . $testimonial->photo));
        }
        $testimonial->delete();
        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial deleted successfully!');
    }

    private function uploadFile($file, string $folder): string
    {
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/' . $folder), $filename);
        return $filename;
    }
}
