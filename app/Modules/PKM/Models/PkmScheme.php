<?php

namespace App\Modules\PKM\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class PkmScheme extends Model
{
    protected $fillable = ['code', 'name', 'description', 'min_members', 'max_members', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    /** Dosen yang dapat membimbing skema ini. */
    public function lecturers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'lecturer_pkm_schemes', 'scheme_id', 'lecturer_id')->withTimestamps();
    }
}
