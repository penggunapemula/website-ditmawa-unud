<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CompetitionRegistration extends Model
{
    /** Alur status SRS 8.2: status => status berikutnya yang sah. */
    public const FLOW = [
        'SUBMITTED_INTERNAL' => ['ADMIN_REVIEW'], 'ADMIN_REVIEW' => ['ADMIN_APPROVED', 'RETURNED'], 'RETURNED' => [],
        'ADMIN_APPROVED' => ['UNDER_REVIEW'], 'UNDER_REVIEW' => ['REVIEW_COMPLETED'],
        'REVIEW_COMPLETED' => ['SELECTED_INTERNAL', 'NOT_SELECTED_INTERNAL'], 'SELECTED_INTERNAL' => ['COACHING'],
        'NOT_SELECTED_INTERNAL' => ['CLOSED'], 'COACHING' => ['READY_TO_SUBMIT'], 'READY_TO_SUBMIT' => ['SUBMITTED_NATIONAL'],
        'SUBMITTED_NATIONAL' => ['NATIONAL_RESULT'], 'NATIONAL_RESULT' => ['IMPLEMENTATION', 'CLOSED'],
        'IMPLEMENTATION' => ['ACHIEVEMENT_PENDING', 'CLOSED'], 'ACHIEVEMENT_PENDING' => ['ACHIEVEMENT_VERIFIED'],
        'ACHIEVEMENT_VERIFIED' => ['CLOSED'], 'CLOSED' => [],
    ];
    public const LABEL = [
        'SUBMITTED_INTERNAL' => 'Diajukan', 'ADMIN_REVIEW' => 'Diperiksa', 'RETURNED' => 'Perlu perbaikan', 'ADMIN_APPROVED' => 'Administrasi lengkap',
        'UNDER_REVIEW' => 'Dinilai reviewer', 'REVIEW_COMPLETED' => 'Review selesai', 'SELECTED_INTERNAL' => 'Lolos internal', 'NOT_SELECTED_INTERNAL' => 'Tidak lolos internal',
        'COACHING' => 'Pembinaan', 'READY_TO_SUBMIT' => 'Siap dikirim', 'SUBMITTED_NATIONAL' => 'Terkirim nasional', 'NATIONAL_RESULT' => 'Hasil nasional',
        'IMPLEMENTATION' => 'Pelaksanaan', 'ACHIEVEMENT_PENDING' => 'Verifikasi prestasi', 'ACHIEVEMENT_VERIFIED' => 'Prestasi valid', 'CLOSED' => 'Ditutup',
    ];
    protected $guarded = ['id'];
    protected $casts = ['history' => 'array', 'details' => 'array'];

    public function teamMembers() { return $this->belongsToMany(User::class, 'team_members'); }
    public function reports() { return $this->hasMany(ProgressReport::class); }
    public function budgetItems() { return $this->hasMany(BudgetItem::class); }
    public function recognition() { return $this->hasOne(Recognition::class); }
    public function reviews() { return $this->hasMany(CompetitionReview::class); }
    public function competition() { return $this->belongsTo(Competition::class); }
    public function user() { return $this->belongsTo(User::class); }
}
