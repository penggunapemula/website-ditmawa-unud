@props(['message'])
@php
    $mine = $message->sender_id === auth()->id();
    // "Dibaca" bila peserta lain telah membuka percakapan setelah pesan ini dikirim.
    $read = $mine && $message->conversation->participants->where('user_id', '!=', auth()->id())->contains(fn ($p) => $p->last_read_at && $p->last_read_at >= $message->sent_at);
@endphp
<div class="chat-row {{ $mine ? 'chat-row-mine' : '' }}" data-message-id="{{ $message->id }}">
    <div class="chat-bubble {{ $mine ? 'chat-bubble-mine' : 'chat-bubble-other' }}">
        @unless ($mine)<div class="chat-sender">{{ $message->sender->name }}</div>@endunless
        @if ($message->body)<div style="white-space:pre-line">{{ $message->body }}</div>@endif
        @foreach ($message->attachments as $att)
            <a class="chat-attachment" href="{{ route('chat.attachment.download', $att) }}"><x-icon name="paperclip" /> <span>{{ $att->original_name }}</span></a>
        @endforeach
        <div class="chat-time">{{ $message->sent_at->copy()->timezone(config('kemahasiswaan.timezone'))->format('d M H:i') }}@if ($mine)<span>· {{ $read ? 'Dibaca' : 'Terkirim' }}</span>@endif</div>
    </div>
</div>
