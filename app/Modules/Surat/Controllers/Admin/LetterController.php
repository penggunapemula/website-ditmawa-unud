<?php

namespace App\Modules\Surat\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faculty;
use App\Modules\Surat\Enums\LetterStatus;
use App\Modules\Surat\Models\LetterSubmission;
use App\Modules\Surat\Models\LetterType;
use App\Modules\Surat\Services\LetterTimelineService;
use Illuminate\Http\Request;

/** Pemantauan seluruh pengajuan surat oleh Admin (hanya baca). */
class LetterController extends Controller
{
    public function index(Request $request)
    {
        $query = LetterSubmission::with(['letterType', 'student.studentProfile', 'studyProgram', 'faculty'])
            ->search($request->query('q'))
            ->when($request->filled('status') && LetterStatus::tryFrom($request->status), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('type'), fn ($q) => $q->where('letter_type_id', $request->type))
            ->when($request->filled('faculty'), fn ($q) => $q->where('faculty_id', $request->faculty));

        return view('modules.surat.admin.index', [
            'submissions' => $query->latest('updated_at')->paginate(15)->withQueryString(),
            'types' => LetterType::orderBy('name')->get(['id', 'name']),
            'faculties' => Faculty::orderBy('name')->get(['id', 'name']),
            'statuses' => LetterStatus::cases(),
            'summary' => [
                'total' => LetterSubmission::count(),
                'process' => LetterSubmission::where('status', LetterStatus::InProcess->value)->count(),
                'revision' => LetterSubmission::where('status', LetterStatus::Revision->value)->count(),
                'done' => LetterSubmission::where('status', LetterStatus::Completed->value)->count(),
            ],
        ]);
    }

    public function show(LetterSubmission $submission, LetterTimelineService $timeline)
    {
        $this->authorize('view', $submission);
        $submission->load(['letterType.workflows', 'student.studentProfile', 'documents', 'histories.changedBy', 'approvals.actor', 'signatures', 'studyProgram', 'faculty']);

        return view('modules.surat.admin.show', ['submission' => $submission, 'timeline' => $timeline->build($submission)]);
    }
}
