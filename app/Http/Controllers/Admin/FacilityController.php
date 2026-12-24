<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Services\MediaStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(): View
    {
        $facilities = Facility::latest()->paginate(10);

        return view('admin.facilities.index', compact('facilities'));
    }

    public function create(): View
    {
        $facility = new Facility(['category' => 'simulator', 'is_featured' => true]);

        return view('admin.facilities.form', compact('facility'));
    }

    public function store(Request $request, MediaStorageService $storage): RedirectResponse
    {
        $validated = $this->validateData($request);

        if ($request->hasFile('image_file')) {
            $validated['image'] = $storage->upload($request->file('image_file'), 'facilities');
        }

        $validated['is_featured'] = $request->boolean('is_featured', true);

        Facility::create($validated);

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas kampus berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.form', compact('facility'));
    }

    public function update(Request $request, Facility $facility, MediaStorageService $storage): RedirectResponse
    {
        $validated = $this->validateData($request, $facility->id);

        if ($request->hasFile('image_file')) {
            $validated['image'] = $storage->upload($request->file('image_file'), 'facilities');
        }

        $validated['is_featured'] = $request->boolean('is_featured');

        $facility->update($validated);

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas kampus berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $facility->delete();

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas kampus berhasil dihapus.');
    }

    protected function validateData(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('facilities', 'slug')->ignore($ignoreId)],
            'category' => ['required', Rule::in(['simulator', 'kapal_latih', 'laboratorium', 'kampus'])],
            'location' => ['required', 'string', 'max:255'],
            'capacity' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string', 'min:10'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }
}
