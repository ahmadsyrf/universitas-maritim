<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Services\MediaStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $posts = Post::query()
            ->with('author')
            ->when($request->filled('q'), fn ($q) => $q->where('title', 'like', '%' . $request->string('q') . '%'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.posts.index', compact('posts'));
    }

    public function create(): View
    {
        $post = new Post(['category' => 'kemaritiman', 'is_published' => true]);

        return view('admin.posts.form', compact('post'));
    }

    public function store(Request $request, MediaStorageService $storage): RedirectResponse
    {
        $validated = $this->validateData($request);

        if ($request->hasFile('thumbnail_file')) {
            $validated['thumbnail'] = $storage->upload($request->file('thumbnail_file'), 'posts');
        }

        $validated['user_id'] = $request->user()->id;
        $validated['is_published'] = $request->boolean('is_published', true);
        $validated['published_at'] = $validated['is_published'] ? now() : null;

        Post::create($validated);

        return redirect()->route('admin.posts.index')->with('success', 'Berita kampus berhasil ditambahkan.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.form', compact('post'));
    }

    public function update(Request $request, Post $post, MediaStorageService $storage): RedirectResponse
    {
        $validated = $this->validateData($request, $post->id);

        if ($request->hasFile('thumbnail_file')) {
            $validated['thumbnail'] = $storage->upload($request->file('thumbnail_file'), 'posts');
        }

        $validated['is_published'] = $request->boolean('is_published');
        if ($validated['is_published'] && ! $post->published_at) {
            $validated['published_at'] = now();
        }

        $post->update($validated);

        return redirect()->route('admin.posts.index')->with('success', 'Berita kampus berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return redirect()->route('admin.posts.index')->with('success', 'Berita kampus berhasil dihapus.');
    }

    protected function validateData(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('posts', 'slug')->ignore($ignoreId)],
            'category' => ['required', Rule::in(['kemaritiman', 'akademik', 'riset', 'kemahasiswaan'])],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string', 'min:10'],
            'thumbnail_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }
}
