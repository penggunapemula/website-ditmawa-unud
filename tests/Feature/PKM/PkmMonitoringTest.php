<?php

use App\Models\User;
use App\Modules\PKM\Models\PkmMonitoringEntry;
use App\Modules\PKM\Models\PkmSubmission;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('local');
    $this->submission = PkmSubmission::factory()->create();
    $this->admin = User::factory()->admin()->create();
    $this->mentor = User::factory()->dosen()->create();
    $this->outsider = User::factory()->dosen()->create();
    $this->member = $this->submission->team->memberUsers->firstWhere('id', '!=', $this->submission->team->leader_id);
});

it('allows administrators to assign an active lecturer and limits monitoring access to participants', function () {
    $this->actingAs($this->admin)->post(route('pkm.monitoring.mentor', $this->submission), [
        'mentor_id' => $this->mentor->id,
    ])->assertRedirect();

    $this->actingAs($this->mentor)->get(route('pkm.monitoring.show', $this->submission))->assertOk();
    $this->actingAs($this->mentor)->get(route('pkm.monitoring.index'))->assertOk()->assertSee($this->submission->title);
    $this->actingAs($this->outsider)->get(route('pkm.monitoring.show', $this->submission))->assertForbidden();
    $this->actingAs($this->outsider)->get(route('pkm.monitoring.index'))->assertOk()->assertDontSee($this->submission->title);

    expect($this->submission->monitoringAssignments()->where('mentor_id', $this->mentor->id)->where('is_active', true)->exists())->toBeTrue();
});

it('records coaching, progress reports and private evidence with scoped follow-up', function () {
    $this->actingAs($this->admin)->post(route('pkm.monitoring.mentor', $this->submission), [
        'mentor_id' => $this->mentor->id,
    ])->assertRedirect();

    $this->actingAs($this->mentor)->post(route('pkm.monitoring.entries.store', $this->submission), [
        'kind' => 'finding',
        'title' => 'Perlu perbaikan rencana kegiatan',
        'severity' => 'medium',
        'body' => 'Jadwal kegiatan perlu dirinci.',
        'evidence' => [UploadedFile::fake()->create('catatan.pdf', 100, 'application/pdf')],
    ])->assertRedirect();

    $finding = PkmMonitoringEntry::where('submission_id', $this->submission->id)->where('kind', 'finding')->firstOrFail();
    expect($finding->evidence)->toHaveCount(1);
    Storage::disk('local')->assertExists($finding->evidence->first()->file_path);
    $this->actingAs($this->outsider)->get(route('pkm.monitoring.evidence.download', $finding->evidence->first()))->assertForbidden();
    $this->actingAs($this->member)->get(route('pkm.monitoring.evidence.download', $finding->evidence->first()))->assertOk();

    $this->actingAs($this->mentor)->post(route('pkm.monitoring.entries.store', $this->submission), [
        'kind' => 'milestone',
        'title' => 'Pengumpulan data',
        'due_at' => now()->addWeek()->format('Y-m-d\TH:i'),
    ])->assertRedirect();
    $milestone = PkmMonitoringEntry::where('submission_id', $this->submission->id)->where('kind', 'milestone')->firstOrFail();

    $this->actingAs($this->member)->post(route('pkm.monitoring.entries.store', $this->submission), [
        'kind' => 'progress_report',
        'title' => 'Progres bulan pertama',
        'body' => 'Pengumpulan data sudah berjalan.',
        'progress_percent' => 35,
        'parent_id' => $milestone->id,
    ])->assertRedirect();
    expect(PkmMonitoringEntry::where('kind', 'progress_report')->first()->parent_id)->toBe($milestone->id);

    $this->actingAs($this->member)->post(route('pkm.monitoring.entries.store', $this->submission), [
        'kind' => 'follow_up',
        'title' => 'Memperbarui jadwal',
        'parent_id' => $finding->id,
    ])->assertRedirect();

    $followUp = PkmMonitoringEntry::where('submission_id', $this->submission->id)->where('kind', 'follow_up')->firstOrFail();
    $this->actingAs($this->member)->post(route('pkm.monitoring.entries.complete', [$this->submission, $followUp]))->assertRedirect();
    expect($followUp->fresh()->status)->toBe('completed');
});

it('rejects inactive mentors and prevents members from recording coaching decisions', function () {
    $inactive = User::factory()->dosen()->inactive()->create();
    $this->actingAs($this->admin)->post(route('pkm.monitoring.mentor', $this->submission), [
        'mentor_id' => $inactive->id,
    ])->assertSessionHasErrors('mentor_id');

    $this->actingAs($this->member)->post(route('pkm.monitoring.entries.store', $this->submission), [
        'kind' => 'finding',
        'title' => 'Temuan',
        'severity' => 'high',
    ])->assertForbidden();

    expect($this->submission->monitoringEntries()->count())->toBe(0);
});
