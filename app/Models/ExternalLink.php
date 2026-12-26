<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExternalLink extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'category', 'description', 'logo', 'url', 'target', 'sort_order', 'is_active', 'checked_at', 'check_result'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'checked_at' => 'datetime'];
    }
}
