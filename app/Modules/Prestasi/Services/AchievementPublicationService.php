<?php

namespace App\Modules\Prestasi\Services;

use App\Modules\Prestasi\Models\Achievement;

class AchievementPublicationService
{
    /** Prestasi yang disetujui admin masuk arsip dan halaman informasi publik. */
    public function publish(Achievement $achievement): void
    {
        $achievement->update(['published_at' => now()]);
    }
}
