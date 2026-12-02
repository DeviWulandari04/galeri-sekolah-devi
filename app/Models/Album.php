<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Album extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'cover_path',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function photos()
    {
        return $this->hasMany(Photo::class);
    }

    public function getCoverUrlAttribute(): ?string
    {
        if (! $this->cover_path) {
            return $this->photos()->orderBy('position')->first()?->url;
        }

        return Storage::disk('public')->url($this->cover_path);
    }

    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'album';
        $slug = $base;
        $counter = 2;

        while (static::where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
