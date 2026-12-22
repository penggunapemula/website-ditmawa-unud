<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Competition extends Model
{
    protected $guarded = ['id'];
    protected $casts = ['open_at' => 'date', 'close_at' => 'date'];

    public function registrations() { return $this->hasMany(CompetitionRegistration::class); }
    public function isOpen(): bool { return today()->betweenIncluded($this->open_at, $this->close_at); }
}
