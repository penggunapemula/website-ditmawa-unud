<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Wilayah kerja petugas: Prodi (study_program_id) atau Dekanat (faculty_id). */
class StaffProfile extends Model
{
    protected $fillable = ['user_id', 'faculty_id', 'study_program_id', 'position', 'phone'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function faculty(): BelongsTo
    {
        return $this->belongsTo(Faculty::class);
    }

    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }
}
