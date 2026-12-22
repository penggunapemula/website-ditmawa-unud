<?php

namespace App\Modules\PKM\Http\Controllers\Admin;

use App\Modules\PKM\Enums\PkmStatus;
use App\Enums\ReviewStage;
use App\Http\Controllers\Controller;
use App\Modules\PKM\Models\PkmSubmission;
use App\Modules\PKM\Models\PkmReviewerAssignment;
use App\Modules\PKM\Http\Requests\ReviewPkmSubmissionRequest;
use App\Modules\PKM\Services\PkmVerificationService;
use Illuminate\Http\Request;

class PkmVerificationController extends Controller
{
    public function __construct(private PkmVerificationService $service) {}

    public function index(Request $request)
    {
        $submissions = PkmSubmission::where('status', '!=', PkmStatus::Draft->value)
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->with(['team.scheme', 'team.leader'])->latest()->paginate(15)->withQueryString();

        return view('pkm::admin.index', ['submissions' => $submissions, 'statuses' => PkmStatus::cases()]);
    }

    public function show(PkmSubmission $submission)
    {
        $this->authorize('view', $submission);
        $submission->load([
            'team.scheme',
            'team.period',
            'team.memberUsers',
            'team.supervisorUsers',
            'documents',
            'verifications.verifier',
            'histories.changer',
            'nationalSubmissions.submittedBy',
            'nationalSubmissions.evidenceDocument',
            'nationalSubmissions.resultEvidenceDocument',
            'nationalSubmissions.resultRecordedBy',
            'team.period.rubricCriteria',
            'reviewerAssignments.reviewer',
            'reviewerAssignments.review.scores.criterion',
        ]);
        $activeAssignments = $submission->reviewerAssignments->where('is_active', true);
        $reviewReady = $activeAssignments->isNotEmpty() && $activeAssignments->every(
            fn (PkmReviewerAssignment $assignment) => $assignment->assignment_status === PkmReviewerAssignment::STATUS_COMPLETED
                && $assignment->conflict_status === PkmReviewerAssignment::CONFLICT_NONE,
        );

        return view('pkm::admin.show', [
            'submission' => $submission,
            'reviewers' => \App\Models\User::query()->where('role', 'dosen')->where('is_active', true)->orderBy('name')->get(),
            'rubricCriteria' => $submission->team->period->rubricCriteria,
            'reviewReady' => $reviewReady,
        ]);
    }

    public function verify(ReviewPkmSubmissionRequest $request, PkmSubmission $submission)
    {
        $this->authorize('verifyAsAdmin', $submission);
        $this->service->review($submission, $request->user(), ReviewStage::Admin, $request->decision(), $request->validated('notes'));

        return redirect()->route('pkm.admin.show', $submission)->with('success', 'Keputusan admin tersimpan.');
    }
}
