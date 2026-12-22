<?php

namespace Tests\Feature;

use App\Models\{Competition, CompetitionRegistration, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompetitionDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_owner_can_fill_program_details(): void
    {
        [$owner, $other] = User::factory()->count(2)->create(['role' => 'mahasiswa']);
        $competition = Competition::create(['name' => 'P2MW', 'year' => 2027, 'open_at' => today(), 'close_at' => today(), 'target' => 1]);
        $reg = CompetitionRegistration::create(['competition_id' => $competition->id, 'user_id' => $owner->id, 'title' => 'Uji', 'file_path' => 'x.pdf', 'status' => 'SUBMITTED_INTERNAL', 'history' => []]);
        $url = route('competitions.details', $reg);

        $this->actingAs($owner)->get($url)->assertOk()->assertSee('Nama usaha');
        $this->actingAs($owner)->put($url, ['details' => ['nama_usaha' => 'Kopi']])->assertRedirect();
        $this->assertSame('Kopi', $reg->fresh()->details['nama_usaha']);
        $this->actingAs($other)->get($url)->assertForbidden();

        $this->actingAs($owner)->post(route('competitions.members.add', $reg), ['email' => $other->email])->assertSessionHasNoErrors();
        $this->actingAs($owner)->post(route('competitions.members.add', $reg), ['email' => $other->email])->assertSessionHasErrors('email');
        $this->actingAs($other)->get($url)->assertOk();
        $this->actingAs($owner)->post(route('competitions.reports.add', $reg), ['note' => 'Minggu 1'])->assertSessionHasNoErrors();
        $this->actingAs($owner)->post(route('competitions.reports.add', $reg), ['note' => 'x', 'percent' => 60, 'evidence' => \Illuminate\Http\UploadedFile::fake()->create('a.pdf', 5, 'application/pdf')])->assertSessionHasErrors('percent');
        $this->actingAs($other)->post(route('competitions.reports.add', $reg), ['note' => 'x'])->assertForbidden();
    }
}
