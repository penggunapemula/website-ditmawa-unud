@extends('layouts.app')
@section('title', 'Dashboard Dosen')
@section('page', 'dashboard-dosen')
@section('content')
<section class="hero">
    <div class="hero-greet">
        <h1>Selamat bekerja, {{ $user->name }}</h1>
        <div class="hero-meta"><span class="chip-glass"><x-icon name="user" /> {{ $user->lecturerProfile?->nidn ? 'NIDN '.$user->lecturerProfile->nidn : 'Dosen' }}</span>
            @if ($user->lecturerProfile?->faculty)<span class="chip-glass"><x-icon name="home" /> {{ $user->lecturerProfile->faculty->name }}</span>@endif</div>
    </div>
    <div class="hero-actions"><a href="{{ route('chat.index') }}" class="btn btn-glass"><x-icon name="chat" /> Chat</a></div>
</section>

@if ($guidanceRequests->isNotEmpty())
    <div class="callout"><x-icon name="calendar" /><div><strong>{{ $guidanceRequests->count() }} permintaan bimbingan menunggu tanggapan Anda</strong><p>{{ $guidanceRequests->map(fn ($g) => $g->student->name.' — '.$g->topic)->join('; ') }}. <a class="link" href="{{ route('guidance.index', ['tab' => 'menunggu']) }}">Tanggapi sekarang</a></p></div></div>
@endif

<div class="stat-row">
    <a href="{{ route('prestasi.dosen.index') }}" @class(['stat', 'is-alert' => $stats['achievements'] > 0])><div class="stat-top">Verifikasi prestasi <x-icon name="trophy" /></div><div class="stat-value">{{ $stats['achievements'] }}</div><div class="stat-note">menunggu Anda</div></a>
    <a href="{{ route('pkm.dosen.supervision') }}" @class(['stat', 'is-alert' => $stats['pkm'] > 0])><div class="stat-top">Persetujuan PKM <x-icon name="flask" /></div><div class="stat-value">{{ $stats['pkm'] }}</div><div class="stat-note">menunggu Anda</div></a>
    <a href="{{ route('guidance.index', ['tab' => 'menunggu']) }}" @class(['stat', 'is-alert' => $stats['guidance'] > 0])><div class="stat-top">Permintaan bimbingan <x-icon name="calendar" /></div><div class="stat-value">{{ $stats['guidance'] }}</div><div class="stat-note">menunggu tanggapan</div></a>
</div>

<div class="dash-grid">
    <div class="dash-col">
        <section class="card">
            <div class="card-head"><div class="card-title">Prestasi menunggu verifikasi</div><a href="{{ route('prestasi.dosen.index') }}" class="link" style="font-size:.82rem">Semua</a></div>
            @forelse ($pendingAchievements as $a)
                <a class="track" href="{{ route('prestasi.dosen.show', $a) }}"><div class="track-top"><div><div class="track-title">{{ $a->title }}</div><div class="track-sub">{{ $a->student->name }}</div></div><x-status-badge :status="$a->status" /></div></a>
            @empty
                <x-empty-state icon="trophy" title="Tidak ada antrean prestasi" text="Prestasi mahasiswa bimbingan yang perlu diverifikasi akan muncul di sini." />
            @endforelse
        </section>
        <section class="card">
            <div class="card-head"><div class="card-title">Proposal PKM menunggu persetujuan</div><a href="{{ route('pkm.dosen.supervision') }}" class="link" style="font-size:.82rem">Semua</a></div>
            @forelse ($pendingPkm as $p)
                <a class="track" href="{{ route('pkm.dosen.show', $p) }}"><div class="track-top"><div><div class="track-title">{{ $p->title }}</div><div class="track-sub">{{ $p->team->name }}</div></div><x-status-badge :status="$p->status" /></div></a>
            @empty
                <x-empty-state icon="flask" title="Tidak ada antrean PKM" />
            @endforelse
        </section>
    </div>
    <div class="dash-col">
        <section class="card card-pad"><div class="card-title" style="margin-bottom:.7rem">Skema PKM yang Anda bimbing</div>
            @if ($schemes->isEmpty())<p class="muted" style="font-size:.84rem;margin:0">Belum ada. Admin menetapkan skema agar mahasiswa dapat memilih Anda sebagai pembimbing PKM.</p>
            @else<div class="assign-chips">@foreach ($schemes as $sc)<span class="chip">{{ $sc->code }}</span>@endforeach</div>@endif</section>
        <section class="card">
            <div class="card-head"><div class="card-title">Chat terbaru</div><a href="{{ route('chat.index') }}" class="link" style="font-size:.82rem">Buka</a></div>
            @forelse ($conversations as $c)
                <a class="track" href="{{ route('chat.show', $c) }}"><div class="track-title">{{ $c->displayTitle($user) }}</div><div class="track-sub">{{ \Illuminate\Support\Str::limit($c->latestMessage?->body ?? 'Belum ada pesan', 60) }}</div></a>
            @empty
                <x-empty-state icon="chat" title="Belum ada percakapan" />
            @endforelse
        </section>
    </div>
</div>
@endsection
