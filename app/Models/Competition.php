<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Competition extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    protected $casts = ['open_at' => 'date', 'close_at' => 'date'];

    public function registrations()
    {
        return $this->hasMany(CompetitionRegistration::class);
    }

    public function isOpen(): bool
    {
        return today()->betweenIncluded($this->open_at, $this->close_at);
    }

    public function getOpenStateAttribute(): string
    {
        return $this->state();
    }

    public function state(): string
    {
        return today()->lt($this->open_at) ? 'segera' : (today()->gt($this->close_at) ? 'ditutup' : 'dibuka');
    }
}
