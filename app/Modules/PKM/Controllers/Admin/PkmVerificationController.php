<?php

namespace App\Modules\PKM\Controllers\Admin;

use App\Enums\PkmStatus;
use App\Enums\ReviewStage;
use App\Http\Controllers\Controller;
use App\Modules\PKM\Models\PkmSubmission;
use App\Modules\PKM\Requests\ReviewPkmSubmissionRequest;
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

        return view('modules.pkm.admin.index', ['submissions' => $submissions, 'statuses' => PkmStatus::cases()]);
    }

    public function show(PkmSubmission $submission)
    {
        $this->authorize('view', $submission);
        $submission->load(['team.scheme', 'team.period', 'team.memberUsers', 'team.supervisorUsers', 'documents', 'verifications.verifier', 'histories.changer']);

        return view('modules.pkm.admin.show', compact('submission'));
    }

    public function verify(ReviewPkmSubmissionRequest $request, PkmSubmission $submission)
    {
        $this->authorize('verifyAsAdmin', $submission);
        $this->service->review($submission, $request->user(), ReviewStage::Admin, $request->decision(), $request->validated('notes'));

        return redirect()->route('pkm.admin.show', $submission)->with('success', 'Keputusan admin tersimpan.');
    }
}
