<?php

namespace App\Console\Commands;

use App\Models\Facility;
use App\Models\MaritimeCourse;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Services\MediaStorageService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class SyncMediaToSupabase extends Command
{
    protected $signature = 'media:sync-supabase';

    protected $description = 'Unggah aset media portal ke Supabase Storage dan perbarui URL gambar pada database PostgreSQL';

    public function handle(MediaStorageService $storage): int
    {
        $imagesDir = public_path('images');
        if (! File::isDirectory($imagesDir)) {
            $this->error('Folder public/images tidak ditemukan.');
            return self::FAILURE;
        }

        $urlMap = [];
        foreach (File::files($imagesDir) as $file) {
            $filename = $file->getFilename();
            $ext = strtolower($file->getExtension());
            $mime = match ($ext) {
                'svg' => 'image/svg+xml',
                'png' => 'image/png',
                'webp' => 'image/webp',
                default => 'image/jpeg',
            };

            $publicUrl = $storage->uploadRawContent(
                File::get($file->getRealPath()),
                "seed/{$filename}",
                $mime
            );

            $urlMap["/images/{$filename}"] = $publicUrl;
            $this->info("Uploaded: {$filename} -> {$publicUrl}");
        }

        foreach (MaritimeCourse::all() as $course) {
            if (isset($urlMap[$course->image])) {
                $course->update(['image' => $urlMap[$course->image]]);
            }
        }

        foreach (Post::all() as $post) {
            if (isset($urlMap[$post->thumbnail])) {
                $post->update(['thumbnail' => $urlMap[$post->thumbnail]]);
            }
        }

        foreach (StudyProgram::all() as $program) {
            if (isset($urlMap[$program->image])) {
                $program->update(['image' => $urlMap[$program->image]]);
            }
        }

        foreach (Facility::all() as $facility) {
            if (isset($urlMap[$facility->image])) {
                $facility->update(['image' => $urlMap[$facility->image]]);
            }
        }

        $this->info('Seluruh URL media database berhasil disinkronkan ke Supabase Storage.');

        return self::SUCCESS;
    }
}
