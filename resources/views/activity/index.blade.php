@extends('layouts.app')
@section('title', 'Riwayat Aktivitas')
@section('page', 'activity')
@section('content')
<x-page-header title="Riwayat Aktivitas" :desc="$isAdmin ? 'Jejak audit seluruh pengguna.' : 'Aktivitas akun Anda.'" />
@if ($isAdmin)<form method="GET" class="filters"><input class="input grow" type="search" name="q" value="{{ request('q') }}" placeholder="Cari aktivitas…"><button class="btn btn-secondary"><x-icon name="search" /> Cari</button></form>@endif
<section class="card">
    @if ($logs->isEmpty())<x-empty-state icon="clock" title="Belum ada aktivitas" />
    @else<ul class="feed" style="padding-top:1rem">@foreach ($logs as $l)<li>@if ($isAdmin)<strong>{{ $l->user?->name ?? 'Sistem' }}</strong> — @endif{{ $l->description }}<time>{{ $l->created_at->timezone(config('kemahasiswaan.timezone'))->locale('id')->translatedFormat('j M Y, H:i') }}@if ($isAdmin && $l->ip_address) · {{ $l->ip_address }}@endif</time></li>@endforeach</ul>@endif
</section>
<x-pagination :paginator="$logs" />
@endsection
