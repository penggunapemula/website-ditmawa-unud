<?php

use App\Modules\PKM\Enums\PkmStatus;
use App\Models\Faculty;
use App\Models\StudyProgram;
use App\Models\User;
use App\Modules\PKM\Models\PkmPeriod;
use App\Modules\PKM\Models\PkmScheme;
use App\Modules\PKM\Models\PkmSubmission;
use App\Modules\PKM\Models\PkmTeam;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('local');
    $this->leader = User::factory()->mahasiswa()->create();
    $this->lecturer = User::factory()->dosen()->create();
    $this->scheme = PkmScheme::factory()->create(['min_members' => 3, 'max_members' => 4]);

    // Dosen pembimbing harus sefakultas dengan ketua dan menangani skema terpilih.
    $faculty = Faculty::create(['code' => 'FT', 'name' => 'Fakultas Teknik']);
    $prodi = StudyProgram::create(['faculty_id' => $faculty->id, 'code' => 'TI', 'name' => 'Teknologi Informasi', 'level' => 'S1']);
    $this->leader->studentProfile()->create(['nim' => '2508561999', 'study_program_id' => $prodi->id, 'entry_year' => 2025]);
    $this->lecturer->lecturerProfile()->create(['nidn' => '0011220001', 'faculty_id' => $faculty->id]);
    $this->scheme->lecturers()->attach($this->lecturer->id);
    $this->faculty = $faculty;
});

it('creates a team with leader, members and supervisor', function () {
    $members = User::factory()->mahasiswa()->count(2)->create();
    $period = PkmPeriod::factory()->create();

    $this->actingAs($this->leader)->post(route('pkm.mahasiswa.team.store'), [
        'name' => 'Tim Satu', 'period_id' => $period->id, 'scheme_id' => $this->scheme->id,
        'supervisor_id' => $this->lecturer->id, 'member_ids' => $members->pluck('id')->all(),
    ])->assertRedirect();

    $team = PkmTeam::firstOrFail();
    expect($team->members)->toHaveCount(3)->and($team->supervisors)->toHaveCount(1)->and($team->leader_id)->toBe($this->leader->id);
});

it('rejects wrong member count and closed periods', function () {
    $closed = PkmPeriod::factory()->closed()->create();
    $open = PkmPeriod::factory()->create();
    $base = ['name' => 'T', 'scheme_id' => $this->scheme->id, 'supervisor_id' => $this->lecturer->id];

    $this->actingAs($this->leader)->post(route('pkm.mahasiswa.team.store'), $base + ['period_id' => $closed->id, 'member_ids' => User::factory()->mahasiswa()->count(2)->create()->pluck('id')->all()])
        ->assertSessionHasErrors('period_id');
    $this->actingAs($this->leader)->post(route('pkm.mahasiswa.team.store'), $base + ['period_id' => $open->id, 'member_ids' => []])
        ->assertSessionHasErrors('member_ids');
    expect(PkmTeam::count())->toBe(0);
});

it('lets only the leader create and submit a proposal; notifies the supervisor', function () {
    $s = PkmSubmission::factory()->create();
    $team = $s->team;
    $member = $team->memberUsers->firstWhere('id', '!=', $team->leader_id);
    $s->documents()->create(['original_name' => 'p.pdf', 'file_path' => 'x/p.pdf', 'file_size' => 1]);

    $this->actingAs($member)->post(route('pkm.mahasiswa.submission.submit', $s))->assertForbidden();
    $this->actingAs($team->leader)->post(route('pkm.mahasiswa.submission.submit', $s))->assertRedirect();

    expect($s->fresh()->status)->toBe(PkmStatus::WaitingLecturer);
    expect($team->supervisorUsers->first()->notifications)->toHaveCount(1);
    expect($s->latestProposalVersion->locked_at)->not->toBeNull();
});

it('uploads a draft document for supervision', function () {
    $s = PkmSubmission::factory()->create();

    $this->actingAs($s->team->leader)->put(route('pkm.mahasiswa.submission.update', $s), [
        'title' => 'Judul Baru', 'abstract' => 'Abstrak', 'type' => 'draft', 'change_note' => 'Memperbarui latar belakang.',
        'documents' => [UploadedFile::fake()->create('draft.pdf', 200, 'application/pdf')],
    ])->assertRedirect();

    expect($s->fresh()->title)->toBe('Judul Baru')->and($s->documents)->toHaveCount(1)
        ->and($s->proposalVersions)->toHaveCount(1)
        ->and($s->latestProposalVersion->change_note)->toBe('Memperbarui latar belakang.')
        ->and($s->latestProposalVersion->documents)->toHaveCount(1);
});
