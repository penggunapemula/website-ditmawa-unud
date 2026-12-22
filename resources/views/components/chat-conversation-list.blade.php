@props(['conversations'])
@php($me = auth()->user())
<section class="card chat-list">
    <div class="chat-search"><input type="search" class="input" placeholder="Cari percakapan…" data-chat-filter aria-label="Cari percakapan"></div>
    <div data-chat-items>
        @forelse ($conversations as $c)
            @php($title = $c->displayTitle($me))
            <a href="{{ route('chat.show', $c) }}" @class(['chat-item', 'is-unread' => $c->unread_count]) data-chat-title="{{ \Illuminate\Support\Str::lower($title) }}">
                <span class="avatar">{{ collect(preg_split('/\s+/', $title))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('') }}</span>
                <span style="min-width:0">
                    <span class="name">{{ $title }} <span class="chip-type">{{ $c->type->label() }}</span>@if ($c->status->value === 'completed')<span class="chip-type chip-done">Selesai</span>@endif</span>
                    <span class="preview" style="display:block">{{ $c->latestMessage?->body ?? ($c->latestMessage ? '📎 Lampiran' : 'Belum ada pesan') }}</span>
                </span>
                <span class="chat-meta"><span>{{ $c->latestMessage?->sent_at?->diffForHumans(short: true) }}</span>@if ($c->unread_count)<span class="chat-unread">{{ $c->unread_count }}</span>@endif</span>
            </a>
        @empty
            <x-empty-state icon="chat" title="Belum ada percakapan" text="Mulai percakapan dengan dosen pembimbing atau admin." />
        @endforelse
    </div>
</section>
<script>
document.querySelector('[data-chat-filter]')?.addEventListener('input', e => {
    const q = e.target.value.trim().toLowerCase();
    document.querySelectorAll('[data-chat-title]').forEach(el => el.style.display = el.dataset.chatTitle.includes(q) ? '' : 'none');
});
</script>
