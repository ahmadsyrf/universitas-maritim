<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use App\Services\MediaStorageService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaritimeCourse extends Model
{
    use HasFactory, HasUniqueSlug;

    protected $fillable = [
        'title',
        'slug',
        'course_type',
        'vessel_name',
        'route_or_location',
        'instructor_or_captain',
        'start_date',
        'end_date',
        'quota',
        'registered_count',
        'fee',
        'status',
        'description',
        'requirements',
        'image',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'quota' => 'integer',
            'registered_count' => 'integer',
            'fee' => 'decimal:2',
            'is_published' => 'boolean',
        ];
    }

    public function typeLabel(): string
    {
        return match ($this->course_type) {
            'kapal_latih' => 'Jadwal Kapal Latih',
            'sertifikasi' => 'Sertifikasi Pelaut',
            default => 'Pelatihan Bahari',
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'open' => 'Pendaftaran Dibuka',
            'upcoming' => 'Akan Datang',
            'ongoing' => 'Sedang Berlayar / Berlangsung',
            'completed' => 'Selesai',
            default => ucfirst($this->status),
        };
    }

    public function quotaPercentage(): int
    {
        if ($this->quota <= 0) {
            return 0;
        }

        return min(100, (int) round(($this->registered_count / $this->quota) * 100));
    }

    public function remainingQuota(): int
    {
        return max(0, $this->quota - $this->registered_count);
    }

    public function imageUrl(): ?string
    {
        return MediaStorageService::url($this->image);
    }
}
