<?php

use App\Models\Faculty;
use App\Models\StudyProgram;
use App\Models\User;
use App\Modules\PKM\Models\PkmPeriod;
use App\Modules\PKM\Models\PkmScheme;
use App\Modules\PKM\Models\PkmTeam;

beforeEach(function () {
    $this->withoutVite();
    $this->ft = Faculty::create(['code' => 'FT', 'name' => 'Fakultas Teknik']);
    $this->fk = Faculty::create(['code' => 'FK', 'name' => 'Fakultas Kedokteran']);
    $prodi = StudyProgram::create(['faculty_id' => $this->ft->id, 'code' => 'TI', 'name' => 'Teknologi Informasi', 'level' => 'S1']);
    $this->leader = User::factory()->mahasiswa()->create();
    $this->leader->studentProfile()->create(['nim' => '2508561001', 'study_program_id' => $prodi->id, 'entry_year' => 2025]);
    $this->kc = PkmScheme::factory()->create(['code' => 'PKM-KC', 'min_members' => 3, 'max_members' => 3]);
    $this->gft = PkmScheme::factory()->create(['code' => 'PKM-GFT', 'min_members' => 3, 'max_members' => 3]);
    $this->period = PkmPeriod::factory()->create();
    $this->members = User::factory()->mahasiswa()->count(2)->create()->pluck('id')->all();

    $make = function (Faculty $f, array $schemes, bool $active = true) {
        $u = User::factory()->dosen()->create(['is_active' => $active]);
        $u->lecturerProfile()->create(['nidn' => fake()->unique()->numerify('##########'), 'faculty_id' => $f->id, 'expertise' => 'AI']);
        $u->pkmSchemes()->attach($schemes);

        return $u;
    };
    $this->okKc = $make($this->ft, [$this->kc->id]);              // sefakultas + skema KC
    $this->okBoth = $make($this->ft, [$this->kc->id, $this->gft->id]);
    $this->otherFaculty = $make($this->fk, [$this->kc->id]);      // skema cocok, beda fakultas
    $this->wrongScheme = $make($this->ft, [$this->gft->id]);      // fakultas cocok, skema beda
    $this->inactive = $make($this->ft, [$this->kc->id], false);
});

function createTeam(?User $lecturer, ?PkmScheme $scheme = null)
{
    $t = test();

    return $t->actingAs($t->leader)->post(route('pkm.mahasiswa.team.store'), [
        'name' => 'Tim Uji', 'period_id' => $t->period->id, 'scheme_id' => ($scheme ?? $t->kc)->id,
        'supervisor_id' => $lecturer?->id, 'member_ids' => $t->members,
    ]);
}

it('accepts only supervisors of the same faculty who handle the chosen scheme', function () {
    createTeam($this->okKc)->assertSessionHasNoErrors()->assertRedirect();
    expect(PkmTeam::count())->toBe(1);
});

it('rejects lecturers from another faculty, without the scheme, or inactive', function () {
    createTeam($this->otherFaculty)->assertSessionHasErrors('supervisor_id');
    createTeam($this->wrongScheme)->assertSessionHasErrors('supervisor_id');       // handles GFT, not KC
    createTeam($this->inactive)->assertSessionHasErrors('supervisor_id');
    createTeam($this->okKc, $this->gft)->assertSessionHasErrors('supervisor_id');  // okKc tidak menangani GFT
    createTeam(null)->assertSessionHasErrors('supervisor_id');
    expect(PkmTeam::count())->toBe(0);

    createTeam($this->okBoth, $this->gft)->assertSessionHasNoErrors();
    expect(PkmTeam::count())->toBe(1);
});

it('offers the form only the eligible lecturers per scheme', function () {
    $html = $this->actingAs($this->leader)->get(route('pkm.mahasiswa.team.create'))->assertOk()->getContent();
    preg_match('#<script type="application/json" id="lecturers-by-scheme">(.*?)</script>#s', $html, $m);
    $map = json_decode(html_entity_decode($m[1]), true);

    $kcIds = collect($map[$this->kc->id])->pluck('id')->sort()->values()->all();
    $gftIds = collect($map[$this->gft->id])->pluck('id')->sort()->values()->all();
    expect($kcIds)->toBe(collect([$this->okKc->id, $this->okBoth->id])->sort()->values()->all())
        ->and($gftIds)->toBe(collect([$this->okBoth->id, $this->wrongScheme->id])->sort()->values()->all())
        ->and($map[$this->kc->id][0])->toHaveKeys(['id', 'name', 'nidn', 'expertise']);
});

it('lets admin assign schemes to a lecturer', function () {
    $admin = User::factory()->admin()->create();
    $lecturer = $this->wrongScheme;

    $this->actingAs($admin)->put(route('admin.users.update', $lecturer), [
        'name' => $lecturer->name, 'email' => $lecturer->email, 'role' => 'dosen', 'is_active' => 1, 'faculty_id' => $this->ft->id,
        'expertise' => 'Data science', 'pkm_scheme_ids' => [$this->kc->id],
    ])->assertSessionHasNoErrors();

    expect($lecturer->fresh()->pkmSchemes->pluck('id')->all())->toBe([$this->kc->id])
        ->and($lecturer->fresh()->lecturerProfile->expertise)->toBe('Data science');
    createTeam($lecturer->fresh())->assertSessionHasNoErrors();
});

it('renders the scheme select with the id the supervisor filter script depends on', function () {
    $html = $this->actingAs($this->leader)->get(route('pkm.mahasiswa.team.create'))->assertOk()->getContent();
    expect(substr_count($html, 'id="scheme-select"'))->toBe(1)
        ->and(substr_count($html, 'id="scheme_id"'))->toBe(0)
        ->and($html)->toContain('for="scheme-select"')
        ->and($html)->toContain('id="supervisor_id"');
});
