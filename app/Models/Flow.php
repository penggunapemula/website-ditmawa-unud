<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Flow extends Model
{
    use SoftDeletes;

    public const PROGRAMS = ['Prestasi', 'Beasiswa', 'PKM', 'PPKO', 'P2MW', 'Pilmapres'];

    protected $guarded = ['id'];

    protected $casts = ['steps' => 'array', 'is_sample' => 'boolean', 'is_published' => 'boolean'];
}
