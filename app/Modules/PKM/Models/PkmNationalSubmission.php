<?php

namespace App\Modules\PKM\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PkmNationalSubmission extends Model
{
    protected $fillable = [
        'submission_id',
        'external_system',
        'external_reference',
        'submitted_at',
        'submitted_by',
        'evidence_document_id',
        'result_status',
        'result_announcement_date',
        'result_evidence_document_id',
        'result_recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
            'result_announcement_date' => 'date',
        ];
    }

    public function submission(): BelongsTo
    {
        return $this->belongsTo(PkmSubmission::class, 'submission_id');
    }

    public function submittedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function evidenceDocument(): BelongsTo
    {
        return $this->belongsTo(PkmDocument::class, 'evidence_document_id');
    }

    public function resultEvidenceDocument(): BelongsTo
    {
        return $this->belongsTo(PkmDocument::class, 'result_evidence_document_id');
    }

    public function resultRecordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'result_recorded_by');
    }
}
