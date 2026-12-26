<?php

namespace App\Models;

use App\Modules\Prestasi\Models\Achievement;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Story extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    protected $casts = ['has_consent' => 'boolean', 'is_published' => 'boolean'];

    public function achievement()
    {
        return $this->belongsTo(Achievement::class);
    }

    /** Cerita tidak pernah tampil tanpa persetujuan orangnya. */
    public function scopeLive(Builder $query): Builder
    {
        return $query->where('is_published', true)->where('has_consent', true);
    }
}
