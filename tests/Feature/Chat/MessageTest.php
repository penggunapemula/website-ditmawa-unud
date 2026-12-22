<?php

use App\Models\User;
use App\Modules\Chat\Events\MessageSent;
use App\Modules\Chat\Models\Conversation;
use App\Modules\Chat\Models\MessageAttachment;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('local');
    $this->a = User::factory()->mahasiswa()->create();
    $this->b = User::factory()->admin()->create();
    $this->c = Conversation::create(['type' => 'bantuan_admin', 'created_by' => $this->a->id]);
    $this->c->participants()->createMany([['user_id' => $this->a->id], ['user_id' => $this->b->id]]);
});

it('stores a message, notifies the recipient, broadcasts, and tracks read state', function () {
    Event::fake([MessageSent::class]);

    $this->actingAs($this->a)->postJson(route('chat.message.store', $this->c), ['body' => 'Halo admin'])->assertCreated();

    expect($this->c->messages)->toHaveCount(1);
    expect($this->b->notifications)->toHaveCount(1)->and($this->a->notifications)->toHaveCount(0);
    Event::assertDispatched(MessageSent::class);

    $this->actingAs($this->b)->get(route('chat.show', $this->c))->assertOk()->assertSee('Halo admin');
    expect($this->c->participants()->where('user_id', $this->b->id)->first()->last_read_at)->not->toBeNull();
});

it('stores attachments privately and serves them only to participants', function () {
    $this->actingAs($this->a)->post(route('chat.message.store', $this->c), [
        'attachments' => [UploadedFile::fake()->create('bukti.pdf', 50, 'application/pdf')],
    ])->assertRedirect();

    $att = MessageAttachment::firstOrFail();
    Storage::disk('local')->assertExists($att->file_path);

    $this->actingAs($this->b)->get(route('chat.attachment.download', $att))->assertOk();
    $this->actingAs(User::factory()->admin()->create())->get(route('chat.attachment.download', $att))->assertForbidden();
});

it('requires a body or an attachment', function () {
    $this->actingAs($this->a)->postJson(route('chat.message.store', $this->c), [])->assertUnprocessable();
});

it('polls only new messages and blocks sending after completion while keeping history', function () {
    $m1 = $this->c->messages()->create(['sender_id' => $this->a->id, 'body' => 'satu', 'sent_at' => now()]);
    $this->c->messages()->create(['sender_id' => $this->b->id, 'body' => 'dua', 'sent_at' => now()]);

    $this->actingAs($this->a)->getJson(route('chat.message.index', [$this->c, 'after' => $m1->id]))
        ->assertOk()->assertJsonPath('count', 1);

    $this->actingAs($this->b)->patch(route('chat.complete', $this->c))->assertRedirect();
    $this->actingAs($this->a)->post(route('chat.message.store', $this->c), ['body' => 'lagi'])->assertForbidden();
    $this->actingAs($this->a)->get(route('chat.show', $this->c))->assertOk()->assertSee('satu');
});
