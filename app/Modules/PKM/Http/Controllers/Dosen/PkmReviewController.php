<?php

namespace App\Modules\PKM\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Modules\PKM\Http\Requests\DeclarePkmConflictRequest;
use App\Modules\PKM\Http\Requests\SubmitPkmReviewRequest;
use App\Modules\PKM\Models\PkmReviewerAssignment;
use App\Modules\PKM\Services\PkmReviewService;
use Illuminate\Http\Request;

class PkmReviewController extends Controller
{
    public function index(Request $request)
    {
        $assignments = PkmReviewerAssignment::query()
            ->where('reviewer_id', $request->user()->id)
            ->where('is_active', true)
            ->whereHas('submission', fn ($query) => $query->where('status', \App\Modules\PKM\Enums\PkmStatus::InternalSelection->value))
            ->with(['submission.team.scheme', 'submission.team.period'])
            ->latest()
            ->paginate(12);

        return view('pkm::dosen.reviewer-index', compact('assignments'));
    }

    public function show(Request $request, PkmReviewerAssignment $assignment)
    {
        abort_unless($assignment->reviewer_id === $request->user()->id && $assignment->is_active, 403);
        $assignment->load(['submission.team.scheme', 'submission.team.period', 'review.scores.criterion']);
        abort_unless($assignment->submission->status === \App\Modules\PKM\Enums\PkmStatus::InternalSelection, 403);

        if ($assignment->conflict_status === PkmReviewerAssignment::CONFLICT_NONE) {
            $this->authorize('view', $assignment->submission);
            $assignment->submission->load(['team.memberUsers', 'team.supervisorUsers', 'documents']);
            $criteria = $assignment->submission->team->period->rubricCriteria()
                ->where('is_active', true)->orderBy('sort_order')->get();
        } else {
            $criteria = collect();
        }

        return view('pkm::dosen.reviewer-show', compact('assignment', 'criteria'));
    }

    public function declareConflict(DeclarePkmConflictRequest $request, PkmReviewerAssignment $assignment, PkmReviewService $service)
    {
        abort_unless($assignment->reviewer_id === $request->user()->id && $assignment->is_active, 403);
        $data = $request->validated();
        $assignment = $service->declareConflict($assignment, $request->user(), (bool) $data['has_conflict'], $data['notes'] ?? null);

        return redirect()->route(
            $assignment->is_active ? 'pkm.dosen.reviewer.show' : 'pkm.dosen.reviewer.index',
            $assignment->is_active ? ['assignment' => $assignment] : [],
        )->with('success', 'Deklarasi konflik kepentingan tersimpan.');
    }

    public function submit(SubmitPkmReviewRequest $request, PkmReviewerAssignment $assignment, PkmReviewService $service)
    {
        abort_unless($assignment->reviewer_id === $request->user()->id && $assignment->is_active, 403);
        $service->submitReview($assignment, $request->user(), $request->validated());

        return redirect()->route('pkm.dosen.reviewer.show', $assignment)->with('success', 'Penilaian dikirim dan dikunci.');
    }
}
