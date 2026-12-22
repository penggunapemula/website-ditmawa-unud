@extends('layouts.public')
@section('title','Pengumuman')
@section('content')
<section class="public-page-head"><span>Informasi</span><h1>Pengumuman</h1></section>
<div class="announcement-board page">@forelse($announcements as $item)@php($itemUrl = route('public.announcements.show',$item))<article class="@if($item->priority === 'urgent') is-important @endif"><time>{{ optional($item->published_at)->translatedFormat('d M Y') }}</time><div><span>{{ $item->category }}@if($item->announcement_number) · {{ $item->announcement_number }}@endif</span><h2><a href="{{ $itemUrl }}">{{ $item->title }}</a></h2><p>{{ $item->excerpt ?: $item->body }}</p><a class="text-link" href="{{ $itemUrl }}">Baca pengumuman →</a><button type="button" class="reading-save" data-reading-list-item="announcement-{{ $item->id }}" data-reading-list-title="{{ $item->title }}" data-reading-list-url="{{ $itemUrl }}" aria-pressed="false">Simpan untuk nanti</button></div></article>@empty<p class="muted">Belum ada pengumuman aktif.</p>@endforelse</div>
<div class="public-pagination">{{ $announcements->links() }}</div>
@endsection
