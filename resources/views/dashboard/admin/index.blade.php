@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('page', 'dashboard-admin')
@section('content')
<x-page-header title="Dashboard Admin" desc="Ringkasan layanan prestasi, PKM, dan bimbingan serta hal yang memerlukan perhatian.">
    <a href="{{ route('admin.users.create') }}" class="btn btn-secondary"><x-icon name="plus" /> Akun baru</a>
    <a href="{{ route('reports.index') }}" class="btn btn-primary"><x-icon name="chart" /> Laporan</a>
</x-page-header>

<div class="stat-row">
    <div class="stat"><div class="stat-top">Mahasiswa <x-icon name="graduation" /></div><div class="stat-value">{{ $stats['students'] }}</div></div>
    <div class="stat"><div class="stat-top">Dosen <x-icon name="users" /></div><div class="stat-value">{{ $stats['lecturers'] }}</div></div>
    <a href="{{ route('prestasi.admin.index') }}" class="stat"><div class="stat-top">Pengajuan prestasi <x-icon name="trophy" /></div><div class="stat-value">{{ $stats['achievements'] }}</div><div class="stat-note">{{ $stats['published'] }} dipublikasikan</div></a>
    <a href="{{ route('pkm.admin.index') }}" class="stat"><div class="stat-top">Pengajuan PKM <x-icon name="flask" /></div><div class="stat-value">{{ $stats['pkm'] }}</div></a>
    <div class="stat"><div class="stat-top">Sesi bimbingan <x-icon name="calendar" /></div><div class="stat-value">{{ $stats['guidance'] }}</div></div>
</div>

<div class="dash-grid">
    <div class="dash-col">
        <section class="card">
            <div class="card-head"><div><div class="card-title">Aktivitas pengajuan</div><div class="card-sub">Prestasi dan PKM selama 6 bulan terakhir</div></div>
                <div class="legend"><span><i class="k1"></i> Prestasi</span><span><i class="k2"></i> PKM</span></div></div>
            @php($max = max(1, $series->max(fn ($p) => max($p['prestasi'], $p['pkm']))))
            <div class="chart-bars" role="img" aria-label="Grafik pengajuan prestasi dan PKM per bulan">
                @foreach ($series as $p)
                    <div class="bar"><div class="bar-pair">
                        <i class="k1" style="height: {{ max(3, $p['prestasi'] / $max * 100) }}%" title="Prestasi {{ $p['prestasi'] }}"></i>
                        <i class="k2" style="height: {{ max(3, $p['pkm'] / $max * 100) }}%" title="PKM {{ $p['pkm'] }}"></i>
                    </div><span>{{ $p['label'] }}</span></div>
                @endforeach
            </div>
        </section>
        <section class="card">
            <div class="card-head"><div class="card-title">Prestasi per fakultas</div></div>
            <x-data-table :headers="['Fakultas', 'Total', 'Dipublikasikan', 'Komposisi']">
                @foreach ($byFaculty as $f)
                    <tr><td class="cell-title">{{ $f['name'] }}</td><td>{{ $f['total'] }}</td><td>{{ $f['published'] }}</td>
                        <td><div class="split" title="Dipublikasikan {{ $f['published'] }} dari {{ $f['total'] }}">@if ($f['total'])<i class="d" style="width: {{ $f['published'] / $f['total'] * 100 }}%"></i>@endif</div></td></tr>
                @endforeach
            </x-data-table>
        </section>
    </div>
    <div class="dash-col">
        <section class="card" style="--card-accent: var(--amber)">
            <div class="card-head"><div class="card-title">Perlu perhatian</div></div>
            <ul class="attention-list">
                <li><a href="{{ route('prestasi.admin.index') }}" class="link">Prestasi menunggu verifikasi</a><span @class(['n', 'zero' => !$queues['achievementWaiting']])>{{ $queues['achievementWaiting'] }}</span></li>
                <li><a href="{{ route('pkm.admin.index') }}" class="link">PKM menunggu pemeriksaan</a><span @class(['n', 'zero' => !$queues['pkmWaiting']])>{{ $queues['pkmWaiting'] }}</span></li>
                <li><span>PKM dalam seleksi</span><span @class(['n', 'zero' => !$queues['pkmSelection']])>{{ $queues['pkmSelection'] }}</span></li>
            </ul>
        </section>
        <section class="card">
            <div class="card-head"><div class="card-title">Pengelolaan cepat</div></div>
            <ul class="mini-list">
                <li><a class="link" href="{{ route('admin.users.index') }}">Pengguna & hak akses</a><x-icon name="arrow-right" size="16" /></li>
                <li><a class="link" href="{{ route('pkm.admin.scheme.index') }}">Skema PKM</a><x-icon name="arrow-right" size="16" /></li>
                <li><a class="link" href="{{ route('pkm.admin.period.index') }}">Periode PKM</a><x-icon name="arrow-right" size="16" /></li>
                <li><a class="link" href="{{ route('admin.announcements.index') }}">Pengumuman</a><x-icon name="arrow-right" size="16" /></li>
            </ul>
        </section>
        <section class="card">
            <div class="card-head"><div class="card-title">Aktivitas sistem</div></div>
            @if ($activities->isEmpty())<x-empty-state icon="clock" title="Belum ada aktivitas" />
            @else<ul class="feed">@foreach ($activities as $a)<li>{{ $a->user?->name ?? 'Sistem' }}: {{ $a->description }}<time>{{ $a->created_at->diffForHumans() }}</time></li>@endforeach</ul>@endif
        </section>
    </div>
</div>
@endsection
