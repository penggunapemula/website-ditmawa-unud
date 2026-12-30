@extends('layouts.public')
@section('title', 'Cerita Mahasiswa')
@section('content')
<x-page-head title="Cerita Mahasiswa" lead="Kisah di balik prestasi, terbit atas persetujuan yang bersangkutan."/>
<div class="wrap section">
    @if($items->isEmpty())<x-empty title="Belum ada cerita yang terbit"/>@endif
    <div class="stories">@foreach($items as $s)<a href="{{ route('stories.show', $s->slug) }}">@if($s->photo)<img src="{{ Storage::url($s->photo) }}" alt="" loading="lazy" width="480" height="360" style="view-transition-name:cerita-{{ $s->id }}">@endif<h2>{{ $s->title }}</h2><p>{{ Str::limit($s->body, 160) }}</p></a>@endforeach</div>
    {{ $items->links('pagination') }}
</div>
@endsection
