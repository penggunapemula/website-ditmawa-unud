<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageFeedback extends Model
{
    protected $guarded = ['id'];

    protected $table = 'page_feedback';

    protected $casts = ['helpful' => 'boolean'];
}
