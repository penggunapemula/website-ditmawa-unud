@extends('layouts.app')
@section('title', 'Log Aktivitas')
@section('content')
<form class="toolbar"><label class="sr-only" for="q">Cari</label><input id="q" name="q" value="{{ request('q') }}" placeholder="Cari aktivitas"><button class="btn btn-ghost">Cari</button></form>
@if($items->isEmpty())<x-empty title="Belum ada aktivitas"/>@else
<div class="table-wrap"><table class="table stack"><thead><tr><th>Waktu</th><th>Operator</th><th>Perubahan</th></tr></thead><tbody>@foreach($items as $log)<tr><td data-label="Waktu">{{ $log->created_at->translatedFormat('d M Y H.i') }}</td><td data-label="Operator">{{ $log->user?->name ?? 'Sistem' }}</td><td data-label="Perubahan">{{ $log->description }}</td></tr>@endforeach</tbody></table></div>
{{ $items->links('pagination') }}@endif
@endsection
