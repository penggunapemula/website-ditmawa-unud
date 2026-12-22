<?php

namespace App\Modules\Surat\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Template isi surat dengan placeholder {{nama}}, {{nim}}, dst. */
class LetterTemplate extends Model
{
    protected $fillable = ['name', 'body', 'closing', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function letterTypes(): HasMany
    {
        return $this->hasMany(LetterType::class);
    }
}
