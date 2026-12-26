@extends('layouts.public')
@section('title', 'Pengumuman')
@section('content')
<x-page-head title="Pengumuman" lead="Pemberitahuan resmi yang masih berlaku."/>
<div class="wrap section">
    @if($announcements->isEmpty())<x-empty title="Belum ada pengumuman aktif" text="Periksa kembali nanti atau tanyakan lewat live chat."/>
    @else
        <ul class="notice-list big">
            @foreach($announcements as $a)
                <li @class(['is-important' => $a->priority === 'penting'])>
                    <time>{{ $a->published_at?->translatedFormat('d M Y') }}</time>
                    <div>@if($a->priority === 'penting')<x-badge tone="amber">Penting</x-badge>@endif <a href="{{ route('public.announcements.show', $a) }}">{{ $a->title }}</a><p>{{ $a->excerpt }}</p></div>
                </li>
            @endforeach
        </ul>
        {{ $announcements->links('pagination') }}
    @endif
</div>
@endsection
