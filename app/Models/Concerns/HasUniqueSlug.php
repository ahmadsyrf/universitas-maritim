<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait HasUniqueSlug
{
    public static function bootHasUniqueSlug(): void
    {
        static::saving(function ($model): void {
            $sourceField = property_exists($model, 'slugSource') ? $model->slugSource : 'title';
            $sourceValue = $model->{$sourceField} ?? $model->name ?? $model->title ?? 'item';

            if (blank($model->slug)) {
                $model->slug = static::generateUniqueSlug($sourceValue, $model->getKey());
            } else {
                $model->slug = static::generateUniqueSlug($model->slug, $model->getKey());
            }
        });
    }

    public static function generateUniqueSlug(string $value, mixed $ignoreId = null): string
    {
        $baseSlug = Str::slug($value);
        if ($baseSlug === '') {
            $baseSlug = 'item-' . Str::lower(Str::random(6));
        }

        $slug = $baseSlug;
        $counter = 2;

        while (static::query()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn ($q) => $q->whereKeyNot($ignoreId))
            ->exists()
        ) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
