<?php

namespace App\Modules\PKM\Http\Controllers\Dosen;

use App\Modules\PKM\Enums\PkmStatus;
use App\Enums\ReviewStage;
use App\Http\Controllers\Controller;
use App\Modules\PKM\Models\PkmSubmission;
use App\Modules\PKM\Http\Requests\ReviewPkmSubmissionRequest;
use App\Modules\PKM\Services\PkmVerificationService;
use Illuminate\Http\Request;

class PkmSupervisionController extends Controller
{
    public function __construct(private PkmVerificationService $service) {}

    public function index(Request $request)
    {
        $submissions = PkmSubmission::whereHas('team.supervisors', fn ($q) => $q->where('lecturer_id', $request->user()->id))
            ->where('status', '!=', PkmStatus::Draft->value)
            ->with(['team.scheme', 'team.leader'])->latest()->paginate(10);

        return view('pkm::dosen.index', compact('submissions'));
    }

    public function show(PkmSubmission $submission)
    {
        $this->authorize('view', $submission);
        $submission->load(['team.scheme', 'team.period', 'team.memberUsers', 'team.supervisorUsers', 'documents', 'verifications.verifier', 'histories.changer']);

        return view('pkm::dosen.show', compact('submission'));
    }

    public function review(ReviewPkmSubmissionRequest $request, PkmSubmission $submission)
    {
        $this->authorize('reviewAsLecturer', $submission);
        $this->service->review($submission, $request->user(), ReviewStage::Lecturer, $request->decision(), $request->validated('notes'));

        return redirect()->route('pkm.dosen.show', $submission)->with('success', 'Hasil bimbingan/persetujuan tersimpan.');
    }
}
