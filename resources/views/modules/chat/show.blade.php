@extends('layouts.app')
@section('title', 'Chat')
@section('page', 'chat')
@push('head') @vite(['resources/css/pages/chat.css', 'resources/js/modules/chat.js']) @endpush
@section('breadcrumb')<x-breadcrumb :items="['Chat' => route('chat.index'), $conversation->displayTitle(auth()->user()) => null]" />@endsection
@section('content')
@php($title = $conversation->displayTitle(auth()->user()))
<div class="chat-window">
    <div class="chat-head">
        <div class="who">
            <span class="avatar">{{ collect(preg_split('/\s+/', $title))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('') }}</span>
            <div style="min-width:0"><h2>{{ $title }} <span class="chip-type">{{ $conversation->type->label() }}</span></h2>
                <small>{{ $conversation->users->pluck('name')->join(', ') }}@if ($conversation->context) · Terkait: {{ $conversation->context->title }}@endif</small></div>
        </div>
        @can('complete', $conversation)
            @if ($conversation->isActive())
                <form method="POST" action="{{ route('chat.complete', $conversation) }}" data-confirm="Tandai percakapan ini selesai?">@csrf @method('PATCH')
                    <button class="btn btn-secondary btn-sm"><x-icon name="check-circle" /> Tandai selesai</button></form>
            @endif
        @endcan
    </div>
    <div id="chat-messages" class="chat-stream"
         data-poll-url="{{ route('chat.message.index', $conversation) }}"
         data-conversation-id="{{ $conversation->id }}"
         data-last-id="{{ $messages->last()?->id ?? 0 }}">
        @include('modules.chat.partials.messages', ['messages' => $messages])
    </div>
    @if ($conversation->isActive())
        <x-chat-input :conversation="$conversation" />
    @else
        <div class="chat-closed">Percakapan telah selesai. Riwayat tetap tersimpan.</div>
    @endif
</div>
@endsection
