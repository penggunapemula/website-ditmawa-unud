<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'slug', 'icon', 'image', 'short_description', 'content', 'requirements', 'procedure', 'external_url', 'sort_order', 'is_active', 'category', 'participants', 'contact', 'attachment'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
