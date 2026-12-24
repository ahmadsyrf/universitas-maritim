<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\MaritimeCourseController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// Public Portal Routes
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/profil', [PublicController::class, 'profile'])->name('profile');

Route::get('/program-studi', [PublicController::class, 'studyPrograms'])->name('study-programs.index');
Route::get('/program-studi/{slug}', [PublicController::class, 'studyProgramShow'])->name('study-programs.show');

// Modul Khusus Project #13: Pelatihan Bahari & Jadwal Kapal Latih
Route::get('/pelatihan-bahari', [PublicController::class, 'maritimeCourses'])->name('maritime-courses.index');
Route::get('/pelatihan-bahari/{slug}', [PublicController::class, 'maritimeCourseShow'])->name('maritime-courses.show');

Route::get('/berita', [PublicController::class, 'posts'])->name('posts.index');
Route::get('/berita/{slug}', [PublicController::class, 'postShow'])->name('posts.show');

Route::get('/pengumuman', [PublicController::class, 'announcements'])->name('announcements.index');
Route::get('/pengumuman/{slug}', [PublicController::class, 'announcementShow'])->name('announcements.show');

Route::get('/fasilitas', [PublicController::class, 'facilities'])->name('facilities.index');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Admin & Editor CMS Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin,editor'])->group(function () {
    Route::get('/', fn () => redirect()->route('admin.dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('maritime-courses', MaritimeCourseController::class)->except(['show']);
    Route::resource('posts', PostController::class)->except(['show']);
    Route::resource('announcements', AnnouncementController::class)->except(['show']);

    // Admin-Only Modules (Editor receives HTTP 403 Forbidden)
    Route::middleware('role:admin')->group(function () {
        Route::resource('study-programs', StudyProgramController::class)->except(['show']);
        Route::resource('facilities', FacilityController::class)->except(['show']);
        Route::resource('users', UserController::class)->except(['show']);
    });
});
