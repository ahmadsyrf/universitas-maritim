<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Announcement extends Model
{
    use HasFactory, HasUniqueSlug;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'content',
        'priority',
        'attachment_url',
        'is_active',
        'published_at',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'published_at' => 'date',
            'expires_at' => 'date',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function priorityLabel(): string
    {
        return match ($this->priority) {
            'mendesak' => 'Mendesak',
            'penting' => 'Penting',
            default => 'Normal',
        };
    }
}
