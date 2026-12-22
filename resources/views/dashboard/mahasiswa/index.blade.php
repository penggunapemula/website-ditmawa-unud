@extends('layouts.app')
@section('title', 'Dashboard')
@section('page', 'dashboard-mahasiswa')
@section('content')
@php($profile = $user->studentProfile)
@php($tz = config('kemahasiswaan.timezone'))
<section class="hero">
    <span class="p-avatar" aria-hidden="true">{{ \Illuminate\Support\Str::of($user->name)->explode(' ')->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('') }}</span>
    <div class="hero-greet">
        <span class="hero-kicker">{{ $greeting }}</span>
        <h1>{{ \Illuminate\Support\Str::of($user->name)->explode(' ')->first() }}</h1>
        <div class="hero-meta">
            @if ($profile)
                <span class="chip-glass"><x-icon name="graduation" /> {{ $profile->nim }}</span>
                <span class="chip-glass"><x-icon name="layers" /> {{ $profile->studyProgram?->name }} ({{ $profile->studyProgram?->level }})</span>
                <span class="chip-glass"><x-icon name="home" /> {{ $profile->studyProgram?->faculty?->name }}</span>
                <span class="chip-glass"><x-icon name="calendar" /> Angkatan {{ $profile->entry_year }}</span>
            @endif
        </div>
    </div>
    <div class="hero-actions"><a href="{{ route('documents.index') }}" class="btn btn-glass"><x-icon name="folder" /> Pusat Dokumen</a></div>
</section>

@if ($openPeriod)
    <div class="callout"><x-icon name="clock" />
        <div><strong>Pendaftaran {{ $openPeriod->name }} sedang dibuka</strong>
            <p>Batas pendaftaran: <b>{{ $openPeriod->close_at->copy()->timezone($tz)->locale('id')->translatedFormat('j F Y, H:i') }} {{ config('kemahasiswaan.timezone_label') }}</b> ({{ $openPeriod->close_at->diffForHumans() }}). Buat tim dan pilih dosen pembimbing sesuai skema PKM Anda.</p></div></div>
@endif
@if ($nextGuidance)
    <div class="callout is-info"><x-icon name="calendar" />
        <div><strong>Bimbingan terdekat: {{ $nextGuidance->topic }}</strong>
            <p>{{ $nextGuidance->scheduled_at->copy()->timezone($tz)->locale('id')->translatedFormat('l, j F Y H:i') }} {{ config('kemahasiswaan.timezone_label') }} bersama {{ $nextGuidance->lecturer->name }}@if ($nextGuidance->location) · {{ $nextGuidance->location }}@endif.</p></div></div>
@endif

<div class="action-grid">
    <a href="{{ route('prestasi.mahasiswa.create') }}" class="action-card tone-blue"><span class="action-icon"><x-icon name="trophy" /></span><h3>Ajukan Prestasi</h3><p>Unggah sertifikat prestasi untuk diverifikasi dan ditampilkan di galeri.</p><span class="action-cta">Ajukan prestasi <x-icon name="arrow-right" /></span></a>
    <a href="{{ route('pkm.mahasiswa.index') }}" class="action-card tone-red"><span class="action-icon"><x-icon name="flask" /></span><h3>Program PKM</h3><p>Bentuk tim, pilih dosen sesuai skema dan fakultas, lalu ajukan proposal.</p><span class="action-cta">Buka PKM <x-icon name="arrow-right" /></span></a>
    <a href="{{ route('guidance.create') }}" class="action-card tone-amber"><span class="action-icon"><x-icon name="calendar" /></span><h3>Jadwal Bimbingan</h3><p>Ajukan jadwal bimbingan dengan dosen pembimbing{{ $guidancePending ? " ({$guidancePending} menunggu)" : '' }} dan lihat logbook Anda.</p><span class="action-cta">Ajukan bimbingan <x-icon name="arrow-right" /></span></a>
</div>

