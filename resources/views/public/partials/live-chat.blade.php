@php($open = $site->isOpenNow())
@php($hours = $site->service_hours ?: ($site->open_time && $site->close_time ? "Hari kerja {$site->open_time} sampai {$site->close_time} WITA" : 'Tinggalkan pesan, operator akan membalas.'))
<button type="button" class="lc-launcher" data-lc-launcher aria-label="Buka live chat" aria-haspopup="dialog">
    <x-icon name="chat"/>
    <b class="lc-badge" data-lc-badge hidden></b>
</button>
<div class="lc-greet" data-lc-greet hidden>
    <button type="button" class="lc-greet-text" data-lc-greet-open>Ada yang bisa dibantu? Tanyakan di sini.</button>
    <button type="button" class="icon-btn" data-lc-greet-close aria-label="Tutup sapaan"><x-icon name="x"/></button>
</div>
<dialog class="lc" id="chat" data-chat data-url="{{ route('live-chat.send') }}" data-rate="{{ route('live-chat.rate') }}" data-active="{{ session()->has('live_chat') ? 1 : 0 }}" data-open-now="{{ $open ? 1 : 0 }}" aria-labelledby="chat-title">
    <header class="lc-head">
        <x-orbit class="lc-head-ring"/>
        <div class="lc-who">
            <span class="lc-avatar" aria-hidden="true"><x-icon name="sparkle"/></span>
            <div>
                <h2 id="chat-title" data-lc-name>Asisten Ditmawa</h2>
                <p class="lc-status"><i data-lc-dot class="is-on" aria-hidden="true"></i><span data-lc-status>Asisten AI siap menjawab</span></p>
                <p class="lc-hours">{{ $hours }}</p>
            </div>
            <button type="button" class="icon-btn lc-expand" data-lc-expand aria-label="Perbesar panel" aria-pressed="false"><x-icon name="maximize"/></button>
            <button type="button" class="icon-btn" data-close aria-label="Tutup live chat"><x-icon name="x"/></button>
        </div>
        <div class="lc-tabs" role="radiogroup" aria-label="Tujuan pesan">
            <span class="lc-thumb" aria-hidden="true"></span>
            <button type="button" role="radio" aria-checked="true" data-lc-mode="ai">Asisten AI</button>
            <button type="button" role="radio" aria-checked="false" tabindex="-1" data-lc-mode="operator">Operator</button>
        </div>
    </header>
    <div class="lc-body">
        <div class="lc-log" data-lc-log role="log" aria-label="Percakapan" tabindex="0">
            <div class="lc-intro" data-lc-intro>
                <p class="lc-hello"><span data-lc-hello>Halo</span>! Ada yang bisa dibantu?</p>
                <div class="lc-topics">
                    @foreach([['graduation', 'Beasiswa', 'Beasiswa apa yang sedang dibuka?'], ['flask', 'PKM', 'Bagaimana alur daftar PKM?'], ['users', 'Ormawa', 'Apa saja UKM yang ada?'], ['phone', 'Kontak', 'Kontak dan jam layanan']] as [$icon, $label, $question])
                        <button type="button" data-lc-ask="{{ $question }}"><x-icon :name="$icon"/><strong>{{ $label }}</strong><span>{{ $question }}</span></button>
                    @endforeach
                </div>
                <p class="lc-note">Jawaban otomatis bisa keliru; periksa halaman sumbernya. Jangan kirim data pribadi.</p>
            </div>
            <p class="lc-loading" data-lc-loading hidden>Memuat percakapan…</p>
            <p class="lc-error" data-lc-error role="alert" hidden><span>Percakapan belum bisa dimuat.</span> <button type="button" data-lc-reload>Coba lagi</button></p>
            <ol class="lc-messages" data-lc-messages></ol>
        </div>
        <button type="button" class="lc-latest" data-lc-latest hidden><x-icon name="chevron-down"/>Pesan terbaru</button>
    </div>
    <form class="lc-form" data-lc-form>
        <div class="lc-box">
            <label class="sr-only" for="chat-body">Pesan</label>
            <textarea id="chat-body" name="body" rows="1" maxlength="1000" placeholder="Tulis pesan" enterkeyhint="send" aria-describedby="chat-help"></textarea>
            <button class="lc-send" aria-label="Kirim pesan"><x-icon name="send"/></button>
        </div>
        <p class="lc-meta"><span id="chat-help">Enter kirim · Shift+Enter baris baru</span><span data-lc-count>0/1000</span></p>
        <p class="sr-only" role="status" data-lc-announce></p>
    </form>
</dialog>
