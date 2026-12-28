@extends('layouts.app')
@section('title', 'Live Chat')
@section('content')
<div class="inbox" data-inbox data-chats="{{ route('live-chat.operator.chats') }}" @if($active) data-messages="{{ route('live-chat.operator.messages', $active->id) }}" @endif>
    <ul class="panel inbox-list">@forelse($chats as $chat)<li><a href="{{ route('live-chat.inbox', ['chat' => $chat->id]) }}" @if($active?->id === $chat->id) aria-current="true" @endif><strong>{{ $chat->name }} #{{ $chat->id }}</strong><small>{{ \Carbon\Carbon::parse($chat->updated_at)->diffForHumans() }}</small></a></li>@empty<li><x-empty title="Belum ada percakapan"/></li>@endforelse</ul>
    <section class="panel">
        @if($active)
            <div class="chat-log" data-inbox-log>@foreach($messages as $m)<p class="bubble from-{{ $m->sender }}">{{ $m->body }}</p>@endforeach</div>
            <form method="post" action="{{ route('live-chat.reply', $active->id) }}" class="form">@csrf<label for="body">Balasan</label><textarea id="body" name="body" rows="3" required maxlength="2000"></textarea><button class="btn btn-primary">Kirim balasan</button></form>
        @else<x-empty title="Pilih percakapan"/>@endif
    </section>
</div>
@endsection
