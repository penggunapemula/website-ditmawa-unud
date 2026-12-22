<?php

namespace App\Modules\PKM\Models;

use Database\Factories\PkmSchemeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class PkmScheme extends Model
{
    use HasFactory;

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

    protected static function newFactory(): PkmSchemeFactory
    {
        return PkmSchemeFactory::new();
    }
}
