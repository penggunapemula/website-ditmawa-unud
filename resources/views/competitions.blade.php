@extends('layouts.app')
@section('title', 'Kompetisi')
@section('content')
@php($L = \App\Models\CompetitionRegistration::LABEL)
<section class="unud-hero">
    <h1>Kompetisi Mahasiswa Udayana</h1>
    <p>{{ $competitions->filter->isOpen()->count() }} kompetisi sedang dibuka. {{ $registrations->count() }} pendaftaran {{ $admin ? 'masuk' : 'milik Anda' }}.</p>
    @if ($admin)<a class="btn btn-gold" href="{{ route('competitions.export') }}">Ekspor CSV</a>@else<a class="btn btn-gold" href="{{ route('competitions.portfolio') }}">Portofolio saya</a>@endif
</section>
<input class="input" type="search" placeholder="Cari kompetisi…" data-comp-search aria-label="Cari kompetisi">
<div class="comp-grid">
@forelse ($competitions as $c)
    <article class="card comp" data-comp="{{ strtolower($c->name) }}">
        <span class="badge {{ $c->isOpen() ? 'badge-success' : 'badge-neutral' }}">{{ $c->isOpen() ? 'Dibuka' : (today()->lt($c->open_at) ? 'Segera' : 'Ditutup') }}</span>
        <h2>{{ $c->name }} {{ $c->year }}</h2>
        <p class="muted">{{ $c->description }}</p>
        <p>{{ $c->open_at->translatedFormat('d M') }} sampai {{ $c->close_at->translatedFormat('d M Y') }}</p>
        @if ($c->isOpen())<p class="countdown" data-deadline="{{ $c->close_at->endOfDay()->toIso8601String() }}"></p>@endif
        @if ($admin)
            <div class="meter" title="Target pendaftar"><i style="--w:{{ min(100, round($c->registrations_count / $c->target * 100)) }}%"></i></div>
            <small>{{ $c->registrations_count }} dari target {{ $c->target }}</small>
        @elseif (str_starts_with($c->name, 'PKM'))
            <a class="btn btn-primary" href="{{ route('pkm.mahasiswa.index') }}">Buka modul PKM</a>
        @elseif ($c->isOpen())
            <details><summary class="btn btn-primary">Daftar</summary>
                <form method="POST" action="{{ route('competitions.register', $c) }}" enctype="multipart/form-data" class="stack">
                    @csrf
                    <input class="input" name="title" placeholder="Judul karya atau usulan" required>
                    @if ($c->mode === 'tim')<textarea class="textarea" name="members" placeholder="Anggota tim: NIM dan nama" required></textarea>@endif
                    <label>Proposal (PDF, maks. 5 MB)<input class="input" type="file" name="file" accept="application/pdf" required></label>
                    <button class="btn btn-primary">Kirim pendaftaran</button>
                </form>
            </details>
        @endif
    </article>
@empty
    <p>Belum ada kompetisi. Admin dapat menambahkannya di bawah.</p>
@endforelse
</div>

<h2 class="page-title">{{ $admin ? 'Verifikasi pendaftaran' : 'Pendaftaran saya' }}</h2>
<div class="stack">
@if ($admin)<a class="btn btn-secondary" href="{{ route('competitions.recap') }}">Rekap program</a>@endif
@forelse ($registrations as $x)
    <article class="card card-pad">
        <strong>{{ $x->title }}</strong> <span class="badge badge-info">{{ $L[$x->status] }}</span>
        <div class="muted">{{ $x->competition->name }} oleh {{ $x->user->name }}. <a class="link" href="{{ route('competitions.file', $x) }}">Unduh proposal</a></div>
        <ol class="timeline">@foreach ($x->history as $h)<li><b>{{ $L[$h['status']] }}</b> <small>{{ $h['at'] }}, {{ $h['by'] }}</small>@if ($h['note'])<div>{{ $h['note'] }}</div>@endif</li>@endforeach</ol>
        @include('competition-scores')
        @if ($admin && \App\Models\CompetitionRegistration::FLOW[$x->status])
            <form method="POST" action="{{ route('competitions.advance', $x) }}" class="row">@csrf
                <input class="input" name="note" placeholder="Catatan atau nomor bukti kirim">
                @foreach (\App\Models\CompetitionRegistration::FLOW[$x->status] as $s)<button class="btn btn-secondary" name="status" value="{{ $s }}">{{ $L[$s] }}</button>@endforeach
            </form>
        @elseif (! $admin && $x->status === 'RETURNED')
            <p>Kirim ulang lewat tombol Daftar pada kompetisi ini.</p>
        @endif
        <a class="text-link" href="{{ route('competitions.details', $x) }}">Rincian program: {{ $x->title }}</a>
    </article>
@empty
    <p class="card card-pad">{{ $admin ? 'Belum ada pendaftaran masuk.' : 'Pilih kompetisi yang dibuka, lalu tekan Daftar.' }}</p>
@endforelse
</div>

@if ($admin)
<details class="card card-pad"><summary><b>Tambah kompetisi atau periode</b></summary>
    <form method="POST" action="{{ route('competitions.store') }}" class="comp-grid">@csrf
        <label>Nama<input class="input" name="name" required></label>
        <label>Tahun<input class="input" type="number" name="year" value="{{ now()->year + 1 }}" required></label>
        <label>Tingkat<input class="input" name="level" value="Nasional" required></label>
        <label>Peserta<select class="select" name="mode"><option value="tim">Tim</option><option value="individu">Individu</option></select></label>
        <label>Dibuka<input class="input" type="date" name="open_at" required></label>
        <label>Ditutup<input class="input" type="date" name="close_at" required></label>
        <label>Target pendaftar<input class="input" type="number" name="target" value="10" min="1" required></label>
        <label>Deskripsi<input class="input" name="description"></label>
        <button class="btn btn-primary">Simpan kompetisi</button>
    </form>
</details>
@endif
@endsection
