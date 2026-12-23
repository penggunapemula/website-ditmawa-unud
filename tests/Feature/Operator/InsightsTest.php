<?php

use App\Models\Competition;
use App\Models\CompetitionRegistration;
use App\Models\User;
use Illuminate\Support\Facades\DB;

it('restricts operator reports to admins', function () {
    $this->get(route('operator.reports.index'))->assertRedirect('/');
    $this->actingAs(User::factory()->mahasiswa()->create())
        ->get(route('operator.reports.index'))
        ->assertForbidden();
});

it('filters operator reports by program and exports a PDF', function () {
    $admin = User::factory()->admin()->create();
    $student = User::factory()->mahasiswa()->create();
    $p2mw = Competition::create([
        'name' => 'P2MW',
        'year' => now()->year,
        'level' => 'Nasional',
        'mode' => 'tim',
        'open_at' => today()->subMonth(),
        'close_at' => today()->addMonth(),
        'target' => 10,
    ]);
    Competition::create([
        'name' => 'Pilmapres',
        'year' => now()->year,
        'level' => 'Nasional',
        'mode' => 'individu',
        'open_at' => today()->subMonth(),
        'close_at' => today()->addMonth(),
        'target' => 10,
    ]);
    CompetitionRegistration::create([
        'competition_id' => $p2mw->id,
        'user_id' => $student->id,
        'title' => 'Inovasi mahasiswa',
        'file_path' => 'proposals/p2mw.pdf',
        'history' => [],
    ]);

    $this->actingAs($admin)
        ->get(route('operator.reports.index', ['period' => 6, 'category' => 'p2mw']))
        ->assertOk()
        ->assertSee('Pendaftaran P2MW')
        ->assertSee('6 bulan terakhir', false)
        ->assertDontSee('Pendaftaran Pilmapres');

    $response = $this->get(route('operator.reports.export', ['period' => 6, 'category' => 'p2mw']));
    $response->assertOk()->assertHeader('content-type', 'application/pdf');
    expect(substr($response->streamedContent(), 0, 5))->toBe('%PDF-');
});

it('renders the operator dashboard and live-chat inbox for admins', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->get(route('operator.dashboard'))
        ->assertOk()
        ->assertSee('Dashboard CMS')
        ->assertSee(route('operator.reports.index'));

    $this->get(route('live-chat.inbox'))
        ->assertOk()
        ->assertSee('Percakapan terbaru')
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

    $this->actingAs(User::factory()->mahasiswa()->create())
        ->get(route('live-chat.operator.messages', $chat))
        ->assertForbidden();
    $this->get(route('live-chat.operator.chats'))->assertForbidden();

    $this->actingAs(User::factory()->admin()->create());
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
    $this->actingAs(User::factory()->admin()->create())
        ->get(route('operator.reports.index', ['period' => 3, 'category' => 'lainnya']))
        ->assertSessionHasErrors(['period', 'category']);
});
