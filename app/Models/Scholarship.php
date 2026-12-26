<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Scholarship extends Model
{
    use SoftDeletes;

    public const TYPES = ['Prestasi', 'Bantuan biaya', 'KIP Kuliah', 'Swasta', 'Pemerintah daerah'];

    protected $guarded = ['id'];

    protected $casts = ['open_at' => 'date', 'close_at' => 'date', 'is_published' => 'boolean'];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /** Status selalu dihitung dari tanggal, tidak pernah diisi manual. */
    public function state(): string
    {
        return match (true) {
            today()->lt($this->open_at) => 'segera',
            today()->gt($this->close_at) => 'ditutup',
            default => 'dibuka',
        };
    }

    public function daysLeft(): int
    {
        return max(0, (int) today()->diffInDays($this->close_at, false));
    }

    public function lines(string $field): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $this->{$field}))));
    }

    public function getOpenStateAttribute(): string
    {
        return $this->state();
    }
}
