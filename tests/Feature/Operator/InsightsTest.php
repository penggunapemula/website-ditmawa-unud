<?php

use App\Models\User;
use Illuminate\Support\Facades\DB;

it('restricts operator reports to admins', function () {
    $this->get(route('operator.reports.index'))->assertRedirect(route('operator.login'));
    $this->actingAs(User::factory()->create(['role' => 'mahasiswa']))
        ->get(route('operator.reports.index'))
        ->assertForbidden();
});

it('filters operator reports by type and exports a PDF', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('operator.reports.index', ['jenis' => 'p2mw', 'tahun' => now()->year]))
        ->assertOk()
        ->assertSee('Peserta P2MW')
        ->assertViewHas('period', 'Tahun '.now()->year)
        ->assertViewHas('only', 'p2mw');

    $response = $this->get(route('operator.reports.export', ['jenis' => 'p2mw']));
    $response->assertOk()->assertHeader('content-type', 'application/pdf');
    expect(substr($response->getContent(), 0, 5))->toBe('%PDF-');
});

it('renders the operator dashboard and live-chat inbox for admins', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('operator.dashboard'))
        ->assertOk()
        ->assertSee('Perlu ditindaklanjuti')
        ->assertSee(route('operator.reports.index'));

    $this->get(route('live-chat.inbox'))
        ->assertOk()
        ->assertSee('Belum ada percakapan');
});

it('refreshes operator messages and permits admin replies', function () {
    $chat = DB::table('live_chats')->insertGetId([
        'name' => 'Mahasiswa',
        'mode' => 'operator',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    DB::table('live_chat_messages')->insert([
        'live_chat_id' => $chat,
        'sender' => 'user',
        'body' => 'Bagaimana cara mendaftar PKM?',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->actingAs(User::factory()->create(['role' => 'mahasiswa']))
        ->get(route('live-chat.operator.messages', $chat))
        ->assertForbidden();
    $this->get(route('live-chat.operator.chats'))->assertForbidden();

    $this->actingAs(User::factory()->create());
    $this->get(route('live-chat.operator.chats'))
        ->assertOk()
        ->assertJsonPath('chats.0.name', 'Mahasiswa');
    $this->get(route('live-chat.operator.messages', $chat))
        ->assertOk()
        ->assertJsonPath('messages.0.body', 'Bagaimana cara mendaftar PKM?');
    $this->post(route('live-chat.reply', $chat), ['body' => 'Silakan lihat panduan pada halaman layanan.'])
        ->assertRedirect(route('live-chat.inbox', ['chat' => $chat]));

    $this->get(route('live-chat.operator.messages', $chat))
        ->assertJsonPath('messages.1.sender', 'operator')
        ->assertJsonPath('messages.1.body', 'Silakan lihat panduan pada halaman layanan.');
});

it('rejects unsupported report filters', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('operator.reports.index', ['tahun' => 1, 'jenis' => 'lainnya']))
        ->assertSessionHasErrors(['tahun', 'jenis']);
});
