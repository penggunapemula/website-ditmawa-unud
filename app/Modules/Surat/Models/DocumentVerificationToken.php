<?php

namespace App\Modules\Surat\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentVerificationToken extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['last_verified_at' => 'datetime'];
    }

    public function submission(): BelongsTo
    {
        return $this->belongsTo(LetterSubmission::class, 'letter_submission_id');
    }

    public function signature(): BelongsTo
    {
        return $this->belongsTo(LetterSignature::class, 'letter_signature_id');
    }
}
