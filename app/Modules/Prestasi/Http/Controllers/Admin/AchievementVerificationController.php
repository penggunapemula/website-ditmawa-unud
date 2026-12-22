<?php

namespace App\Modules\Prestasi\Http\Controllers\Admin;

use App\Enums\ReviewStage;
use App\Http\Controllers\Controller;
use App\Modules\Prestasi\Models\Achievement;
use App\Modules\Prestasi\Http\Requests\ReviewAchievementRequest;
use App\Modules\Prestasi\Services\AchievementVerificationService;

class AchievementVerificationController extends Controller
{
    public function __construct(private AchievementVerificationService $service) {}

    public function verify(ReviewAchievementRequest $request, Achievement $achievement)
    {
        $this->authorize('verifyAsAdmin', $achievement);
        $this->service->review($achievement, $request->user(), ReviewStage::Admin, $request->decision(), $request->validated('notes'));

        return redirect()->route('prestasi.admin.show', $achievement)->with('success', 'Keputusan admin tersimpan.');
    }
}
