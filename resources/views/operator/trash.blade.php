@extends('layouts.app')
@section('title', 'Sampah')
@section('content')
<p class="muted">Data tersimpan 30 hari lalu dihapus permanen oleh penjadwal.</p>
@if($items->isEmpty())<x-empty title="Sampah kosong"/>@else
<div class="table-wrap"><table class="table stack"><thead><tr><th>Jenis</th><th>Judul</th><th>Dihapus</th><th>Aksi</th></tr></thead><tbody>@foreach($items as $row)<tr><td data-label="Jenis">{{ $row['type'] }}</td><td data-label="Judul">{{ $row['title'] }}</td><td data-label="Dihapus">{{ $row['deleted_at']->diffForHumans() }}</td><td><form method="post" action="{{ route('operator.trash.restore', [$row['key'], $row['id']]) }}">@csrf<button class="btn btn-ghost">Pulihkan</button></form></td></tr>@endforeach</tbody></table></div>@endif
@endsection
