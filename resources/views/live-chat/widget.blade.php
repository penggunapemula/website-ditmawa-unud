<div class="lc">
    <section class="lc-box" id="lc-box" hidden aria-label="Live chat">
<<<<<<< HEAD
        <header><strong>Butuh bantuan?</strong>
            <select id="lc-mode" aria-label="Dijawab oleh"><option value="ai">Asisten AI</option><option value="operator">Operator</option></select>
        </header>
        @if(Route::has('chat.index') && auth()->check())<a class="lc-dosen" href="{{ route('chat.index') }}">Chat dengan dosen</a>@elseif(Route::has('login'))<a class="lc-dosen" href="{{ route('login') }}">Masuk untuk chat dengan dosen</a>@endif
        <div class="lc-log" id="lc-log" aria-live="polite"></div>
        <form id="lc-form"><input id="lc-input" maxlength="1000" required placeholder="Tulis pertanyaan" aria-label="Pesan"><button>Kirim</button></form>
    </section>
    <button class="lc-fab" id="lc-fab" type="button" aria-expanded="false" aria-controls="lc-box" aria-label="Buka live chat"><svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12a8 8 0 0 1-11.5 7.2L4 21l1.8-5.500A8 8 0 1 1 21 12Z"/></svg></button>
=======
        <header><img src="{{ asset('images/unud-logo.png') }}" alt="Logo Universitas Udayana" width="40" height="40"><div><strong>Bantuan Kemahasiswaan</strong><small id="lc-status">Dijawab asisten AI</small></div><button type="button" id="lc-close" aria-label="Tutup chat">✕</button></header>
        <div class="lc-modes" role="group" aria-label="Dijawab oleh"><button type="button" data-mode="ai" aria-pressed="true">Asisten AI</button><button type="button" data-mode="operator" aria-pressed="false">Operator</button></div>
        @if(Route::has('chat.index') && auth()->check())<a class="lc-dosen" href="{{ route('chat.index') }}">Chat dengan dosen</a>@elseif(Route::has('login'))<a class="lc-dosen" href="{{ route('login') }}">Masuk untuk chat dengan dosen</a>@endif
        <div class="lc-log" id="lc-log" aria-live="polite"></div>
        <div class="lc-quick">@foreach(['Apa itu PKM?', 'Cara daftar P2MW', 'Syarat Pilmapres'] as $q)<button type="button">{{ $q }}</button>@endforeach</div>
        <p class="lc-error" id="lc-error" role="alert" hidden>Pesan gagal terkirim. Coba lagi sebentar.</p>
        <form id="lc-form"><input id="lc-input" maxlength="1000" required placeholder="Tulis pertanyaan" aria-label="Pesan" autocomplete="off"><button>Kirim</button></form>
    </section>
    <button class="lc-fab" id="lc-fab" type="button" aria-expanded="false" aria-controls="lc-box" aria-label="Buka live chat"><svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12a8 8 0 0 1-11.5 7.2L4 21l1.8-5.5A8 8 0 1 1 21 12Z"/></svg></button>
>>>>>>> main
</div>
<script>
(() => {
    const $ = id => document.getElementById('lc-' + id), url = @json(route('live-chat.send', [], false));
<<<<<<< HEAD
    let busy = false;
    const draw = list => {
        $('log').replaceChildren(...(list.length ? list : [{sender: 'ai', body: 'Halo! Ada yang bisa dibantu?'}]).map(m => {
            const p = document.createElement('p');
            p.className = m.sender === 'user' ? 'me' : '';
            p.textContent = (m.sender === 'operator' ? 'Operator: ' : '') + m.body;
            return p;
        }));
=======
    let busy = false, mode = 'ai', last = '';
    const bubble = (cls, text) => Object.assign(document.createElement('p'), {className: cls, textContent: text});
    const draw = list => {
        const key = JSON.stringify(list);
        if (key === last) return;
        last = key;
        $('log').replaceChildren(...(list.length ? list : [{sender: 'ai', body: 'Halo! Ada yang bisa dibantu?'}]).map(m => bubble(m.sender === 'user' ? 'me' : '', (m.sender === 'operator' ? 'Operator: ' : '') + m.body)));
>>>>>>> main
        $('log').scrollTop = $('log').scrollHeight;
    };
    const load = async () => {
        if (busy || $('box').hidden) return;
        const r = await fetch(url, {headers: {Accept: 'application/json'}});
        if (r.ok && !busy) draw((await r.json()).messages);
    };
<<<<<<< HEAD
    $('fab').onclick = () => { $('box').hidden = !$('box').hidden; $('fab').setAttribute('aria-expanded', !$('box').hidden); load(); };
=======
    const toggle = open => { $('box').hidden = !open; $('fab').setAttribute('aria-expanded', open); if (open) { load(); $('input').focus(); } };
    $('fab').onclick = () => toggle($('box').hidden);
    $('close').onclick = () => toggle(false);
    $('box').onkeydown = e => { if (e.key === 'Escape') toggle(false); };
    document.querySelectorAll('.lc-modes button').forEach(b => b.onclick = () => {
        mode = b.dataset.mode;
        b.parentNode.querySelectorAll('button').forEach(x => x.setAttribute('aria-pressed', x === b));
        $('status').textContent = mode === 'ai' ? 'Dijawab asisten AI' : 'Pesan diteruskan ke operator';
    });
    document.querySelectorAll('.lc-quick button').forEach(b => b.onclick = () => { $('input').value = b.textContent; $('form').requestSubmit(); });
>>>>>>> main
    $('form').onsubmit = async e => {
        e.preventDefault();
        if (busy) return;
        busy = true;
<<<<<<< HEAD
        const body = $('input').value;
        try {
            const r = await fetch(url, {method: 'POST', headers: {'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': @json(csrf_token())}, body: JSON.stringify({body, mode: $('mode').value})});
            if (!r.ok) throw 0;
            draw((await r.json()).messages);
            $('input').value = '';
        } catch { alert('Pesan gagal terkirim. Coba lagi sebentar.'); }
=======
        $('error').hidden = true;
        const body = $('input').value, mine = bubble('me', body), typing = bubble('typing', '');
        typing.innerHTML = '<i></i><i></i><i></i>';
        $('log').append(mine, ...(mode === 'ai' ? [typing] : []));
        $('log').scrollTop = $('log').scrollHeight;
        $('input').value = '';
        try {
            const r = await fetch(url, {method: 'POST', headers: {'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': @json(csrf_token())}, body: JSON.stringify({body, mode})});
            if (!r.ok) throw 0;
            last = '';
            draw((await r.json()).messages);
        } catch { mine.remove(); typing.remove(); $('input').value = body; $('error').hidden = false; }
>>>>>>> main
        busy = false;
    };
    setInterval(load, 5000);
})();
<<<<<<< HEAD
</script>
=======
</script>
>>>>>>> main
