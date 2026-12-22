<?php

namespace App\Modules\PKM\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Modules\PKM\Http\Requests\AssignPkmReviewerRequest;
use App\Modules\PKM\Models\PkmSubmission;
use App\Modules\PKM\Services\PkmReviewService;

class PkmReviewerAssignmentController extends Controller
{
    public function store(AssignPkmReviewerRequest $request, PkmSubmission $submission, PkmReviewService $service)
    {
        $this->authorize('manageSelection', $submission);
        $reviewer = User::findOrFail($request->validated('reviewer_id'));
        $service->assign($submission, $request->user(), $reviewer);

        return back()->with('success', 'Reviewer ditugaskan. Reviewer wajib mendeklarasikan konflik sebelum mengakses proposal.');
    }
}
