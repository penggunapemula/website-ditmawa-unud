@extends('layouts.public')
@section('title', 'Lacak Aspirasi')
@section('content')
<x-page-head title="Lacak Aspirasi"/>
<div class="wrap-narrow section">
    <form method="post" action="{{ route('aspirations.lookup') }}" class="card form" data-busy>@csrf
        <label for="ticket">Nomor tiket</label><input id="ticket" name="ticket" value="{{ old('ticket', $item?->ticket) }}" required>
        <label for="secret">Kode rahasia</label><input id="secret" name="secret" required autocomplete="off">
        @error('ticket')<p class="field-error">{{ $message }}</p>@enderror
        <button class="btn btn-primary">Lihat status</button>
    </form>
    @if($item)<article class="card"><x-badge :tone="$item->status === 'Selesai' ? 'success' : 'info'">{{ $item->status }}</x-badge><h2>{{ $item->category }}</h2><p>{{ $item->body }}</p><h3>Balasan operator</h3><p>{{ $item->reply ?: 'Belum ada balasan.' }}</p></article>@endif
</div>
@endsection
