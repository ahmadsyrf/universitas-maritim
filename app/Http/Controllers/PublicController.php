<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\MaritimeCourse;
use App\Models\Post;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $urgentAnnouncement = Announcement::query()
            ->where('is_active', true)
            ->orderByRaw("CASE priority WHEN 'mendesak' THEN 1 WHEN 'penting' THEN 2 ELSE 3 END")
            ->latest('published_at')
            ->first();

        $featuredCourses = MaritimeCourse::query()
            ->where('is_published', true)
            ->orderByRaw("CASE status WHEN 'open' THEN 1 WHEN 'ongoing' THEN 2 WHEN 'upcoming' THEN 3 ELSE 4 END")
            ->orderBy('start_date')
            ->take(6)
            ->get();

        $studyPrograms = StudyProgram::query()
            ->where('is_active', true)
            ->orderBy('degree_level')
            ->take(5)
            ->get();

        $latestPosts = Post::query()
            ->where('is_published', true)
            ->latest('published_at')
            ->take(3)
            ->get();

        $announcements = Announcement::query()
            ->where('is_active', true)
            ->orderByRaw("CASE priority WHEN 'mendesak' THEN 1 WHEN 'penting' THEN 2 ELSE 3 END")
            ->latest('published_at')
            ->take(4)
            ->get();

        $facilities = Facility::query()
            ->where('is_featured', true)
            ->take(4)
            ->get();

        $stats = [
            'programs' => StudyProgram::where('is_active', true)->count(),
            'courses' => MaritimeCourse::where('is_published', true)->count(),
            'vessels' => 2,
            'facilities' => Facility::count(),
        ];

        return view('public.home', compact(
            'urgentAnnouncement',
            'featuredCourses',
            'studyPrograms',
            'latestPosts',
            'announcements',
            'facilities',
            'stats'
        ));
    }

    public function profile(): View
    {
        $facilities = Facility::query()->where('is_featured', true)->take(4)->get();
        $studyProgramsCount = StudyProgram::where('is_active', true)->count();

        return view('public.profile', compact('facilities', 'studyProgramsCount'));
    }

    public function studyPrograms(Request $request): View
    {
        $programs = StudyProgram::query()
            ->where('is_active', true)
            ->when($request->filled('degree'), fn ($q) => $q->where('degree_level', $request->string('degree')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%' . $request->string('q') . '%';
                $q->where(fn ($sub) => $sub->where('name', 'like', $term)->orWhere('description', 'like', $term));
            })
            ->orderBy('degree_level')
            ->orderBy('name')
            ->paginate(6)
            ->withQueryString();

        return view('public.study-programs.index', compact('programs'));
    }

    public function studyProgramShow(string $slug): View
    {
        $program = StudyProgram::query()
            ->where('is_active', true)
            ->where('slug', $slug)
            ->firstOrFail();

        $otherPrograms = StudyProgram::query()
            ->where('is_active', true)
            ->whereKeyNot($program->id)
            ->take(3)
            ->get();

        return view('public.study-programs.show', compact('program', 'otherPrograms'));
    }

    public function maritimeCourses(Request $request): View
    {
        $courses = MaritimeCourse::query()
            ->where('is_published', true)
            ->when($request->filled('type'), fn ($q) => $q->where('course_type', $request->string('type')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%' . $request->string('q') . '%';
                $q->where(fn ($sub) => $sub
                    ->where('title', 'like', $term)
                    ->orWhere('vessel_name', 'like', $term)
                    ->orWhere('route_or_location', 'like', $term));
            })
            ->orderByRaw("CASE status WHEN 'open' THEN 1 WHEN 'ongoing' THEN 2 WHEN 'upcoming' THEN 3 ELSE 4 END")
            ->orderBy('start_date')
            ->paginate(6)
            ->withQueryString();

        return view('public.maritime-courses.index', compact('courses'));
    }

    public function maritimeCourseShow(string $slug): View
    {
        $course = MaritimeCourse::query()
            ->where('is_published', true)
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedCourses = MaritimeCourse::query()
            ->where('is_published', true)
            ->whereKeyNot($course->id)
            ->latest('start_date')
            ->take(3)
            ->get();

        return view('public.maritime-courses.show', compact('course', 'relatedCourses'));
    }

    public function posts(Request $request): View
    {
        $posts = Post::query()
            ->with('author')
            ->where('is_published', true)
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->string('category')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%' . $request->string('q') . '%';
                $q->where(fn ($sub) => $sub->where('title', 'like', $term)->orWhere('excerpt', 'like', $term));
            })
            ->latest('published_at')
            ->paginate(6)
            ->withQueryString();

        return view('public.posts.index', compact('posts'));
    }

    public function postShow(string $slug): View
    {
        $post = Post::query()
            ->with('author')
            ->where('is_published', true)
            ->where('slug', $slug)
            ->firstOrFail();

        $recentPosts = Post::query()
            ->where('is_published', true)
            ->whereKeyNot($post->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('public.posts.show', compact('post', 'recentPosts'));
    }

    public function announcements(Request $request): View
    {
        $announcements = Announcement::query()
            ->with('author')
            ->where('is_active', true)
            ->when($request->filled('priority'), fn ($q) => $q->where('priority', $request->string('priority')))
            ->orderByRaw("CASE priority WHEN 'mendesak' THEN 1 WHEN 'penting' THEN 2 ELSE 3 END")
            ->latest('published_at')
            ->paginate(6)
            ->withQueryString();

        return view('public.announcements.index', compact('announcements'));
    }

    public function announcementShow(string $slug): View
    {
        $announcement = Announcement::query()
            ->with('author')
            ->where('is_active', true)
            ->where('slug', $slug)
            ->firstOrFail();

        return view('public.announcements.show', compact('announcement'));
    }

    public function facilities(): View
    {
        $facilities = Facility::query()
            ->orderByDesc('is_featured')
            ->orderBy('name')
            ->paginate(6);

        return view('public.facilities', compact('facilities'));
    }
}
