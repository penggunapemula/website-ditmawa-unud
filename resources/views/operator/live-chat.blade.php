@extends('layouts.app')
@section('title', 'Live Chat')
@section('content')
@php($zone = config('app.timezone'))
<div class="ib" data-inbox data-view="{{ $active ? 'chat' : 'list' }}" data-base="{{ route('live-chat.inbox') }}" data-active="{{ $active['id'] ?? '' }}">
    <section class="panel ib-list" aria-label="Daftar percakapan">
        <label class="sr-only" for="ib-q">Cari percakapan</label>
        <input id="ib-q" type="search" placeholder="Cari nama, nomor, atau isi" data-ib-search>
        <div class="ib-filters" role="group" aria-label="Saring percakapan">
            @foreach(['' => 'Semua', 'belum' => 'Belum dibalas', 'aktif' => 'Aktif', 'selesai' => 'Selesai'] as $value => $label)
                <button type="button" data-ib-filter="{{ $value }}" aria-pressed="{{ $value === '' ? 'true' : 'false' }}">{{ $label }}@if($value === 'belum')<b class="count" data-ib-waiting @if(! $list['waiting']) hidden @endif>{{ $list['waiting'] }}</b>@endif</button>
            @endforeach
        </div>
        <label class="check ib-sound"><input type="checkbox" data-ib-sound> Bunyikan suara pesan baru</label>
        <p class="ib-state" data-ib-list-error role="alert" hidden>Daftar belum bisa diperbarui. Mencoba lagi otomatis.</p>
        <ul class="ib-chats" data-ib-chats>
            @foreach($list['chats'] as $c)
                <li><a href="{{ route('live-chat.inbox', ['chat' => $c['id']]) }}" data-id="{{ $c['id'] }}" @if(($active['id'] ?? null) === $c['id']) aria-current="true" @endif>
                    <span class="ib-avatar" aria-hidden="true">{{ $c['id'] }}</span>
                    <span class="ib-info"><strong>{{ $c['label'] }}</strong><small>{{ $c['preview'] }}</small><em>{{ $c['mode'] === 'ai' ? 'Asisten AI' : 'Operator' }}{{ $c['status'] === 'selesai' ? ' · Selesai' : '' }}</em></span>
                    <span class="ib-side"><time datetime="{{ $c['at'] }}">{{ \Carbon\Carbon::parse($c['at'])->setTimezone($zone)->format('H.i') }}</time>@if($c['unread'])<b class="count">{{ $c['unread'] }}</b>@endif</span>
                </a></li>
            @endforeach
        </ul>
        <x-empty title="Belum ada percakapan" text="Percakapan baru muncul di sini otomatis." data-ib-empty :hidden="count($list['chats']) > 0"/>
    </section>

    <section class="panel ib-thread" aria-label="Percakapan">
        <div class="ib-none" data-ib-none @if($active) hidden @endif><x-empty title="Pilih percakapan"/></div>
        <div class="ib-open" data-ib-open @if(! $active) hidden @endif>
            <header class="ib-head">
                <a href="{{ route('live-chat.inbox') }}" class="icon-btn ib-back" data-ib-back aria-label="Kembali ke daftar"><x-icon name="chevron-left"/></a>
                <h2 data-ib-title>{{ $active['label'] ?? '' }}</h2>
                <form method="post" action="{{ $active ? route('live-chat.status', $active['id']) : '' }}" data-ib-status>@csrf
                    <input type="hidden" name="status" value="{{ ($active['status'] ?? '') === 'selesai' ? 'aktif' : 'selesai' }}">
                    <button class="btn btn-ghost">{{ ($active['status'] ?? '') === 'selesai' ? 'Buka kembali' : 'Tandai selesai' }}</button>
                </form>
            </header>
            <ol class="ib-log" data-ib-log role="log" aria-label="Pesan" aria-live="polite" tabindex="0">
                @foreach($messages as $m)
                    <li class="ib-msg from-{{ $m->sender }}" data-id="{{ $m->id }}"><p class="bubble">{{ $m->body }}</p><small>{{ ['user' => 'Pengunjung', 'ai' => 'Asisten AI', 'operator' => 'Operator'][$m->sender] ?? $m->sender }} · {{ \Carbon\Carbon::parse($m->at)->setTimezone($zone)->format('d/m H.i') }}</small></li>
                @endforeach
            </ol>
            <form method="post" action="{{ $active ? route('live-chat.reply', $active['id']) : '' }}" class="ib-reply" data-ib-reply>
                @csrf
                <label class="sr-only" for="ib-template">Template balasan cepat</label>
                <select id="ib-template" data-ib-use>
                    <option value="">Sisipkan template balasan…</option>
                    @foreach($templates as $t)<option value="{{ $t->body }}" data-id="{{ $t->id }}">{{ $t->title }}</option>@endforeach
                </select>
                <label class="sr-only" for="body">Balasan</label>
                <textarea id="body" name="body" rows="3" required maxlength="2000" placeholder="Tulis balasan"></textarea>
                <div class="ib-actions"><small class="muted">Ctrl+Enter untuk kirim</small><button class="btn btn-primary"><x-icon name="send"/>Kirim balasan</button></div>
            </form>
        </div>
    </section>

    <aside class="panel ib-detail" aria-label="Rincian">
        <h2>Rincian</h2>
        <dl data-ib-detail @if(! $active) hidden @endif>
            <dt>Waktu mulai</dt><dd data-d="created">{{ $active ? \Carbon\Carbon::parse($active['created_at'])->setTimezone($zone)->translatedFormat('d M Y, H.i') : '' }}</dd>
            <dt>Mode</dt><dd data-d="mode">{{ ($active['mode'] ?? '') === 'ai' ? 'Asisten AI' : 'Operator' }}</dd>
            <dt>Status</dt><dd data-d="status">{{ ($active['status'] ?? '') === 'selesai' ? 'Selesai' : 'Aktif' }}</dd>
            <dt>Jumlah pesan</dt><dd data-d="count">{{ $active['count'] ?? '' }}</dd>
        </dl>
        <details class="ib-templates">
            <summary>Kelola template balasan</summary>
            <ul data-ib-templates>
                @foreach($templates as $t)
                    <li>
                        <form method="post" action="{{ route('live-chat.template.update', $t->id) }}" class="ib-template" data-ib-template="{{ $t->id }}">@csrf @method('PUT')
                            <label>Judul<input name="title" value="{{ $t->title }}" required maxlength="60"></label>
                            <label>Isi<textarea name="body" rows="3" required maxlength="2000">{{ $t->body }}</textarea></label>
                            <button class="btn btn-ghost">Simpan perubahan</button>
                        </form>
                        <form method="post" action="{{ route('live-chat.template.destroy', $t->id) }}" data-ib-template-delete="{{ $t->id }}">@csrf @method('DELETE')<button class="btn btn-danger-ghost">Hapus</button></form>
                    </li>
                @endforeach
            </ul>
            <form method="post" action="{{ route('live-chat.template.store') }}" class="ib-template" data-ib-template>@csrf
                <strong>Template baru</strong>
                <label>Judul<input name="title" required maxlength="60"></label>
                <label>Isi<textarea name="body" rows="3" required maxlength="2000"></textarea></label>
                <button class="btn btn-primary">Tambah template</button>
            </form>
        </details>
    </aside>
</div>
@endsection
