<?php

use App\Models\Aspiration;
use App\Modules\Prestasi\Models\Achievement;
use App\Modules\Prestasi\Models\AchievementCategory;
use App\Modules\Prestasi\Models\AchievementLevel;
use Illuminate\Support\Facades\DB;

it('mengirim aspirasi, melacaknya, lalu menampilkan balasan', function () {
    $this->post('/aspirasi', ['category' => Aspiration::CATEGORIES[0], 'body' => 'Mohon tambah ruang diskusi.'])->assertSessionHas('ticket');
    $ticket = session('ticket');
    $item = Aspiration::first();

    $this->actingAs(operator())->put(route('operator.aspirations.update', $item), ['status' => 'Selesai', 'reply' => 'Sudah diproses.'])->assertRedirect();
    auth()->logout();

    $this->post('/aspirasi/lacak', ['ticket' => $ticket['ticket'], 'secret' => $ticket['secret']])->assertSee('Sudah diproses.');
    $this->post('/aspirasi/lacak', ['ticket' => $ticket['ticket'], 'secret' => 'salah'])->assertDontSee('Sudah diproses.');
});

it('membatasi pengiriman aspirasi beruntun', function () {
    foreach (range(1, 5) as $i) {
        $response = $this->post('/aspirasi', ['category' => Aspiration::CATEGORIES[0], 'body' => 'Pesan uji yang cukup panjang.']);
    }

    $response->assertTooManyRequests();
});

it('tidak menampilkan NIM pada halaman publik', function () {
    $this->seed();
    $item = Achievement::forceCreate([
        'title' => 'Juara Uji', 'participant_name' => 'Peserta Uji', 'nim' => '2299999999', 'student_id' => operator()->id, 'status' => 'approved', 'published_at' => now(),
        'event_date' => '2026-03-01', 'organizer' => 'Panitia', 'description' => 'Uraian',
        'category_id' => AchievementCategory::value('id'), 'level_id' => AchievementLevel::value('id'),
    ]);

    foreach (['/prestasi-publik', route('prestasi.public.show', $item), '/pencarian?q=Juara', '/statistik', '/statistik/csv'] as $url) {
        $this->get($url)->assertOk()->assertDontSee('2299999999');
    }
});

it('menyimpan percakapan live chat dan balasan operator', function () {
    $this->postJson('/live-chat/pesan', ['body' => 'Halo', 'mode' => 'operator'])->assertOk()->assertJsonPath('messages.0.body', 'Halo');
    $chat = DB::table('live_chats')->value('id');

    $this->actingAs(operator())->post(route('live-chat.reply', $chat), ['body' => 'Halo juga'])->assertRedirect();
    $this->getJson(route('live-chat.operator.messages', $chat))->assertJsonPath('messages.1.body', 'Halo juga');
});

it('mencatat umpan balik halaman', function () {
    $this->postJson('/umpan-balik', ['path' => '/faq', 'helpful' => true])->assertOk();
    $this->assertDatabaseHas('page_feedback', ['path' => '/faq']);
});
