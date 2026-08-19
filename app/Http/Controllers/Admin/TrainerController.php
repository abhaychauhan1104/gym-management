<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Trainer;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TrainerController extends Controller
{
    public function index()
    {
        $trainers = Trainer::orderBy('sort_order')->paginate(10);
        return view('admin.trainers.index', compact('trainers'));
    }

    public function create()
    {
        return view('admin.trainers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100',
            'designation' => 'required|string|max:100',
            'bio'         => 'nullable|string',
            'facebook'    => 'nullable|url|max:255',
            'instagram'   => 'nullable|url|max:255',
            'twitter'     => 'nullable|url|max:255',
            'experience'  => 'nullable|string|max:50',
            'photo'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active'   => 'boolean',
            'sort_order'  => 'integer',
        ]);

        $validated['slug'] = Str::slug($request->name) . '-' . time();

        if ($request->hasFile('photo')) {
            $validated['photo'] = $this->uploadFile($request->file('photo'), 'trainers');
        }

        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        Trainer::create($validated);

        return redirect()->route('admin.trainers.index')->with('success', 'Trainer added successfully!');
    }

    public function edit(Trainer $trainer)
    {
        return view('admin.trainers.edit', compact('trainer'));
    }

    public function update(Request $request, Trainer $trainer)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100',
            'designation' => 'required|string|max:100',
            'bio'         => 'nullable|string',
            'facebook'    => 'nullable|url|max:255',
            'instagram'   => 'nullable|url|max:255',
            'twitter'     => 'nullable|url|max:255',
            'experience'  => 'nullable|string|max:50',
            'photo'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active'   => 'boolean',
            'sort_order'  => 'integer',
        ]);

        if ($request->hasFile('photo')) {
            // Delete old photo
            if ($trainer->photo) {
                @unlink(public_path('uploads/trainers/' . $trainer->photo));
            }
            $validated['photo'] = $this->uploadFile($request->file('photo'), 'trainers');
        }

        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        $trainer->update($validated);

        return redirect()->route('admin.trainers.index')->with('success', 'Trainer updated successfully!');
    }

    public function destroy(Trainer $trainer)
    {
        if ($trainer->photo) {
            @unlink(public_path('uploads/trainers/' . $trainer->photo));
        }
        $trainer->delete();
        return redirect()->route('admin.trainers.index')->with('success', 'Trainer deleted successfully!');
    }

    private function uploadFile($file, string $folder): string
    {
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/' . $folder), $filename);
        return $filename;
    }
}
