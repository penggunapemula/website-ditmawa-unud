<?php

use Illuminate\Support\Facades\DB;

beforeEach(fn () => config(['services.gemini.key' => null, 'services.groq.key' => null]));

function kirim(string $body, string $mode = 'operator', ?string $client = null)
{
    return test()->postJson('/live-chat/pesan', array_filter(['body' => $body, 'mode' => $mode, 'client_id' => $client]))->assertOk();
}

it('tidak menggandakan pesan yang dikirim ulang', function () {
    kirim('Halo', 'ai', 'abcdefgh-1');
    kirim('Halo', 'ai', 'abcdefgh-1')->assertJsonCount(2, 'messages');
    expect(DB::table('live_chat_messages')->count())->toBe(2);
});

it('hanya memperlihatkan percakapan milik sesi sendiri', function () {
    $lain = DB::table('live_chats')->insertGetId(['name' => 'Orang lain', 'mode' => 'operator', 'created_at' => now(), 'updated_at' => now()]);
    $pesan = DB::table('live_chat_messages')->insertGetId(['live_chat_id' => $lain, 'sender' => 'ai', 'body' => 'Rahasia', 'created_at' => now(), 'updated_at' => now()]);

    $this->getJson('/live-chat/pesan?after=0&chat='.$lain)->assertOk()->assertJsonCount(0, 'messages');
    kirim('Halo')->assertJsonCount(1, 'messages')->assertDontSee('Rahasia');
    $this->postJson('/live-chat/nilai', ['id' => $pesan, 'helpful' => true])->assertNotFound();
});

it('menghitung pesan belum dibaca untuk pengunjung', function () {
    kirim('Halo');
    $chat = DB::table('live_chats')->value('id');
    $first = DB::table('live_chat_messages')->value('id');
    $this->actingAs(operator())->postJson(route('live-chat.reply', $chat), ['body' => 'Siap dibantu'])->assertOk();
    auth()->logout();

    $this->getJson('/live-chat/pesan?after='.$first)->assertJsonPath('unread', 1)->assertJsonCount(1, 'messages');
    $this->getJson('/live-chat/pesan?read=1')->assertJsonPath('unread', 0);
    $this->getJson('/live-chat/pesan')->assertJsonPath('unread', 0);
});

it('menyimpan penilaian jawaban asisten', function () {
    $id = kirim('surat beasiswa', 'ai')->json('messages.1.id');
    $this->postJson('/live-chat/nilai', ['id' => $id, 'helpful' => false])->assertOk();
    expect(DB::table('live_chat_messages')->where('id', $id)->value('helpful'))->toEqual(0);
});

it('menyaring daftar operator dan menandai selesai', function () {
    kirim('Pertanyaan tentang wisuda 100%');
    $chat = DB::table('live_chats')->value('id');
    $this->actingAs(operator());
    $list = fn (string $query) => $this->getJson(route('live-chat.operator.chats').$query)->assertOk();

    $list('?filter=belum')->assertJsonCount(1, 'chats')->assertJsonPath('chats.0.unread', 1)->assertJsonPath('waiting', 1);
    expect($list('')->json('chats.0.waiting_since'))->not->toBeNull();
    $list('?q=wisuda')->assertJsonCount(1, 'chats');
    $list('?q=%25')->assertJsonCount(1, 'chats');
    $list('?q=_zz')->assertJsonCount(0, 'chats');

    $this->getJson(route('live-chat.operator.messages', $chat))->assertOk();
    $list('')->assertJsonPath('unread', 0);
    $this->postJson(route('live-chat.status', $chat), ['status' => 'selesai'])->assertJsonPath('chat.status', 'selesai');
    $list('?filter=belum')->assertJsonCount(0, 'chats');
    $list('?filter=selesai')->assertJsonCount(1, 'chats');
    $this->postJson(route('live-chat.status', $chat), ['status' => 'aktif'])->assertJsonPath('chat.status', 'aktif');
});

it('membuka kembali percakapan selesai saat pengunjung menulis lagi', function () {
    kirim('Halo');
    DB::table('live_chats')->update(['status' => 'selesai']);
    kirim('Masih ada pertanyaan');
    expect(DB::table('live_chats')->value('status'))->toBe('aktif');
});

it('tidak menggandakan balasan operator', function () {
    kirim('Halo');
    $chat = DB::table('live_chats')->value('id');
    $this->actingAs(operator());
    $this->postJson(route('live-chat.reply', $chat), ['body' => 'Ya', 'client_id' => 'balasan-0001'])->assertOk();
    $this->postJson(route('live-chat.reply', $chat), ['body' => 'Ya', 'client_id' => 'balasan-0001'])->assertOk()->assertJsonCount(2, 'messages');
});

it('mengelola template balasan cepat', function () {
    $this->actingAs(operator());
    $id = $this->postJson(route('live-chat.template.store'), ['title' => 'Salam', 'body' => 'Halo, ada yang bisa dibantu?'])->assertOk()->json('template.id');
    $this->putJson(route('live-chat.template.update', $id), ['title' => 'Salam baru', 'body' => 'Halo'])->assertOk();
    $this->get(route('live-chat.inbox'))->assertSee('Salam baru');
    $this->deleteJson(route('live-chat.template.destroy', $id))->assertOk();
    expect(DB::table('live_chat_templates')->count())->toBe(0);
});

it('menutup fitur operator bagi pengunjung', function () {
    $this->postJson(route('live-chat.template.store'), ['title' => 'x', 'body' => 'y'])->assertUnauthorized();
    $this->getJson(route('live-chat.operator.chats'))->assertUnauthorized();
    $this->postJson('/live-chat/operator/1/status', ['status' => 'selesai'])->assertUnauthorized();
});

it('tidak menghapus percakapan lama saat migrasi dibatalkan dan diulang', function () {
    kirim('Pesan lama');
    $migration = require database_path('migrations/2027_01_06_000000_upgrade_live_chat.php');
    $migration->down();
    $migration->up();
    expect(DB::table('live_chat_messages')->value('body'))->toBe('Pesan lama');
    expect((int) DB::table('live_chats')->value('operator_read_id'))->toBeGreaterThan(0);
});
