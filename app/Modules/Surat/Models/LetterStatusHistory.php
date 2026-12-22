<?php

namespace App\Modules\Surat\Models;

use App\Models\User;
use App\Modules\Surat\Enums\LetterStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LetterStatusHistory extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'from_status' => LetterStatus::class,
            'to_status' => LetterStatus::class,
        ];
    }

    public function submission(): BelongsTo
    {
        return $this->belongsTo(LetterSubmission::class, 'letter_submission_id');
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(LetterDocument::class, 'letter_document_id');
    }
}
