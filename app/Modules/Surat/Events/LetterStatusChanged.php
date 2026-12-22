<?php

namespace App\Modules\Surat\Events;

use App\Modules\Surat\Enums\StepActor;
use App\Modules\Surat\Models\LetterSubmission;
use Illuminate\Foundation\Events\Dispatchable;

class LetterStatusChanged
{
    use Dispatchable;

    /**
     * @param  string  $kind  submitted|resubmitted|forwarded|signed|revision|rejected|completed|cancelled
     */
    public function __construct(
        public LetterSubmission $submission,
        public string $kind,
        public ?string $note = null,
        public ?StepActor $fromActor = null,
        public ?StepActor $toActor = null,
    ) {}
}
