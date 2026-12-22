<?php

namespace App\Modules\Prestasi\Events;

use App\Modules\Prestasi\Enums\AchievementStatus;
use App\Models\User;
use App\Modules\Prestasi\Models\Achievement;
use Illuminate\Foundation\Events\Dispatchable;

class AchievementStatusChanged
{
    use Dispatchable;

    public function __construct(
        public Achievement $achievement,
        public ?AchievementStatus $from,
        public AchievementStatus $to,
        public ?User $actor = null,
        public ?string $note = null,
    ) {}
}
