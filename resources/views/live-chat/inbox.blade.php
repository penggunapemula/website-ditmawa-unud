@extends('layouts.app')
@section('title', 'Live Chat Operator')
@section('content')
<h1 class="page-title">Live chat operator</h1>
<div class="lc-inbox">
    <div class="card">@forelse($chats as $c)<a href="{{ route('live-chat.inbox', ['chat' => $c->id]) }}">{{ $c->name }} #{{ $c->id }} ({{ $c->mode === 'ai' ? 'AI' : 'Operator' }})</a>@empty<p>Belum ada percakapan.</p>@endforelse</div>
    <div class="card">
        @foreach($messages as $m)<p><strong>{{ ['user' => 'Pengguna', 'ai' => 'AI', 'operator' => 'Operator'][$m->sender] }}:</strong> {{ $m->body }}</p>@endforeach
        @if($active)
            <form method="post" action="{{ route('live-chat.reply', $active->id) }}">@csrf<textarea class="textarea" name="body" required maxlength="2000" aria-label="Balasan"></textarea><button class="btn btn-primary">Kirim balasan</button></form>
        @else<p>Pilih percakapan untuk membalas. Muat ulang halaman untuk melihat pesan baru.</p>@endif
    </div>
</div>
@endsection
