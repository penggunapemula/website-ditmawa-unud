<?php

namespace App\Modules\Prestasi\Http\Requests;

class UpdateAchievementRequest extends StoreAchievementRequest
{
    // Aturan sama dengan pengajuan; otorisasi per-data dilakukan lewat AchievementPolicy di controller.
}
