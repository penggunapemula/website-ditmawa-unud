@extends('layouts.app')
@section('title', 'Rincian program')
@section('content')
<x-page-header :title="$registration->title" :description="$registration->competition->name.' - '.\App\Models\CompetitionRegistration::LABEL[$registration->status]" />
<nav class="section-nav" aria-label="Bagian halaman">@foreach (['rincian' => 'Rincian', 'tim' => 'Tim', 'logbook' => 'Logbook', 'anggaran' => 'Anggaran', 'rekognisi' => 'Rekognisi'] as $id => $label)<a class="btn btn-secondary btn-sm" href="#{{ $id }}">{{ $label }}</a>@endforeach</nav>
<form id="rincian" class="card card-pad" method="post" action="{{ route('competitions.details.update', $registration) }}">
    @csrf @method('PUT')
    <div class="grid gap-3 md:grid-cols-2">
        @forelse ($fields as $key => [$label, $type])
            @php($value = old("details.$key", $registration->details[$key] ?? ''))
            <label class="field {{ $type === 't' ? 'md:col-span-2' : '' }}"><span class="field-label">{{ $label }}</span>
                @if ($type === 't')<textarea class="textarea" name="details[{{ $key }}]" rows="3" @disabled(! $editable)>{{ $value }}</textarea>
                @else<input class="input" type="{{ $type === 'n' ? 'number' : 'text' }}" min="0" name="details[{{ $key }}]" value="{{ $value }}" @disabled(! $editable)>@endif
                @error("details.$key")<span class="field-error">{{ $message }}</span>@enderror
            </label>
        @empty
            <p class="muted">Program ini belum memiliki rincian khusus.</p>
        @endforelse
    </div>
    @if ($editable && $fields)<button class="btn btn-primary mt-5">Simpan rincian</button>@endif
</form>
@php($leader = $registration->user_id === auth()->id())
@php($done = $registration->reports->whereNotNull('percent')->max('percent') ?? 0)
<section id="tim" class="card card-pad mt-5">
    <h2 class="card-title">Tim</h2>
    <p>{{ $registration->user->name }} (ketua)</p>
    @foreach ($registration->teamMembers as $member)
        <div class="row">{{ $member->name }}
            @if ($leader && in_array($registration->status, ['SUBMITTED_INTERNAL', 'RETURNED']))
                <form method="post" action="{{ route('competitions.members.remove', [$registration, $member]) }}">@csrf @method('DELETE')<button class="btn btn-ghost btn-sm">Hapus</button></form>
            @endif
        </div>
    @endforeach
    @if ($leader && in_array($registration->status, ['SUBMITTED_INTERNAL', 'RETURNED']))
        <form class="row" method="post" action="{{ route('competitions.members.add', $registration) }}">@csrf
            <input class="input" type="email" name="email" placeholder="Email mahasiswa" required><button class="btn btn-secondary">Tambah anggota</button>
        </form>
        @error('email')<span class="field-error">{{ $message }}</span>@enderror
    @endif
</section>
<section id="logbook" class="card card-pad mt-5">
    <h2 class="card-title">Logbook dan milestone</h2>
    <progress max="100" value="{{ $done }}" style="width:100%" aria-label="Milestone tercapai"></progress>
    <p class="muted">Milestone terkirim: {{ $done }}%</p>
    @forelse ($registration->reports as $report)
        <p><b>{{ $report->percent ? "Milestone $report->percent%" : 'Logbook' }}</b>, {{ $report->created_at->format('d M Y') }}<br>{{ $report->note }}
            @if ($report->file_path)<br><a class="link" href="{{ route('competitions.reports.evidence', [$registration, $report]) }}">Unduh bukti</a>@endif</p>
    @empty
        <p class="muted">Belum ada catatan.</p>
    @endforelse
    @if ($leader && ! in_array($registration->status, ['CLOSED', 'NOT_SELECTED_INTERNAL']))
        <form class="space-y-3" method="post" enctype="multipart/form-data" action="{{ route('competitions.reports.add', $registration) }}">@csrf
            <select class="select" name="percent" aria-label="Jenis laporan"><option value="">Logbook</option>@foreach ([30, 60, 90, 100] as $p)<option value="{{ $p }}">Milestone {{ $p }}%</option>@endforeach</select>
            <textarea class="textarea" name="note" rows="3" placeholder="Kegiatan dan hasil" required></textarea>
            <input class="input" type="file" name="evidence" accept=".pdf,.jpg,.jpeg,.png">
            @foreach (['percent', 'note', 'evidence'] as $f) @error($f)<span class="field-error">{{ $message }}</span>@enderror @endforeach
            <button class="btn btn-primary">Kirim laporan</button>
        </form>
    @endif
</section>
@include('competition-budget')
@php($rec = $registration->recognition)
<section id="rekognisi" class="card card-pad mt-5">
    <h2 class="card-title">Rekognisi</h2>
    @if ($rec)
        <p><span class="badge">{{ $rec->status }}</span> {{ $rec->request }}</p>
        @if ($rec->response)<p>Tanggapan: {{ $rec->response }}</p>@endif
        @if ($rec->status === 'Diajukan' && auth()->user()->role->value === 'admin')
            <form class="space-y-3" method="post" action="{{ route('competitions.recognition.decide', $registration) }}">@csrf @method('PUT')
                <textarea class="textarea" name="response" placeholder="Dasar keputusan" required></textarea>
                <button class="btn btn-success" name="status" value="Disetujui">Setujui</button>
                <button class="btn btn-secondary" name="status" value="Ditolak">Tolak</button>
            </form>
        @endif
    @elseif ($leader && $registration->status === 'ACHIEVEMENT_VERIFIED')
        <form class="space-y-3" method="post" action="{{ route('competitions.recognition.request', $registration) }}">@csrf
            <textarea class="textarea" name="request" placeholder="Bentuk rekognisi yang dimohon" required></textarea>
            <button class="btn btn-primary">Ajukan rekognisi</button>
        </form>
    @else
        <p class="muted">Bisa diajukan setelah prestasi diverifikasi.</p>
    @endif
</section>
@endsection
