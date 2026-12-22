<?php

namespace App\Modules\PKM\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\PKM\Http\Requests\RecordPkmNationalSubmissionRequest;
use App\Modules\PKM\Http\Requests\RecordPkmNationalResultRequest;
use App\Modules\PKM\Models\PkmSubmission;
use App\Modules\PKM\Services\PkmSelectionService;
use Illuminate\Http\Request;

class PkmSelectionController extends Controller
{
    public function __construct(private PkmSelectionService $service) {}

    public function internal(Request $request, PkmSubmission $submission)
    {
        $this->authorize('manageSelection', $submission);
        $data = $request->validate(['passed' => ['required', 'boolean']]);
        $this->service->recordInternalResult($submission, $request->user(), (bool) $data['passed']);

        return redirect()->route('pkm.admin.show', $submission)->with('success', 'Hasil seleksi internal dicatat.');
    }

    public function external(RecordPkmNationalResultRequest $request, PkmSubmission $submission)
    {
        $this->authorize('manageSelection', $submission);
        $data = $request->validated();
        $this->service->recordExternalResult(
            $submission,
            $request->user(),
            (bool) $data['funded'],
            $request->safe()->except(['funded', 'evidence']),
            $request->file('evidence'),
        );

        return redirect()->route('pkm.admin.show', $submission)->with('success', 'Hasil seleksi nasional dan bukti resmi dicatat.');
    }

    public function nationalSubmission(RecordPkmNationalSubmissionRequest $request, PkmSubmission $submission)
    {
        $this->authorize('manageSelection', $submission);
        $this->service->recordNationalSubmission(
            $submission,
            $request->user(),
            $request->safe()->except('evidence'),
            $request->file('evidence'),
        );

        return redirect()->route('pkm.admin.show', $submission)->with('success', 'Bukti submission nasional berhasil dicatat.');
    }
}
