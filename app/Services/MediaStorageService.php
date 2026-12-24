<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class MediaStorageService
{
    public function upload(UploadedFile $file, string $folder = 'uploads'): string
    {
        $driver = config('services.supabase.storage_enabled') ? 'supabase' : 'public';

        if ($driver === 'supabase') {
            return $this->uploadToSupabase($file, $folder);
        }

        return $file->store($folder, 'public');
    }

    public function uploadRawContent(string $binaryContent, string $targetPath, string $mimeType = 'image/png'): string
    {
        $supabaseUrl = rtrim((string) config('services.supabase.url'), '/');
        $apiKey = (string) config('services.supabase.api_key');
        $uploadToken = (string) config('services.supabase.upload_token');
        $bucket = (string) config('services.supabase.bucket', 'portal-media');

        if ($supabaseUrl === '' || $apiKey === '') {
            Storage::disk('public')->put($targetPath, $binaryContent);
            return $targetPath;
        }

        $cleanPath = ltrim($targetPath, '/');
        $endpoint = "{$supabaseUrl}/storage/v1/object/{$bucket}/{$cleanPath}";

        $headers = [
            'Authorization' => "Bearer {$apiKey}",
            'apikey' => $apiKey,
            'x-upsert' => 'true',
        ];

        if ($uploadToken !== '') {
            $headers['x-portal-upload-token'] = $uploadToken;
        }

        $response = Http::withHeaders($headers)
            ->withBody($binaryContent, $mimeType)
            ->post($endpoint);

        if (! $response->successful()) {
            throw new RuntimeException('Gagal mengunggah media ke Supabase Storage: ' . $response->body());
        }

        return "{$supabaseUrl}/storage/v1/object/public/{$bucket}/{$cleanPath}";
    }

    protected function uploadToSupabase(UploadedFile $file, string $folder): string
    {
        $extension = $file->getClientOriginalExtension() ?: 'jpg';
        $filename = Str::uuid()->toString() . '.' . strtolower($extension);
        $targetPath = trim($folder, '/') . '/' . $filename;

        return $this->uploadRawContent(
            (string) file_get_contents($file->getRealPath()),
            $targetPath,
            $file->getMimeType() ?: 'application/octet-stream'
        );
    }

    public function delete(?string $storedPath): void
    {
        if (blank($storedPath)) {
            return;
        }

        if (Str::startsWith($storedPath, ['http://', 'https://'])) {
            $supabaseUrl = rtrim((string) config('services.supabase.url'), '/');
            $apiKey = (string) config('services.supabase.api_key');
            $uploadToken = (string) config('services.supabase.upload_token');
            $bucket = (string) config('services.supabase.bucket', 'portal-media');
            $prefix = "{$supabaseUrl}/storage/v1/object/public/{$bucket}/";

            if ($supabaseUrl !== '' && $apiKey !== '' && Str::startsWith($storedPath, $prefix)) {
                $objectPath = Str::after($storedPath, $prefix);
                $headers = [
                    'Authorization' => "Bearer {$apiKey}",
                    'apikey' => $apiKey,
                ];
                if ($uploadToken !== '') {
                    $headers['x-portal-upload-token'] = $uploadToken;
                }
                Http::withHeaders($headers)->delete("{$supabaseUrl}/storage/v1/object/{$bucket}/{$objectPath}");
            }

            return;
        }

        if (Storage::disk('public')->exists($storedPath)) {
            Storage::disk('public')->delete($storedPath);
        }
    }

    public static function url(?string $storedPath): ?string
    {
        if (blank($storedPath)) {
            return null;
        }

        if (Str::startsWith($storedPath, ['http://', 'https://', '/images/', 'data:'])) {
            return $storedPath;
        }

        return Storage::disk('public')->url($storedPath);
    }
}
