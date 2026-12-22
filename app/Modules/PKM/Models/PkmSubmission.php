<?php

namespace App\Modules\PKM\Models;

use App\Modules\PKM\Enums\PkmStatus;
use Database\Factories\PkmSubmissionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PkmSubmission extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'status' => PkmStatus::class,
            'simbelmawa_recorded_at' => 'datetime',
            'external_result_at' => 'datetime',
        ];
    }

    protected static function newFactory(): PkmSubmissionFactory
    {
        return PkmSubmissionFactory::new();
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(PkmTeam::class, 'team_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(PkmDocument::class, 'submission_id');
    }

    public function nationalSubmissions(): HasMany
    {
        return $this->hasMany(PkmNationalSubmission::class, 'submission_id');
    }

    public function reviewerAssignments(): HasMany
    {
        return $this->hasMany(PkmReviewerAssignment::class, 'submission_id');
    }

    public function proposalVersions(): HasMany
    {
        return $this->hasMany(PkmProposalVersion::class, 'submission_id')->orderByDesc('version_no');
    }

    public function latestProposalVersion(): HasOne
    {
        return $this->hasOne(PkmProposalVersion::class, 'submission_id')->latestOfMany('version_no');
    }

    public function monitoringAssignments(): HasMany
    {
        return $this->hasMany(PkmMonitoringAssignment::class, 'submission_id');
    }

    public function monitoringEntries(): HasMany
    {
        return $this->hasMany(PkmMonitoringEntry::class, 'submission_id')->latest('created_at');
    }

    public function verifications(): HasMany
    {
        return $this->hasMany(PkmVerification::class, 'submission_id')->latest('id');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(PkmStatusHistory::class, 'submission_id')->latest('id');
    }
}
