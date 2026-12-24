<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use App\Services\MediaStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(): View
    {
        $programs = StudyProgram::orderBy('degree_level')->orderBy('name')->paginate(10);

        return view('admin.study-programs.index', compact('programs'));
    }

    public function create(): View
    {
        $program = new StudyProgram([
            'degree_level' => 'S1',
            'accreditation' => 'Unggul',
            'is_active' => true,
        ]);

        return view('admin.study-programs.form', compact('program'));
    }

    public function store(Request $request, MediaStorageService $storage): RedirectResponse
    {
        $validated = $this->validateData($request);

        if ($request->hasFile('image_file')) {
            $validated['image'] = $storage->upload($request->file('image_file'), 'study-programs');
        }

        $validated['is_active'] = $request->boolean('is_active', true);

        StudyProgram::create($validated);

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $study_program): View
    {
        return view('admin.study-programs.form', ['program' => $study_program]);
    }

    public function update(Request $request, StudyProgram $study_program, MediaStorageService $storage): RedirectResponse
    {
        $validated = $this->validateData($request, $study_program->id);

        if ($request->hasFile('image_file')) {
            $validated['image'] = $storage->upload($request->file('image_file'), 'study-programs');
        }

        $validated['is_active'] = $request->boolean('is_active');

        $study_program->update($validated);

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $study_program): RedirectResponse
    {
        $study_program->delete();

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi berhasil dihapus.');
    }

    protected function validateData(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('study_programs', 'slug')->ignore($ignoreId)],
            'code' => ['required', 'string', 'max:20', Rule::unique('study_programs', 'code')->ignore($ignoreId)],
            'degree_level' => ['required', Rule::in(['D3', 'D4', 'S1', 'S2'])],
            'accreditation' => ['required', 'string', 'max:30'],
            'head_of_program' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:10'],
            'career_prospects' => ['nullable', 'string'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }
}
