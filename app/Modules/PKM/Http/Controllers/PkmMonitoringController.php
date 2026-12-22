<?php

namespace App\Modules\PKM\Http\Controllers;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Modules\PKM\Models\PkmMonitoringEvidence;
use App\Modules\PKM\Models\PkmMonitoringEntry;
use App\Modules\PKM\Models\PkmSubmission;
use App\Modules\PKM\Services\PkmMonitoringService;
use App\Support\PrivateFileStorage;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PkmMonitoringController extends Controller
{
    public function __construct(private PkmMonitoringService $service) {}

    public function index(Request $request)
    {
        $user = $request->user();
        abort_unless($user->is_active, 403);
        $submissions = PkmSubmission::query()
            ->with(['team.scheme', 'team.period', 'team.leader'])
            ->when(! $user->isAdmin(), function ($query) use ($user) {
                if ($user->isMahasiswa()) {
                    $query->whereHas('team.members', fn ($members) => $members->where('user_id', $user->id));
                } elseif ($user->isDosen()) {
                    $query->where(function ($scope) use ($user) {
                        $scope->whereHas('team.supervisors', fn ($supervisors) => $supervisors->where('lecturer_id', $user->id))
                            ->orWhereHas('monitoringAssignments', fn ($assignments) => $assignments
                                ->where('mentor_id', $user->id)
                                ->where('is_active', true));
                    });
                } else {
                    $query->whereDoesntHave('team');
                }
            })
            ->latest('id')
            ->paginate(15);

        return view('pkm::monitoring.index', compact('submissions'));
    }

    public function show(PkmSubmission $submission)
    {
        abort_unless($this->service->canView(request()->user(), $submission), 403);
        $submission->load([
            'team.scheme',
            'team.period',
            'team.memberUsers',
            'monitoringAssignments.mentor',
            'monitoringAssignments.assigner',
            'monitoringEntries.creator',
            'monitoringEntries.assignee',
            'monitoringEntries.parent',
            'monitoringEntries.children',
            'monitoringEntries.evidence.uploader',
        ]);
        $mentors = User::role(UserRole::Dosen)->where('is_active', true)->orderBy('name')->get();
        $isMember = $submission->team->hasMember(request()->user());
        $isCoach = request()->user()->isAdmin()
            || $submission->team->isSupervisedBy(request()->user())
            || $submission->monitoringAssignments()->where('mentor_id', request()->user()->id)->where('is_active', true)->exists();
        $findings = $submission->monitoringEntries->where('kind', 'finding');
        $milestones = $submission->monitoringEntries->where('kind', 'milestone');

        return view('pkm::monitoring.show', compact('submission', 'mentors', 'isMember', 'isCoach', 'findings', 'milestones'));
    }

    public function assignMentor(Request $request, PkmSubmission $submission)
    {
        $data = $request->validate(['mentor_id' => ['required', 'integer', 'exists:users,id']]);
        $mentor = User::findOrFail($data['mentor_id']);
        $this->service->assignMentor($request->user(), $submission, $mentor);

        return redirect()->route('pkm.monitoring.show', $submission)->with('success', 'Mentor PKM berhasil ditugaskan.');
    }

    public function store(Request $request, PkmSubmission $submission)
    {
        $data = $request->validate([
            'kind' => ['required', Rule::in(['mentoring_session', 'action_item', 'milestone', 'progress_report', 'finding', 'follow_up'])],
            'title' => ['required', 'string', 'max:180'],
            'body' => ['nullable', 'string', 'max:5000', 'required_if:kind,progress_report'],
            'due_at' => ['nullable', 'date', 'required_if:kind,mentoring_session,milestone'],
            'progress_percent' => ['nullable', 'integer', 'min:0', 'max:100', 'required_if:kind,progress_report'],
            'severity' => ['nullable', Rule::in(['low', 'medium', 'high']), 'required_if:kind,finding'],
            'parent_id' => ['nullable', 'integer', 'exists:pkm_monitoring_entries,id', 'required_if:kind,follow_up'],
            'assigned_to' => ['nullable', 'integer', 'exists:users,id', 'required_if:kind,action_item'],
            'evidence' => ['nullable', 'array', 'max:5'],
            'evidence.*' => ['file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);
        $this->service->addEntry($request->user(), $submission, $data, $request->file('evidence', []));

        return redirect()->route('pkm.monitoring.show', $submission)->with('success', 'Catatan Monev PKM berhasil disimpan.');
    }

    public function downloadEvidence(Request $request, PkmMonitoringEvidence $evidence, PrivateFileStorage $files)
    {
        abort_unless($this->service->canView($request->user(), $evidence->entry->submission), 403);

        return $files->download($evidence->file_path, $evidence->original_name);
    }

    public function complete(Request $request, PkmSubmission $submission, PkmMonitoringEntry $entry)
    {
        $this->service->completeEntry($request->user(), $submission, $entry);

        return redirect()->route('pkm.monitoring.show', $submission)->with('success', 'Tindak lanjut ditandai selesai.');
    }
}
