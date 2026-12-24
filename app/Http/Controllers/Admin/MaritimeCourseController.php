<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MaritimeCourse;
use App\Services\MediaStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MaritimeCourseController extends Controller
{
    public function index(Request $request): View
    {
        $courses = MaritimeCourse::query()
            ->when($request->filled('type'), fn ($q) => $q->where('course_type', $request->string('type')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%' . $request->string('q') . '%';
                $q->where(fn ($sub) => $sub
                    ->where('title', 'like', $term)
                    ->orWhere('vessel_name', 'like', $term)
                    ->orWhere('route_or_location', 'like', $term));
            })
            ->latest('start_date')
            ->paginate(10)
            ->withQueryString();

        $summary = [
            'total' => MaritimeCourse::count(),
            'open' => MaritimeCourse::where('status', 'open')->count(),
            'vessels_active' => MaritimeCourse::where('course_type', 'kapal_latih')->whereIn('status', ['open', 'ongoing', 'upcoming'])->count(),
            'quota_total' => (int) MaritimeCourse::sum('quota'),
        ];

        return view('admin.maritime-courses.index', compact('courses', 'summary'));
    }

    public function create(): View
    {
        $course = new MaritimeCourse([
            'course_type' => 'kapal_latih',
            'status' => 'open',
            'quota' => 30,
            'registered_count' => 0,
            'fee' => 0,
            'is_published' => true,
        ]);

        return view('admin.maritime-courses.form', compact('course'));
    }

    public function store(Request $request, MediaStorageService $storage): RedirectResponse
    {
        $validated = $this->validateData($request);

        if ($request->hasFile('image_file')) {
            $validated['image'] = $storage->upload($request->file('image_file'), 'maritime-courses');
        }

        $validated['is_published'] = $request->boolean('is_published', true);

        MaritimeCourse::create($validated);

        return redirect()
            ->route('admin.maritime-courses.index')
            ->with('success', 'Data Pelatihan Bahari / Jadwal Kapal Latih berhasil ditambahkan.');
    }

    public function edit(MaritimeCourse $maritime_course): View
    {
        return view('admin.maritime-courses.form', ['course' => $maritime_course]);
    }

    public function update(Request $request, MaritimeCourse $maritime_course, MediaStorageService $storage): RedirectResponse
    {
        $validated = $this->validateData($request, $maritime_course->id);

        if ($request->hasFile('image_file')) {
            $validated['image'] = $storage->upload($request->file('image_file'), 'maritime-courses');
        }

        $validated['is_published'] = $request->boolean('is_published');

        $maritime_course->update($validated);

        return redirect()
            ->route('admin.maritime-courses.index')
            ->with('success', 'Data Pelatihan Bahari / Jadwal Kapal Latih berhasil diperbarui.');
    }

    public function destroy(MaritimeCourse $maritime_course): RedirectResponse
    {
        $maritime_course->delete();

        return redirect()
            ->route('admin.maritime-courses.index')
            ->with('success', 'Data Pelatihan Bahari / Jadwal Kapal Latih berhasil dihapus.');
    }

    protected function validateData(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('maritime_courses', 'slug')->ignore($ignoreId),
            ],
            'course_type' => ['required', Rule::in(['pelatihan_bahari', 'kapal_latih', 'sertifikasi'])],
            'vessel_name' => ['nullable', 'string', 'max:255'],
            'route_or_location' => ['required', 'string', 'max:255'],
            'instructor_or_captain' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'quota' => ['required', 'integer', 'min:1', 'max:1000'],
            'registered_count' => ['nullable', 'integer', 'min:0', 'lte:quota'],
            'fee' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(['upcoming', 'open', 'ongoing', 'completed'])],
            'description' => ['required', 'string', 'min:10'],
            'requirements' => ['nullable', 'string'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }
}
