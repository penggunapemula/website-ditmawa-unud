@extends('layouts.app')
@section('title', 'Chat')
@section('page', 'chat')
@section('content')
<x-page-header title="Chat & Bimbingan" desc="Percakapan dengan dosen pembimbing dan admin.">
    <a href="{{ route('chat.create') }}" class="btn btn-primary"><x-icon name="plus" /> Percakapan baru</a>
</x-page-header>
<x-chat-conversation-list :conversations="$conversations" />
@endsection
