@extends('layouts.app')
@section('title', 'Monev PKM')
@section('content')
<p class="muted">Proposal yang lolos pendanaan.</p>
@if($items->isEmpty())<x-empty title="Belum ada proposal didanai" text="Ubah tahapan proposal menjadi Lolos atau Didanai untuk memantaunya di sini."/>@else
<div class="table-wrap"><table class="table stack"><thead><tr><th>Judul</th><th>Tim</th><th>Catatan</th></tr></thead><tbody>@foreach($items as $p)<tr><td data-label="Judul"><a href="{{ route('pkm.admin.show', $p) }}">{{ $p->title }}</a></td><td data-label="Tim">{{ $p->team?->name }}</td><td data-label="Catatan">{{ $p->monitoring_entries_count }}</td></tr>@endforeach</tbody></table></div>
{{ $items->links('pagination') }}@endif
@endsection
