@extends('layouts.app')
@section('title', 'Proposal PKM')
@section('content')
@php($stages = ['draft', 'waiting_admin', 'internal_selection', 'ready_to_submit', 'waiting_external', 'funded'])
@php($pos = array_search($item->status->value, $stages))
<section class="panel"><h2>{{ $item->title }}</h2><p class="muted">{{ $item->team?->name }} · {{ $item->team?->scheme?->code }} · {{ $item->team?->period?->name }}</p>
    <ol class="stages">@foreach($stages as $i => $s)<li @class(['is-done' => $pos !== false && $i < $pos, 'is-now' => $item->status->value === $s])>{{ \App\Modules\PKM\Enums\PkmStatus::from($s)->label() }}</li>@endforeach</ol>
    @if($pos === false)<x-badge tone="amber">{{ $item->status->label() }}</x-badge>@endif
    <p>{{ $item->abstract }}</p><p>Ketua: {{ $item->team?->leader_name ?? $item->team?->leader?->name }}<br>Anggota: {{ $item->team?->member_names }}<br>Pendamping: {{ $item->team?->supervisor_name }}</p>
    <a class="btn btn-ghost" href="{{ route('pkm.admin.edit', $item) }}">Ubah data</a>
</section>
<div class="split">
    <form method="post" action="{{ route('pkm.admin.status', $item) }}" class="panel form" data-busy>@csrf<h2>Ubah tahapan</h2>
        <label for="status">Tahapan baru</label><select id="status" name="status">@foreach(\App\Modules\PKM\Http\Controllers\PkmAdminController::STAGES as $s)<option value="{{ $s }}" @selected($item->status->value === $s)>{{ \App\Modules\PKM\Enums\PkmStatus::from($s)->label() }}</option>@endforeach</select>
        <label for="note">Catatan</label><textarea id="note" name="note" rows="2"></textarea><button class="btn btn-primary">Perbarui tahapan</button>
        <h3>Riwayat</h3>@forelse($item->histories as $h)<p class="row"><span>{{ $h->to_status->label() }} {{ $h->note }}</span><small>{{ $h->created_at->translatedFormat('d M Y H.i') }} · {{ $h->changer?->name }}</small></p>@empty<p class="muted">Belum ada perubahan.</p>@endforelse
    </form>
    <form method="post" action="{{ route('pkm.monitoring.entries.store', $item) }}" class="panel form" data-busy>@csrf<h2>Monitoring dan evaluasi</h2>
        <label for="m-title">Judul catatan</label><input id="m-title" name="title" required><label for="m-body">Uraian</label><textarea id="m-body" name="body" rows="3"></textarea><label for="m-p">Kemajuan (%)</label><input id="m-p" type="number" min="0" max="100" name="progress_percent"><button class="btn btn-primary">Tambah catatan</button>
        @foreach($item->monitoringEntries as $e)<p class="row"><span><b>{{ $e->title }}</b> {{ $e->body }}</span><small>{{ $e->progress_percent !== null ? $e->progress_percent.'% · ' : '' }}{{ $e->created_at->translatedFormat('d M Y') }}</small></p>@endforeach
    </form>
</div>
@endsection
