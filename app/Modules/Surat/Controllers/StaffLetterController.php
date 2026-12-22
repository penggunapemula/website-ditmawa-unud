<?php

namespace App\Modules\Surat\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Surat\Enums\LetterStatus;
use App\Modules\Surat\Exceptions\WorkflowException;
use App\Modules\Surat\Models\LetterSubmission;
use App\Modules\Surat\Models\LetterType;
use App\Modules\Surat\Requests\ProcessLetterRequest;
use App\Modules\Surat\Services\LetterQueueService;
use App\Modules\Surat\Services\LetterTimelineService;
use App\Modules\Surat\Services\LetterWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Dasar controller petugas (Prodi & Dekanat): antrean, detail, dan aksi proses.
 * Subclass hanya menentukan "area" (prodi|dekanat) untuk view & route.
 */
abstract class StaffLetterController extends Controller
{
    public function __construct(
        protected LetterQueueService $queue,
        protected LetterWorkflowService $workflow,
        protected LetterTimelineService $timeline,
    ) {}

    abstract protected function area(): string;

    public function index(Request $request)
    {
        $filters = $request->only(['tab', 'q', 'type', 'status']);
        $filters['tab'] = array_key_exists($filters['tab'] ?? '', LetterQueueService::TABS) ? $filters['tab'] : 'tindakan';

        return view("modules.surat.{$this->area()}.index", [
            'area' => $this->area(),
            'submissions' => $this->queue->paginate($request->user(), $filters),
            'tabs' => LetterQueueService::TABS,
            'counts' => $this->queue->tabCounts($request->user()),
            'filters' => $filters,
            'types' => LetterType::orderBy('name')->get(['id', 'name']),
            'statuses' => LetterStatus::cases(),
        ]);
    }

    public function show(LetterSubmission $submission)
    {
        $this->authorize('view', $submission);
        $submission->load(['letterType.workflows', 'student.studentProfile', 'documents', 'histories.changedBy', 'approvals.actor', 'signatures', 'studyProgram', 'faculty']);

        return view("modules.surat.{$this->area()}.show", [
            'area' => $this->area(),
            'submission' => $submission,
            'timeline' => $this->timeline->build($submission),
            'canProcess' => request()->user()->can('process', $submission),
        ]);
    }

    public function forward(ProcessLetterRequest $request, LetterSubmission $submission): RedirectResponse
    {
        return $this->run($submission, fn () => $this->workflow->forward($submission, $request->user(), (int) $request->expected_step, $request->note), 'Surat diteruskan ke tahap berikutnya.');
    }

    public function revise(ProcessLetterRequest $request, LetterSubmission $submission): RedirectResponse
    {
        return $this->run($submission, fn () => $this->workflow->requestRevision($submission, $request->user(), (int) $request->expected_step, $request->note), 'Surat dikembalikan kepada mahasiswa untuk revisi.');
    }

    public function reject(ProcessLetterRequest $request, LetterSubmission $submission): RedirectResponse
    {
        return $this->run($submission, fn () => $this->workflow->reject($submission, $request->user(), (int) $request->expected_step, $request->note), 'Pengajuan ditolak.');
    }

    protected function run(LetterSubmission $submission, callable $action, string $success): RedirectResponse
    {
        $this->authorize('process', $submission);
        try {
            $action();
        } catch (WorkflowException $e) {
            return back()->withErrors(['action' => $e->getMessage()]);
        }

        return redirect()->route("surat.{$this->area()}.index")->with('success', $success);
    }
}
