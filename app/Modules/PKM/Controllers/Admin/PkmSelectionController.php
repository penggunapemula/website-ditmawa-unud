<?php

namespace App\Modules\PKM\Controllers\Admin;

use App\Http\Controllers\Controller;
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

    public function external(Request $request, PkmSubmission $submission)
    {
        $this->authorize('manageSelection', $submission);
        $data = $request->validate(['funded' => ['required', 'boolean']]);
        $this->service->recordExternalResult($submission, $request->user(), (bool) $data['funded']);

        return redirect()->route('pkm.admin.show', $submission)->with('success', 'Hasil seleksi eksternal dicatat.');
    }
}
