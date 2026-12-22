<?php

namespace App\Modules\Prestasi\Http\Controllers\Dosen;

use App\Modules\Prestasi\Enums\AchievementStatus;
use App\Enums\ReviewStage;
use App\Http\Controllers\Controller;
use App\Modules\Prestasi\Models\Achievement;
use App\Modules\Prestasi\Http\Requests\ReviewAchievementRequest;
use App\Modules\Prestasi\Services\AchievementVerificationService;
use Illuminate\Http\Request;

class AchievementReviewController extends Controller
{
    public function __construct(private AchievementVerificationService $service) {}

    public function index(Request $request)
    {
        $achievements = Achievement::where('supervisor_id', $request->user()->id)
            ->where('status', '!=', AchievementStatus::Draft->value)
            ->with(['student', 'category'])->latest()->paginate(10);

        return view('prestasi::dosen.index', compact('achievements'));
    }

    public function show(Achievement $achievement)
    {
        $this->authorize('view', $achievement);
        $achievement->load(['category', 'level', 'student', 'supervisor', 'memberUsers', 'documents', 'verifications.verifier', 'histories.changer']);

        return view('prestasi::dosen.show', compact('achievement'));
    }

    public function review(ReviewAchievementRequest $request, Achievement $achievement)
    {
        $this->authorize('reviewAsLecturer', $achievement);
        $this->service->review($achievement, $request->user(), ReviewStage::Lecturer, $request->decision(), $request->validated('notes'));

        return redirect()->route('prestasi.dosen.show', $achievement)->with('success', 'Hasil verifikasi tersimpan.');
    }
}
