<?php

namespace App\Modules\PKM\Events;

use App\Modules\PKM\Enums\PkmStatus;
use App\Models\User;
use App\Modules\PKM\Models\PkmSubmission;
use Illuminate\Foundation\Events\Dispatchable;

class PkmStatusChanged
{
    use Dispatchable;

    public function __construct(
        public PkmSubmission $submission,
        public ?PkmStatus $from,
        public PkmStatus $to,
        public ?User $actor = null,
        public ?string $note = null,
    ) {}
}
