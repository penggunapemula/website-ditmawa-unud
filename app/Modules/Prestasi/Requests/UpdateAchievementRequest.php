<?php

namespace App\Modules\Prestasi\Requests;

class UpdateAchievementRequest extends StoreAchievementRequest
{
    // Aturan sama dengan pengajuan; otorisasi per-data dilakukan lewat AchievementPolicy di controller.
}
