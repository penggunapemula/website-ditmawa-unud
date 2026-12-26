@extends('layouts.app')
@section('title', 'Aspirasi dan Pengaduan')
@section('content')
<form class="toolbar"><label class="sr-only" for="q">Cari</label><input id="q" name="q" value="{{ request('q') }}" placeholder="Nomor tiket atau isi"><label class="sr-only" for="status">Status</label><select id="status" name="status"><option value="">Semua status</option>@foreach(\App\Models\Aspiration::STATUS as $s)<option @selected(request('status') === $s)>{{ $s }}</option>@endforeach</select><button class="btn btn-ghost">Terapkan</button></form>
@if($items->isEmpty())<x-empty title="Belum ada tiket"/>@else
<div class="table-wrap"><table class="table stack"><thead><tr><th>Tiket</th><th>Kategori</th><th>Isi</th><th>Status</th><th>Masuk</th></tr></thead><tbody>@foreach($items as $a)<tr><td data-label="Tiket"><a href="{{ route('operator.aspirations.show', $a) }}">{{ $a->ticket }}</a></td><td data-label="Kategori">{{ $a->category }}</td><td data-label="Isi">{{ Str::limit($a->body, 60) }}</td><td data-label="Status"><x-badge :tone="['Baru' => 'amber', 'Selesai' => 'success'][$a->status] ?? 'info'">{{ $a->status }}</x-badge></td><td data-label="Masuk">{{ $a->created_at->diffForHumans() }}</td></tr>@endforeach</tbody></table></div>
{{ $items->links('pagination') }}@endif
@endsection