<div class="stat-row">
    <a href="{{ route('prestasi.mahasiswa.index') }}" class="stat"><div class="stat-top">Prestasi <x-icon name="trophy" /></div><div class="stat-value">{{ $stats['achievements'] }}</div><div class="stat-note">total pengajuan</div></a>
    <a href="{{ route('prestasi.public.index') }}" class="stat"><div class="stat-top">Dipublikasikan <x-icon name="check-circle" /></div><div class="stat-value">{{ $stats['published'] }}</div><div class="stat-note">tampil di galeri</div></a>
    <a href="{{ route('pkm.mahasiswa.index') }}" class="stat"><div class="stat-top">Tim PKM <x-icon name="flask" /></div><div class="stat-value">{{ $stats['pkm'] }}</div><div class="stat-note">tim diikuti</div></a>
    <a href="{{ route('guidance.index') }}" class="stat"><div class="stat-top">Bimbingan <x-icon name="calendar" /></div><div class="stat-value">{{ $stats['guidance'] }}</div><div class="stat-note">terjadwal</div></a>
</div>

@if ($stats['achievements'] > 0)
    @php($percent = (int) round($stats['published'] / $stats['achievements'] * 100))
    <section class="card p-progress">
        <div class="p-ring" style="--p: {{ $percent }}" role="img" aria-label="{{ $percent }}% prestasi dipublikasikan"><strong>{{ $percent }}%</strong><small>terpublikasi</small></div>
        <div class="p-bars">
            <div class="card-title">Progres prestasi Anda</div>
            @foreach ($statusSummary as $row)
                <div class="p-bar">
                    <x-status-badge :status="$row['status']" />
                    <span class="p-track"><i style="width: {{ $row['count'] / $stats['achievements'] * 100 }}%"></i></span>
                    <b>{{ $row['count'] }}</b>
                </div>
            @endforeach
        </div>
    </section>
@endif

<div class="dash-grid">
    <div class="dash-col">
        @if ($revisionAchievements->isNotEmpty())
            <section class="card" style="--card-accent: var(--amber)">
                <div class="card-head"><div><div class="card-title">Perlu tindakan Anda</div><div class="card-sub">Pengajuan yang dikembalikan untuk diperbaiki</div></div></div>
                @foreach ($revisionAchievements as $a)
                    <a class="track" href="{{ route('prestasi.mahasiswa.edit', $a) }}">
                        <div class="track-top"><div><div class="track-title">{{ $a->title }}</div><div class="track-sub">Prestasi</div></div><x-status-badge :status="$a->status" /></div>
                    </a>
                @endforeach
            </section>
        @endif
        <section class="card">
            <div class="card-head"><div><div class="card-title">Prestasi terbaru</div><div class="card-sub">Pantau status verifikasi pengajuan Anda</div></div><a href="{{ route('prestasi.mahasiswa.index') }}" class="link" style="font-size:.82rem">Lihat semua</a></div>
            @forelse ($recentAchievements as $a)
                <a class="track" href="{{ route('prestasi.mahasiswa.show', $a) }}">
                    <div class="track-top"><div><div class="track-title">{{ $a->title }}</div><div class="track-sub">{{ $a->organizer }} · {{ $a->event_date?->locale('id')->translatedFormat('j M Y') }}</div></div><x-status-badge :status="$a->status" /></div>
                </a>
            @empty
                <x-empty-state icon="trophy" title="Belum ada prestasi" text="Unggah sertifikat prestasi Anda agar diverifikasi dosen pembimbing.">
                    <a href="{{ route('prestasi.mahasiswa.create') }}" class="btn btn-primary btn-sm">Ajukan prestasi</a>
                </x-empty-state>
            @endforelse
        </section>
    </div>

    <div class="dash-col">
        <section class="card">
            <div class="card-head"><div class="card-title">Pengumuman Kemahasiswaan</div></div>
            @forelse ($announcements as $a)
                <div class="announce"><span class="announce-cat">{{ $a->category }}</span><strong>{{ $a->title }}</strong><p>{{ \Illuminate\Support\Str::limit($a->body, 110) }}</p></div>
            @empty
                <x-empty-state icon="megaphone" title="Belum ada pengumuman" />
            @endforelse
        </section>
        <section class="card">
            <div class="card-head"><div class="card-title">Aktivitas terbaru</div><a href="{{ route('activity.index') }}" class="link" style="font-size:.82rem">Semua</a></div>
            @if ($activities->isEmpty())
                <x-empty-state icon="clock" title="Belum ada aktivitas" />
            @else
                <ul class="feed">@foreach ($activities as $log)<li>{{ $log->description }}<time>{{ $log->created_at->diffForHumans() }}</time></li>@endforeach</ul>
            @endif
        </section>
    </div>
</div>
@endsection
