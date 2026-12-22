<?php

namespace App\Modules\PKM\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\PKM\Models\PkmSubmission;
use App\Modules\PKM\Services\PkmReviewService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PkmRubricController extends Controller
{
    public function store(Request $request, PkmSubmission $submission, PkmReviewService $service)
    {
        $this->authorize('manageSelection', $submission);
        $data = $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('pkm_rubric_criteria', 'code')->where('period_id', $submission->team->period_id),
            ],
            'name' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:2000'],
            'maximum_score' => ['required', 'numeric', 'gt:0', 'max:99999'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
        ]);
        $service->createCriterion($submission, $request->user(), $data);

        return back()->with('success', 'Kriteria rubrik ditambahkan.');
    }
}
