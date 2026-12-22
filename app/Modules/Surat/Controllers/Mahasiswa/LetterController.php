<?php

namespace App\Modules\Surat\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Modules\Surat\Enums\LetterStatus;
use App\Modules\Surat\Exceptions\WorkflowException;
use App\Modules\Surat\Models\LetterSubmission;
use App\Modules\Surat\Models\LetterType;
use App\Modules\Surat\Requests\LetterSubmissionRequest;
use App\Modules\Surat\Services\LetterSubmissionService;
use App\Modules\Surat\Services\LetterTimelineService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LetterController extends Controller
{
    public function __construct(private LetterSubmissionService $service, private LetterTimelineService $timeline) {}

    public function index(Request $request)
    {
        $user = $request->user();
        $query = LetterSubmission::where('student_id', $user->id)->with('letterType')
            ->search($request->query('q'))
            ->when(LetterStatus::tryFrom((string) $request->query('status')), fn ($q, $st) => $q->where('status', $st->value));

        return view('modules.surat.mahasiswa.index', [
            'submissions' => $query->latest('updated_at')->paginate(10)->withQueryString(),
            'counts' => [
                'active' => LetterSubmission::where('student_id', $user->id)->where('status', LetterStatus::InProcess->value)->count(),
                'revision' => LetterSubmission::where('student_id', $user->id)->where('status', LetterStatus::Revision->value)->count(),
                'done' => LetterSubmission::where('student_id', $user->id)->where('status', LetterStatus::Completed->value)->count(),
            ],
            'statuses' => LetterStatus::cases(),
        ]);
    }

    public function create(Request $request)
    {
        $user = $request->user();
        $user->loadMissing('studentProfile.studyProgram.faculty');

        return view('modules.surat.mahasiswa.create', [
            'types' => LetterType::active()->whereHas('workflows')->get(),
            'selected' => (int) $request->query('jenis'),
            'student' => $user,
        ]);
    }

    public function store(LetterSubmissionRequest $request): RedirectResponse
    {
        try {
            $submission = $this->service->create($request->user(), $request->letterType(), $request->validated(), $request->uploads());
        } catch (WorkflowException $e) {
            return back()->withInput()->withErrors(['letter_type_id' => $e->getMessage()]);
        }

        return redirect()->route('surat.mahasiswa.show', $submission)
            ->with('success', "Pengajuan berhasil dikirim dengan nomor registrasi {$submission->registration_number}.");
    }

    public function show(LetterSubmission $submission)
    {
        $this->authorize('view', $submission);
        $submission->load(['letterType.workflows', 'documents', 'finalDocuments', 'histories.changedBy', 'signatures', 'studyProgram', 'faculty']);

        return view('modules.surat.mahasiswa.show', [
            'submission' => $submission,
            'timeline' => $this->timeline->build($submission),
            'progress' => $this->timeline->progress($submission),
        ]);
    }

    /** Dipolling halaman detail (±15 detik) agar status terlihat hampir real-time. */
    public function status(LetterSubmission $submission): JsonResponse
    {
        $this->authorize('view', $submission);
        $submission->load(['letterType.workflows', 'histories.changedBy']);

        return response()->json([
            'version' => $submission->updated_at->timestamp.'-'.$submission->histories->count(),
            'status' => $submission->status->value,
            'html' => view('modules.surat.partials.status-panel', [
                'submission' => $submission,
                'timeline' => $this->timeline->build($submission),
                'progress' => $this->timeline->progress($submission),
            ])->render(),
        ]);
    }

    public function edit(LetterSubmission $submission)
    {
        $this->authorize('update', $submission);
        $submission->load(['letterType', 'documents']);

        return view('modules.surat.mahasiswa.edit', [
            'submission' => $submission,
            'existing' => $submission->documents->where('revision_no', $submission->revision_no)->keyBy('requirement_key'),
        ]);
    }

    public function update(LetterSubmissionRequest $request, LetterSubmission $submission): RedirectResponse
    {
        $this->authorize('update', $submission);
        try {
            $this->service->resubmit($submission, $request->user(), $request->validated(), $request->uploads());
        } catch (WorkflowException $e) {
            return back()->withInput()->withErrors(['purpose' => $e->getMessage()]);
        }

        return redirect()->route('surat.mahasiswa.show', $submission)->with('success', 'Revisi berhasil dikirim dan diproses ulang dari awal.');
    }

    public function cancel(Request $request, LetterSubmission $submission): RedirectResponse
    {
        $this->authorize('cancel', $submission);
        try {
            $this->service->cancel($submission, $request->user());
        } catch (WorkflowException $e) {
            return back()->withErrors(['cancel' => $e->getMessage()]);
        }

        return redirect()->route('surat.mahasiswa.index')->with('success', 'Pengajuan dibatalkan.');
    }
}
