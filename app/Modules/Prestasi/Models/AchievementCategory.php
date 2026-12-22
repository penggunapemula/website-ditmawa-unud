<?php

namespace App\Modules\Prestasi\Models;

use Illuminate\Database\Eloquent\Model;

class AchievementCategory extends Model
{
    protected $fillable = ['name', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
