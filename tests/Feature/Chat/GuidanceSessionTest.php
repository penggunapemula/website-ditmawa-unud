<?php

use App\Modules\Chat\Enums\GuidanceStatus;
use App\Models\User;
use App\Modules\Chat\Models\GuidanceSession;
use App\Modules\Prestasi\Models\Achievement;

beforeEach(function () {
    $this->withoutVite();
    $this->student = User::factory()->mahasiswa()->create();
    $this->lecturer = User::factory()->dosen()->create();
    $this->stranger = User::factory()->dosen()->create();
    Achievement::factory()->create(['student_id' => $this->student->id, 'supervisor_id' => $this->lecturer->id]);
});

function requestGuidance(array $over = [])
{
    $t = test();

    return $t->actingAs($t->student)->post(route('guidance.store'), array_merge([
        'lecturer_id' => $t->lecturer->id, 'topic' => 'Revisi bab 3', 'agenda' => 'Metode penelitian', 'mode' => 'offline',
        'location' => 'Ruang dosen', 'proposed_at' => now()->addDays(2)->format('Y-m-d\TH:i'),
    ], $over));
}

it('lets a student request guidance only from their own supervisor', function () {
    requestGuidance()->assertSessionHasNoErrors()->assertRedirect(route('guidance.index', ['tab' => 'menunggu']));
    expect(GuidanceSession::first())->status->toBe(GuidanceStatus::Requested);
    expect($this->lecturer->notifications)->toHaveCount(1);

    requestGuidance(['lecturer_id' => $this->stranger->id])->assertSessionHasErrors('lecturer_id');
    requestGuidance(['lecturer_id' => User::factory()->admin()->create()->id])->assertSessionHasErrors('lecturer_id'); // bukan dosen
    requestGuidance(['proposed_at' => now()->subDay()->format('Y-m-d\TH:i')])->assertSessionHasErrors('proposed_at');
    expect(GuidanceSession::count())->toBe(1);
});

it('runs the full cycle: accept, then complete into the logbook', function () {
    requestGuidance();
    $s = GuidanceSession::firstOrFail();

    $this->actingAs($this->lecturer)->post(route('guidance.accept', $s), ['location' => 'Lab AI', 'note' => 'Bawa draf'])->assertRedirect();
    expect($s->refresh())->status->toBe(GuidanceStatus::Scheduled)->and($s->location)->toBe('Lab AI')->and($s->scheduled_at)->not->toBeNull();
    expect($this->student->notifications->pluck('data.title'))->toContain('Bimbingan disetujui');

    $this->actingAs($this->lecturer)->post(route('guidance.complete', $s), ['result_notes' => 'Metode sudah sesuai, perbaiki sampel.', 'next_steps' => 'Kirim revisi minggu depan'])->assertRedirect();
    expect($s->refresh())->status->toBe(GuidanceStatus::Completed)->and($s->result_notes)->toContain('sampel');

    $html = $this->actingAs($this->student)->get(route('guidance.index', ['tab' => 'logbook']))->assertOk()->getContent();
    expect($html)->toContain('Hasil bimbingan')->toContain('Kirim revisi minggu depan');
});

it('requires a reason to reject and notifies the student', function () {
    requestGuidance();
    $s = GuidanceSession::firstOrFail();

    $this->actingAs($this->lecturer)->post(route('guidance.reject', $s), ['note' => ''])->assertSessionHasErrors('note');
    $this->actingAs($this->lecturer)->post(route('guidance.reject', $s), ['note' => 'Sedang dinas luar kota'])->assertRedirect();
    expect($s->refresh())->status->toBe(GuidanceStatus::Rejected);
    expect($this->student->notifications->pluck('data.message')->join(' '))->toContain('dinas luar kota');
});

it('blocks other users from deciding on or reading a session', function () {
    requestGuidance();
    $s = GuidanceSession::firstOrFail();

    $this->actingAs($this->stranger)->post(route('guidance.accept', $s))->assertForbidden();        // dosen lain
    $this->actingAs($this->student)->post(route('guidance.accept', $s))->assertForbidden();         // mahasiswa tidak boleh memutuskan
    $this->actingAs($this->student)->post(route('guidance.complete', $s), ['result_notes' => str_repeat('x', 12)])->assertForbidden();
    $this->actingAs($this->stranger)->post(route('guidance.cancel', $s))->assertForbidden();
    $this->actingAs(User::factory()->admin()->create())->get(route('guidance.index'))->assertForbidden();
    $this->actingAs(User::factory()->mahasiswa()->create())->post(route('guidance.cancel', $s))->assertForbidden();
    expect($s->refresh())->status->toBe(GuidanceStatus::Requested);
});

it('prevents invalid transitions and lets both parties cancel open sessions', function () {
    requestGuidance();
    $s = GuidanceSession::firstOrFail();

    // Tidak bisa diselesaikan sebelum terjadwal.
    $this->actingAs($this->lecturer)->post(route('guidance.complete', $s), ['result_notes' => str_repeat('x', 12)])->assertSessionHasErrors('status');
    $this->actingAs($this->lecturer)->post(route('guidance.accept', $s));
    // Tidak bisa diterima dua kali.
    $this->actingAs($this->lecturer)->post(route('guidance.accept', $s))->assertSessionHasErrors('status');

    $this->actingAs($this->student)->post(route('guidance.cancel', $s))->assertRedirect();
    expect($s->refresh())->status->toBe(GuidanceStatus::Cancelled);
    $this->actingAs($this->student)->post(route('guidance.cancel', $s))->assertForbidden();           // sudah final
    expect($this->lecturer->notifications->pluck('data.title'))->toContain('Bimbingan dibatalkan');
});

it('renders guidance pages for both roles and the PKM team filter', function () {
    requestGuidance();
    foreach ([$this->student, $this->lecturer] as $u) {
        foreach (['akan-datang', 'menunggu', 'logbook', 'semua'] as $tab) {
            $this->actingAs($u)->get(route('guidance.index', ['tab' => $tab]))->assertOk();
        }
    }
    $this->actingAs($this->student)->get(route('guidance.create'))->assertOk()->assertSee('Dosen pembimbing');
    $this->actingAs($this->lecturer)->get(route('guidance.create'))->assertForbidden();
    // Dosen melihat tombol keputusan.
    $this->actingAs($this->lecturer)->get(route('guidance.index', ['tab' => 'menunggu']))->assertSee('Terima')->assertSee('Revisi bab 3');
});

it('shows a student without a supervisor an explanatory empty state', function () {
    $lonely = User::factory()->mahasiswa()->create();
    $this->actingAs($lonely)->get(route('guidance.create'))->assertOk()->assertSee('Belum ada dosen pembimbing');
    $this->actingAs($lonely)->get(route('chat.create'))->assertOk()->assertSee('Belum ada dosen pembimbing')->assertDontSee('Bantuan Admin');
});
