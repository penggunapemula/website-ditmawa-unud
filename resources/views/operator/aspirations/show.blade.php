@extends('layouts.app')
@section('title', 'Tiket '.$item->ticket)
@section('content')
<section class="panel"><p class="muted">{{ $item->category }} · {{ $item->created_at->translatedFormat('d F Y H.i') }}</p><p>{{ $item->body }}</p><p><b>Pelapor:</b> {{ $item->name ?: 'Tidak disebutkan' }} {{ $item->contact }}</p>
@if($item->attachment)<a class="btn btn-ghost" href="{{ route('operator.aspirations.attachment', $item) }}"><x-icon name="download"/>Unduh lampiran</a>@endif</section>
<form method="post" action="{{ route('operator.aspirations.update', $item) }}" class="panel form" data-dirty data-busy>@csrf @method('put')
    <label for="status">Status</label><select id="status" name="status">@foreach(\App\Models\Aspiration::STATUS as $s)<option @selected($item->status === $s)>{{ $s }}</option>@endforeach</select>
    <label for="reply">Balasan (terlihat oleh pelapor)</label><textarea id="reply" name="reply" rows="6">{{ old('reply', $item->reply) }}</textarea>
    <div class="form-actions"><button class="btn btn-primary">Simpan tanggapan</button><a class="btn btn-ghost" href="{{ route('operator.aspirations.index') }}">Kembali</a></div>
</form>
@endsection
