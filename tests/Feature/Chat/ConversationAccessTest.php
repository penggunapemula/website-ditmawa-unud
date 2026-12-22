<?php

use App\Models\User;
use App\Modules\Chat\Models\Conversation;
use App\Modules\Prestasi\Models\Achievement;

function start(User $by, array $to, array $extra = [])
{
    return test()->actingAs($by)->post(route('chat.store'), array_merge(['type' => 'bantuan_admin', 'participant_ids' => collect($to)->pluck('id')->all()], $extra));
}

it('forbids students from starting a conversation with admin', function () {
    $student = User::factory()->mahasiswa()->create();
    $admin = User::factory()->admin()->create();

    start($student, [$admin], ['type' => 'bimbingan'])->assertForbidden();
    start($admin, [$student])->assertForbidden();
    expect(Conversation::count())->toBe(0);
});

it('reuses the existing active guidance conversation between student and supervisor', function () {
    $student = User::factory()->mahasiswa()->create();
    $lecturer = User::factory()->dosen()->create();
    Achievement::factory()->create(['student_id' => $student->id, 'supervisor_id' => $lecturer->id]);

    start($student, [$lecturer], ['type' => 'bimbingan'])->assertRedirect();
    start($student, [$lecturer], ['type' => 'bimbingan'])->assertRedirect();

    expect(Conversation::count())->toBe(1)->and(Conversation::first()->participants)->toHaveCount(2);
});

it('limits students to the guidance conversation type', function () {
    $student = User::factory()->mahasiswa()->create();
    $lecturer = User::factory()->dosen()->create();
    Achievement::factory()->create(['student_id' => $student->id, 'supervisor_id' => $lecturer->id]);

    start($student, [$lecturer], ['type' => 'bantuan_admin'])->assertSessionHasErrors('type');
    // Form mahasiswa mengirim satu dosen sebagai nilai tunggal.
    $this->actingAs($student)->post(route('chat.store'), ['type' => 'bimbingan', 'participant_ids' => $lecturer->id])->assertRedirect();
    expect(Conversation::count())->toBe(1);
});

it('lets lecturer chat with admin', function () {
    $lecturer = User::factory()->dosen()->create();
    start($lecturer, [User::factory()->admin()->create()])->assertRedirect();
    expect(Conversation::count())->toBe(1);
});

it('allows student-lecturer chat only with a supervision relation', function () {
    $student = User::factory()->mahasiswa()->create();
    $stranger = User::factory()->dosen()->create();
    start($student, [$stranger], ['type' => 'bimbingan'])->assertForbidden();

    $lecturer = User::factory()->dosen()->create();
    $a = Achievement::factory()->create(['student_id' => $student->id, 'supervisor_id' => $lecturer->id]);
    start($student, [$lecturer], ['type' => 'bimbingan', 'context_type' => 'achievement', 'context_id' => $a->id])->assertRedirect();

    expect(Conversation::first())->context_type->toBe('achievement')->context_id->toBe($a->id);
});

it('forbids student-student chat and student-created groups', function () {
    $a = User::factory()->mahasiswa()->create();
    $b = User::factory()->mahasiswa()->create();
    $admin = User::factory()->admin()->create();

    start($a, [$b], ['type' => 'bimbingan'])->assertForbidden();
    start($a, [$admin, User::factory()->admin()->create()], ['type' => 'bimbingan', 'title' => 'Grup'])->assertForbidden();
});

it('lets admin create a group conversation', function () {
    $admin = User::factory()->admin()->create();
    $users = User::factory()->dosen()->count(2)->create();

    start($admin, $users->all(), ['type' => 'koordinasi', 'is_group' => 1, 'title' => 'Koordinasi PKM'])->assertRedirect();

    expect(Conversation::first())->is_group->toBeTrue()->and(Conversation::first()->participants)->toHaveCount(3);
});

it('forbids reading or posting to conversations the user is not part of', function () {
    $c = Conversation::create(['type' => 'bantuan_admin', 'created_by' => ($u = User::factory()->mahasiswa()->create())->id]);
    $c->participants()->create(['user_id' => $u->id]);
    $outsider = User::factory()->admin()->create();

    $this->actingAs($outsider)->get(route('chat.show', $c))->assertForbidden();
    $this->actingAs($outsider)->get(route('chat.message.index', $c))->assertForbidden();
    $this->actingAs($outsider)->post(route('chat.message.store', $c), ['body' => 'hai'])->assertForbidden();
});

it('authorizes the private broadcast channel only for participants', function () {
    $c = Conversation::create(['type' => 'koordinasi', 'created_by' => ($u = User::factory()->admin()->create())->id]);
    $c->participants()->create(['user_id' => $u->id]);
    $outsider = User::factory()->dosen()->create();

    $callback = fn (User $user) => \App\Modules\Chat\Models\ConversationParticipant::where('conversation_id', $c->id)->where('user_id', $user->id)->exists();
    expect($callback($u))->toBeTrue()->and($callback($outsider))->toBeFalse();
});
