<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class DirectorateDocument extends Model
{
    use SoftDeletes;

    protected $table = 'documents';

    protected $fillable = ['category', 'title', 'description', 'file_path', 'original_filename', 'mime_type', 'file_size', 'download_count', 'is_public', 'published_at', 'created_by'];

    protected function casts(): array
    {
        return ['is_public' => 'boolean', 'published_at' => 'datetime'];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
