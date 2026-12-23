@extends('layouts.app')
@section('title', 'Live Chat Operator')
@section('content')
<h1 class="page-title">Live chat operator</h1>
<div class="lc-inbox operator-inbox">
    <nav class="card operator-chat-list" aria-label="Daftar percakapan" data-operator-chat-list data-endpoint="{{ route('live-chat.operator.chats') }}" data-chat-url="{{ route('live-chat.inbox', ['chat' => '__CHAT__']) }}" data-active-chat="{{ $active?->id ?? '' }}">
        <h2>Percakapan terbaru</h2>
        @forelse($chats as $c)
            <a @class(['operator-chat-link', 'is-active' => $active?->id === $c->id]) href="{{ route('live-chat.inbox', ['chat' => $c->id]) }}">
                <span class="operator-chat-avatar">{{ mb_strtoupper(mb_substr($c->name, 0, 1)) }}</span>
                <span><strong>{{ $c->name }}</strong><small>Percakapan #{{ $c->id }} · {{ $c->mode === 'ai' ? 'Asisten AI' : 'Operator' }}</small></span>
                <time>{{ \Illuminate\Support\Carbon::parse($c->updated_at)->translatedFormat('d M') }}</time>
            </a>
        @empty
            <p>Belum ada percakapan. Pertanyaan baru akan muncul di sini.</p>
        @endforelse
    </nav>
    <section class="card operator-chat-panel" aria-label="Isi percakapan">
        @if($active)
            <header><span class="operator-chat-avatar">{{ mb_strtoupper(mb_substr($active->name, 0, 1)) }}</span><div><h2>{{ $active->name }}</h2><p>Pengunjung · Percakapan #{{ $active->id }}</p></div></header>
        @endif
        <div class="operator-chat-messages" @if($active) data-operator-chat-messages data-endpoint="{{ route('live-chat.operator.messages', $active->id) }}" aria-live="polite" @endif>
            @foreach($messages as $m)
                <article @class(['operator-chat-message', 'is-operator' => $m->sender === 'operator', 'is-ai' => $m->sender === 'ai'])>
                    <strong>{{ ['user' => 'Pengguna', 'ai' => 'Asisten AI', 'operator' => 'Operator'][$m->sender] }}</strong>
                    <p>{{ $m->body }}</p>
                </article>
            @endforeach
            @if(!$active)<p class="operator-chat-empty">Pilih percakapan untuk melihat dan membalas pesan secara langsung.</p>@endif
        </div>
        @if($active)
            <form class="operator-chat-reply" method="post" action="{{ route('live-chat.reply', $active->id) }}">@csrf<textarea class="input" name="body" required maxlength="2000" aria-label="Tulis balasan" placeholder="Tulis balasan yang jelas dan ramah…"></textarea><button class="btn btn-primary">Kirim balasan</button></form>
        @endif
    </section>
</div>
@endsection
@push('scripts')
    <script>
        (() => {
            const list = document.querySelector('[data-operator-chat-list]');
            const thread = document.querySelector('[data-operator-chat-messages]');
            let currentChats = '';
            let currentMessages = '';
            const labels = {user: 'Pengguna', ai: 'Asisten AI', operator: 'Operator'};
            const renderChats = chats => {
                const next = JSON.stringify(chats);
                if (next === currentChats) return;
                currentChats = next;
                list.replaceChildren(...[
                    Object.assign(document.createElement('h2'), {textContent: 'Percakapan terbaru'}),
                    ...chats.map(chat => {
                        const link = document.createElement('a');
                        link.className = 'operator-chat-link' + (String(chat.id) === list.dataset.activeChat ? ' is-active' : '');
                        link.href = list.dataset.chatUrl.replace('__CHAT__', encodeURIComponent(String(chat.id)));
                        if (String(chat.id) === list.dataset.activeChat) link.setAttribute('aria-current', 'page');
                        const avatar = Object.assign(document.createElement('span'), {className: 'operator-chat-avatar', textContent: (chat.name || 'P').slice(0, 1).toLocaleUpperCase('id-ID')});
                        const content = document.createElement('span');
                        content.append(
                            Object.assign(document.createElement('strong'), {textContent: chat.name || 'Pengunjung'}),
                            Object.assign(document.createElement('small'), {textContent: 'Percakapan #' + chat.id + ' · ' + (chat.mode === 'ai' ? 'Asisten AI' : 'Operator')})
                        );
                        const time = Object.assign(document.createElement('time'), {
                            textContent: new Intl.DateTimeFormat('id-ID', {day: '2-digit', month: 'short'}).format(new Date(chat.updated_at))
                        });
                        link.append(avatar, content, time);
                        return link;
                    })
                ]);
                if (!chats.length) {
                    list.append(Object.assign(document.createElement('p'), {textContent: 'Belum ada percakapan. Pertanyaan baru akan muncul di sini.'}));
                }
            };
            const render = messages => {
                const next = JSON.stringify(messages);
                if (next === currentMessages) return;
                currentMessages = next;
                thread.replaceChildren(...messages.map(message => {
                    const item = document.createElement('article');
                    item.className = 'operator-chat-message' + (message.sender === 'operator' ? ' is-operator' : '') + (message.sender === 'ai' ? ' is-ai' : '');
                    const sender = document.createElement('strong');
                    sender.textContent = labels[message.sender] || 'Pengguna';
                    const body = document.createElement('p');
                    body.textContent = message.body;
                    item.append(sender, body);
                    return item;
                }));
                thread.scrollTop = thread.scrollHeight;
            };
            const refresh = async () => {
                try {
                    const response = await fetch(list.dataset.endpoint, {headers: {Accept: 'application/json'}});
                    if (!response.ok) throw new Error('Gagal memuat daftar percakapan.');
                    renderChats((await response.json()).chats);
                } catch (error) {
                    console.error(error);
                }
            };
            const refreshMessages = async () => {
                if (!thread) return;
                try {
                    const response = await fetch(thread.dataset.endpoint, {headers: {Accept: 'application/json'}});
                    if (!response.ok) throw new Error('Gagal memuat pesan percakapan.');
                    render((await response.json()).messages);
                } catch (error) {
                    console.error(error);
                }
            };
            refresh();
            refreshMessages();
            window.setInterval(refresh, 10000);
            window.setInterval(refreshMessages, 4000);
        })();
    </script>
@endpush
