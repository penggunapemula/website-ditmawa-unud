<div class="lc">
    <section class="lc-box" id="lc-box" hidden aria-label="Live chat">
        <header><strong>Butuh bantuan?</strong>
            <select id="lc-mode" aria-label="Dijawab oleh"><option value="ai">Asisten AI</option><option value="operator">Operator</option></select>
        </header>
        <?php if(Route::has('chat.index') && auth()->check()): ?><a class="lc-dosen" href="<?php echo e(route('chat.index')); ?>">Chat dengan dosen</a><?php elseif(Route::has('login')): ?><a class="lc-dosen" href="<?php echo e(route('login')); ?>">Masuk untuk chat dengan dosen</a><?php endif; ?>
        <div class="lc-log" id="lc-log" aria-live="polite"></div>
        <form id="lc-form"><input id="lc-input" maxlength="1000" required placeholder="Tulis pertanyaan" aria-label="Pesan"><button>Kirim</button></form>
    </section>
    <button class="lc-fab" id="lc-fab" type="button" aria-expanded="false" aria-controls="lc-box" aria-label="Buka live chat"><svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12a8 8 0 0 1-11.5 7.2L4 21l1.8-5.500A8 8 0 1 1 21 12Z"/></svg></button>
</div>
<script>
(() => {
    const $ = id => document.getElementById('lc-' + id), url = <?php echo json_encode(route('live-chat.send', [], false)) ?>;
    let busy = false;
    const draw = list => {
        $('log').replaceChildren(...(list.length ? list : [{sender: 'ai', body: 'Halo! Ada yang bisa dibantu?'}]).map(m => {
            const p = document.createElement('p');
            p.className = m.sender === 'user' ? 'me' : '';
            p.textContent = (m.sender === 'operator' ? 'Operator: ' : '') + m.body;
            return p;
        }));
        $('log').scrollTop = $('log').scrollHeight;
    };
    const load = async () => {
        if (busy || $('box').hidden) return;
        const r = await fetch(url, {headers: {Accept: 'application/json'}});
        if (r.ok && !busy) draw((await r.json()).messages);
    };
    $('fab').onclick = () => { $('box').hidden = !$('box').hidden; $('fab').setAttribute('aria-expanded', !$('box').hidden); load(); };
    $('form').onsubmit = async e => {
        e.preventDefault();
        if (busy) return;
        busy = true;
        const body = $('input').value;
        try {
            const r = await fetch(url, {method: 'POST', headers: {'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': <?php echo json_encode(csrf_token(), 15, 512) ?>}, body: JSON.stringify({body, mode: $('mode').value})});
            if (!r.ok) throw 0;
            draw((await r.json()).messages);
            $('input').value = '';
        } catch { alert('Pesan gagal terkirim. Coba lagi sebentar.'); }
        busy = false;
    };
    setInterval(load, 5000);
})();
</script><?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\sistem-kemahasiswaan\resources\views/live-chat/widget.blade.php ENDPATH**/ ?>