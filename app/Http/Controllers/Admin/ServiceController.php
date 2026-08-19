<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('sort_order')->paginate(10);
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'              => 'required|string|max:100',
            'icon'              => 'nullable|string|max:100',
            'short_description' => 'nullable|string|max:255',
            'description'       => 'nullable|string',
            'image'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active'         => 'boolean',
            'sort_order'        => 'integer',
        ]);

        $validated['slug'] = Str::slug($request->name) . '-' . time();

        if ($request->hasFile('image')) {
            $validated['image'] = $this->uploadFile($request->file('image'), 'services');
        }

        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        Service::create($validated);

        return redirect()->route('admin.services.index')->with('success', 'Service added successfully!');
    }

    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'name'              => 'required|string|max:100',
            'icon'              => 'nullable|string|max:100',
            'short_description' => 'nullable|string|max:255',
            'description'       => 'nullable|string',
            'image'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active'         => 'boolean',
            'sort_order'        => 'integer',
        ]);

        if ($request->hasFile('image')) {
            if ($service->image) {
                @unlink(public_path('uploads/services/' . $service->image));
            }
            $validated['image'] = $this->uploadFile($request->file('image'), 'services');
        }

        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        $service->update($validated);

        return redirect()->route('admin.services.index')->with('success', 'Service updated successfully!');
    }

    public function destroy(Service $service)
    {
        if ($service->image) {
            @unlink(public_path('uploads/services/' . $service->image));
        }
        $service->delete();
        return redirect()->route('admin.services.index')->with('success', 'Service deleted successfully!');
    }

    private function uploadFile($file, string $folder): string
    {
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/' . $folder), $filename);
        return $filename;
    }
}
