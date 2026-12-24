<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\MaritimeCourse;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $metrics = [
            'courses_total' => MaritimeCourse::count(),
            'courses_open' => MaritimeCourse::where('status', 'open')->count(),
            'posts_total' => Post::count(),
            'announcements_total' => Announcement::count(),
            'programs_total' => StudyProgram::count(),
            'facilities_total' => Facility::count(),
            'users_total' => User::count(),
        ];

        $recentCourses = MaritimeCourse::latest()->take(5)->get();
        $recentPosts = Post::with('author')->latest()->take(5)->get();

        return view('admin.dashboard', compact('metrics', 'recentCourses', 'recentPosts'));
    }
}
