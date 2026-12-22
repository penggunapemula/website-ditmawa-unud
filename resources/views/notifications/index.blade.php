@extends('layouts.app')
@section('title', 'Notifikasi')
@section('page', 'notifications')
@section('content')
<x-page-header title="Notifikasi" desc="Pembaruan status prestasi, PKM, bimbingan, dan pesan.">
    @if (auth()->user()->unreadNotifications()->exists())<form method="POST" action="{{ route('notifications.read-all') }}">@csrf<button class="btn btn-secondary"><x-icon name="check-circle" /> Tandai semua dibaca</button></form>@endif
</x-page-header>
<section class="card" style="overflow:hidden">
    @forelse ($notifications as $n)
        <form method="POST" action="{{ route('notifications.read', $n->id) }}">@csrf
            <button class="notif-row {{ $n->read_at ? 'is-read' : 'is-unread' }}">
                <span class="ico"><x-icon :name="match ($n->data['module'] ?? '') { 'prestasi' => 'trophy', 'pkm' => 'flask', 'bimbingan', 'chat' => 'chat', default => 'bell' }" /></span>
                <span><strong>{{ $n->data['title'] ?? 'Notifikasi' }}</strong><span class="m">{{ $n->data['message'] ?? '' }}</span></span>
                <time>{{ $n->created_at->diffForHumans() }}</time>
            </button>
        </form>
    @empty
        <x-empty-state icon="bell" title="Belum ada notifikasi" text="Pembaruan akan muncul di sini." />
    @endforelse
</section>
<x-pagination :paginator="$notifications" />
@endsection
