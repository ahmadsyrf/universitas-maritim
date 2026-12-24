<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use App\Services\MediaStorageService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    use HasFactory, HasUniqueSlug;

    public string $slugSource = 'name';

    protected $fillable = [
        'name',
        'slug',
        'category',
        'location',
        'capacity',
        'description',
        'image',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
        ];
    }

    public function imageUrl(): ?string
    {
        return MediaStorageService::url($this->image);
    }
}
