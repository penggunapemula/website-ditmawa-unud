<?php

namespace App\Modules\PKM\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Modules\PKM\Models\PkmSubmission;
use App\Modules\PKM\Models\PkmTeam;
use App\Modules\PKM\Requests\StorePkmSubmissionRequest;
use App\Modules\PKM\Requests\UpdatePkmSubmissionRequest;
use App\Modules\PKM\Services\PkmSubmissionService;
use Illuminate\Http\Request;

class PkmSubmissionController extends Controller
{
    public function __construct(private PkmSubmissionService $service) {}

    public function create(PkmTeam $team)
    {
        $this->authorize('manage', $team);

        return view('modules.pkm.mahasiswa.submission-form', ['team' => $team, 'submission' => null]);
    }

    public function store(StorePkmSubmissionRequest $request, PkmTeam $team)
    {
        $this->authorize('manage', $team);
        $submission = $this->service->create($request->user(), $team, $request->validated(), $request->file('documents', []));

        return redirect()->route('pkm.mahasiswa.submission.show', $submission)->with('success', 'Proposal disimpan sebagai draft.');
    }

    public function show(PkmSubmission $submission)
    {
        $this->authorize('view', $submission);
        $submission->load(['team.scheme', 'team.period', 'team.memberUsers', 'team.supervisorUsers', 'documents', 'verifications.verifier', 'histories.changer']);

        return view('modules.pkm.mahasiswa.submission-show', compact('submission'));
    }

    public function edit(PkmSubmission $submission)
    {
        $this->authorize('update', $submission);

        return view('modules.pkm.mahasiswa.submission-form', ['team' => $submission->team, 'submission' => $submission->load('documents')]);
    }

    public function update(UpdatePkmSubmissionRequest $request, PkmSubmission $submission)
    {
        $this->authorize('update', $submission);
        $this->service->update($submission, $request->user(), $request->validated(), $request->file('documents', []));

        return redirect()->route('pkm.mahasiswa.submission.show', $submission)->with('success', 'Proposal diperbarui.');
    }

    public function submit(Request $request, PkmSubmission $submission)
    {
        $this->authorize('submit', $submission);
        $this->service->submit($submission, $request->user());

        return redirect()->route('pkm.mahasiswa.submission.show', $submission)->with('success', 'Pengajuan PKM dikirim.');
    }
}
