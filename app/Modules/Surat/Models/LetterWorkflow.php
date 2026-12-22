<?php

namespace App\Modules\Surat\Models;

use App\Modules\Surat\Enums\StepActor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Satu tahap alur persetujuan milik sebuah jenis surat. */
class LetterWorkflow extends Model
{
    protected $fillable = ['letter_type_id', 'step_order', 'actor', 'label'];

    protected function casts(): array
    {
        return ['actor' => StepActor::class];
    }

    public function letterType(): BelongsTo
    {
        return $this->belongsTo(LetterType::class);
    }
}
