<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Facility extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'photo',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Facility $facility) {
            if (blank($facility->slug)) {
                $baseSlug = Str::slug($facility->name) ?: 'fasilitas';
                $slug = $baseSlug;
                $counter = 2;

                while (static::where('slug', $slug)->exists()) {
                    $slug = $baseSlug.'-'.$counter;
                    $counter++;
                }

                $facility->slug = $slug;
            }
        });
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function imageUrl(): string
    {
        if ($this->photo) {
            return asset('storage/'.$this->photo);
        }

        $name = Str::lower($this->name);

        $fallback = match (true) {
            Str::contains($name, ['anggrek']) => 'pondok-anggrek.png',
            Str::contains($name, ['cempaka']) => 'pondok-cempaka.png',
            Str::contains($name, ['mawar']) => 'pondok-mawar.png',
            Str::contains($name, ['logo']) => 'logo-buken.jpg',
            default => 'gambar-login.jpg',
        };

        return asset('images/'.$fallback);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
