<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use App\Services\MediaStorageService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudyProgram extends Model
{
    use HasFactory, HasUniqueSlug;

    public string $slugSource = 'name';

    protected $fillable = [
        'name',
        'slug',
        'code',
        'degree_level',
        'accreditation',
        'head_of_program',
        'description',
        'career_prospects',
        'image',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function imageUrl(): ?string
    {
        return MediaStorageService::url($this->image);
    }
}
