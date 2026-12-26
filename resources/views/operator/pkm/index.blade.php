@extends('layouts.app')
@section('title', 'Proposal PKM')
@section('content')
<div class="page-actions"><a class="btn btn-primary" href="{{ route('pkm.admin.create') }}"><x-icon name="plus"/>Tambah proposal</a></div>
<form class="toolbar"><label class="sr-only" for="q">Cari</label><input id="q" name="q" value="{{ request('q') }}" placeholder="Judul proposal"><label class="sr-only" for="status">Tahapan</label><select id="status" name="status"><option value="">Semua tahapan</option>@foreach(\App\Modules\PKM\Http\Controllers\PkmAdminController::STAGES as $s)<option value="{{ $s }}" @selected(request('status') === $s)>{{ \App\Modules\PKM\Enums\PkmStatus::from($s)->label() }}</option>@endforeach</select><button class="btn btn-ghost">Terapkan</button></form>
@if($items->isEmpty())<x-empty title="Belum ada proposal" text="Tambahkan proposal yang diterima Direktorat."/>@else
<div class="table-wrap"><table class="table stack"><thead><tr><th>Judul</th><th>Tim</th><th>Skema</th><th>Periode</th><th>Tahapan</th></tr></thead><tbody>@foreach($items as $p)<tr><td data-label="Judul"><a href="{{ route('pkm.admin.show', $p) }}">{{ $p->title }}</a></td><td data-label="Tim">{{ $p->team?->name }}</td><td data-label="Skema">{{ $p->team?->scheme?->code }}</td><td data-label="Periode">{{ $p->team?->period?->name }}</td><td data-label="Tahapan"><x-badge>{{ $p->status->label() }}</x-badge></td></tr>@endforeach</tbody></table></div>
{{ $items->links('pagination') }}@endif
@endsection
