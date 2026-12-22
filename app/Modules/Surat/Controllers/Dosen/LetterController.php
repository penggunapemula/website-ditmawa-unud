<?php

namespace App\Modules\Surat\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Modules\Surat\Exceptions\WorkflowException;
use App\Modules\Surat\Models\LetterApproval;
use App\Modules\Surat\Models\LetterSubmission;
use App\Modules\Surat\Requests\ProcessLetterRequest;
use App\Modules\Surat\Requests\SignLetterRequest;
use App\Modules\Surat\Services\LetterQueueService;
use App\Modules\Surat\Services\LetterTimelineService;
use App\Modules\Surat\Services\LetterWorkflowService;
use App\Modules\Surat\Services\Signing\SignatureProvider;
use App\Modules\Surat\Services\SignatoryResolver;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

/** Persetujuan & tanda tangan oleh dosen yang memiliki penugasan penandatangan. */
class LetterController extends Controller
{
    public function __construct(
        private LetterQueueService $queue,
        private LetterWorkflowService $workflow,
        private LetterTimelineService $timeline,
        private SignatoryResolver $resolver,
        private SignatureProvider $provider,
    ) {}

    public function index(Request $request)
    {
        $user = $request->user();
        $tabs = ['tindakan' => 'Menunggu Tanda Tangan', 'selesai' => 'Riwayat', 'semua' => 'Semua'];
        $filters = $request->only(['tab', 'q', 'type']);
        $filters['tab'] = array_key_exists($filters['tab'] ?? '', $tabs) ? $filters['tab'] : 'tindakan';

        $counts = [];
        foreach (array_keys($tabs) as $t) {
            $counts[$t] = $this->queue->filtered($user, ['tab' => $t])->count();
        }

        return view('modules.surat.dosen.index', [
            'submissions' => $this->queue->paginate($user, $filters),
            'tabs' => $tabs,
            'counts' => $counts,
            'filters' => $filters,
            'assignments' => $user->signatoryAssignments()->effective()->with(['studyProgram', 'faculty', 'letterType'])->get(),
        ]);
    }

    public function show(LetterSubmission $submission)
    {
        $this->authorize('view', $submission);
        $submission->load(['letterType.workflows', 'student.studentProfile', 'documents', 'approvals.actor', 'signatures', 'studyProgram', 'faculty']);

        return view('modules.surat.dosen.show', [
            'submission' => $submission,
            'timeline' => $this->timeline->build($submission),
            'canSign' => request()->user()->can('sign', $submission),
            'staffNotes' => $submission->approvals->where('revision_no', $submission->revision_no)->filter(fn (LetterApproval $a) => filled($a->note)),
        ]);
    }

    /** Halaman penandatanganan: preview PDF, identitas pejabat, konfirmasi + kata sandi. */
    public function signForm(Request $request, LetterSubmission $submission)
    {
        $this->authorize('sign', $submission);
        $assignment = $this->resolver->assignmentFor($request->user(), $submission, $submission->currentActor());
        $submission->load(['letterType', 'student.studentProfile', 'studyProgram', 'faculty', 'approvals.actor']);

        return view('modules.surat.dosen.sign', [
            'submission' => $submission,
            'assignment' => $assignment,
            'certified' => $this->provider->isCertified(),
            'staffNotes' => $submission->approvals->where('revision_no', $submission->revision_no)->filter(fn (LetterApproval $a) => filled($a->note)),
        ]);
    }

    public function sign(SignLetterRequest $request, LetterSubmission $submission): RedirectResponse
    {
        $this->authorize('sign', $submission);
        $key = 'surat-sign:'.$request->user()->id;
        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages(['password' => 'Terlalu banyak percobaan. Coba lagi dalam '.RateLimiter::availableIn($key).' detik.']);
        }

        try {
            $this->workflow->sign($submission, $request->user(), (int) $request->expected_step, $request->password, $request->note);
        } catch (ValidationException $e) {
            RateLimiter::hit($key, 60);
            throw $e;
        } catch (WorkflowException $e) {
            return back()->withErrors(['action' => $e->getMessage()]);
        }
        RateLimiter::clear($key);

        return redirect()->route('surat.dosen.index')->with('success', 'Surat berhasil disetujui dan ditandatangani secara elektronik.');
    }

    public function revise(ProcessLetterRequest $request, LetterSubmission $submission): RedirectResponse
    {
        return $this->decide($submission, fn () => $this->workflow->requestRevision($submission, $request->user(), (int) $request->expected_step, $request->note), 'Surat dikembalikan untuk revisi.');
    }

    public function reject(ProcessLetterRequest $request, LetterSubmission $submission): RedirectResponse
    {
        return $this->decide($submission, fn () => $this->workflow->reject($submission, $request->user(), (int) $request->expected_step, $request->note), 'Pengajuan ditolak.');
    }

    private function decide(LetterSubmission $submission, callable $action, string $success): RedirectResponse
    {
        $this->authorize('sign', $submission);
        try {
            $action();
        } catch (WorkflowException $e) {
            return back()->withErrors(['action' => $e->getMessage()]);
        }

        return redirect()->route('surat.dosen.index')->with('success', $success);
    }
}
