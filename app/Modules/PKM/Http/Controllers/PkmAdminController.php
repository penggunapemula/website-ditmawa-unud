<?php

namespace App\Modules\PKM\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\PKM\Enums\PkmStatus;
use App\Modules\PKM\Models\PkmPeriod;
use App\Modules\PKM\Models\PkmScheme;
use App\Modules\PKM\Models\PkmSubmission;
use App\Modules\PKM\Models\PkmTeam;
use App\Modules\PKM\Requests\SaveSubmissionRequest;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PkmAdminController extends Controller
{
    /** Tahapan yang dipakai operator, berurutan. */
    public const STAGES = ['draft', 'waiting_admin', 'revision_admin', 'internal_selection', 'failed_internal', 'ready_to_submit', 'waiting_external', 'funded', 'not_funded'];

    public function index(Request $request)
    {
        return view('operator.pkm.index', [
            'items' => PkmSubmission::with(['team.scheme', 'team.period', 'team.leader'])
                ->when($request->query('q'), fn ($q, $t) => $q->where('title', 'like', "%{$t}%"))
                ->when($request->query('status'), fn ($q, $s) => $q->where('status', $s))
                ->latest()->paginate(15)->withQueryString(),
        ]);
    }

    public function create()
    {
        return $this->form(new PkmSubmission);
    }

    public function edit(PkmSubmission $submission)
    {
        return $this->form($submission->load('team'));
    }

    private function form(PkmSubmission $submission)
    {
        return view('operator.pkm.form', ['item' => $submission, 'schemes' => PkmScheme::orderBy('code')->get(), 'periods' => PkmPeriod::latest('open_at')->get()]);
    }

    public function store(SaveSubmissionRequest $request)
    {
        return $this->save($request, new PkmSubmission);
    }

    public function update(SaveSubmissionRequest $request, PkmSubmission $submission)
    {
        return $this->save($request, $submission);
    }

    private function save(SaveSubmissionRequest $request, PkmSubmission $submission)
    {
        $data = $request->validated();
        DB::transaction(function () use ($data, $submission, $request) {
            $team = $submission->team ?? new PkmTeam(['leader_id' => $request->user()->id]);
            $team->fill(collect($data)->only(['scheme_id', 'period_id', 'leader_name', 'leader_nim', 'faculty', 'member_names', 'supervisor_name'])->all() + ['name' => $data['team_name']])->save();
            $submission->fill(['team_id' => $team->id, 'title' => $data['title'], 'abstract' => $data['abstract'] ?? null]);
            $submission->status ??= PkmStatus::Draft;
            $submission->save();
        });
        ActivityLogger::log('pkm.saved', "Menyimpan proposal PKM: {$submission->title}", $submission);

        return redirect()->route('pkm.admin.show', $submission)->with('success', 'Proposal disimpan.');
    }

    public function show(PkmSubmission $submission)
    {
        return view('operator.pkm.show', [
            'item' => $submission->load(['team.scheme', 'team.period', 'team.leader', 'histories.changer', 'monitoringEntries']),
        ]);
    }

    public function status(Request $request, PkmSubmission $submission)
    {
        $data = $request->validate(['status' => 'required|in:'.implode(',', self::STAGES), 'note' => 'nullable|string|max:1000']);
        if ($submission->status->value !== $data['status']) {
            $submission->histories()->create(['from_status' => $submission->status, 'to_status' => $data['status'], 'changed_by' => $request->user()->id, 'note' => $data['note'] ?? null]);
            $submission->update(['status' => $data['status']]);
            ActivityLogger::log('pkm.status', "Tahapan PKM diubah: {$submission->title}", $submission);
        }

        return back()->with('success', 'Tahapan diperbarui.');
    }

    public function monitoring()
    {
        return view('operator.pkm.monitoring', ['items' => PkmSubmission::with(['team.scheme'])->withCount('monitoringEntries')->where('status', 'funded')->paginate(15)]);
    }

    public function monitoringStore(Request $request, PkmSubmission $submission)
    {
        $data = $request->validate(['title' => 'required|string|max:200', 'body' => 'nullable|string|max:3000', 'progress_percent' => 'nullable|integer|between:0,100']);
        $submission->monitoringEntries()->create($data + ['kind' => 'note', 'status' => 'open', 'created_by' => $request->user()->id]);
        ActivityLogger::log('pkm.monitoring', "Catatan monev: {$submission->title}", $submission);

        return back()->with('success', 'Catatan monev ditambahkan.');
    }
}
