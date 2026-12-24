// Alat bantu operator: konfirmasi hapus, pilih massal, dan editor konten.
const $ = (s, root = document) => root.querySelector(s);
const $$ = (s, root = document) => [...root.querySelectorAll(s)];

// Konfirmasi sebelum menghapus.
document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-ask]');
    if (!btn || btn.dataset.confirmed) return;
    e.preventDefault();
    const dialog = document.createElement('dialog');
    dialog.className = 'ask';
    dialog.innerHTML = '<h2></h2><form method="dialog"><button class="btn btn-secondary" value="no">Batal</button><button class="btn btn-danger" value="yes">Ya, hapus</button></form>';
    $('h2', dialog).textContent = btn.dataset.ask;
    document.body.append(dialog);
    dialog.addEventListener('close', () => {
        if (dialog.returnValue === 'yes') { btn.dataset.confirmed = '1'; btn.click(); }
        dialog.remove();
    });
    dialog.showModal();
});

const rows = $$('[data-row]');
if ($('[data-bulk-bar]')) {
    const update = () => {
        const n = rows.filter((r) => r.checked).length;
        $('[data-bulk-count]').textContent = n ? `${n} dipilih` : '';
        $$('[data-bulk-bar] button').forEach((b) => { b.disabled = !n; });
    };
    $('[data-check-all]').addEventListener('change', (e) => { rows.forEach((r) => { r.checked = e.target.checked; }); update(); });
    rows.forEach((r) => r.addEventListener('change', update));
}

const form = $('[data-editor]');
if (form) {
    const key = `draft:${form.dataset.editor}`;
    const area = $('.rich-editor-area', form);
    const fields = () => $$('input[name]:not([type=file]):not([type=hidden]):not([type=checkbox]), textarea[name]:not([hidden]), select[name]', form);
    const note = $('[data-saved]', form);
    let dirty = false;
    let timer;

    // Draf otomatis di perangkat ini.
    const save = () => {
        const data = Object.fromEntries(fields().map((f) => [f.name, f.value]));
        if (area) data.content = area.innerHTML;
        try { localStorage.setItem(key, JSON.stringify(data)); note.textContent = 'Draf tersimpan di perangkat ini'; } catch { note.textContent = ''; }
    };
    let old = null;
    try { old = JSON.parse(localStorage.getItem(key)); } catch { /* abaikan */ }
    if (old) {
        const restore = document.createElement('button');
        restore.type = 'button';
        restore.className = 'btn btn-secondary btn-sm restore';
        restore.textContent = 'Pulihkan tulisan yang belum tersimpan';
        restore.onclick = () => {
            fields().forEach((f) => { if (f.name in old) f.value = old[f.name]; });
            if (area && old.content) { area.innerHTML = old.content; $('textarea[name=content]', form).value = old.content; }
            restore.remove();
        };
        form.prepend(restore);
    }
    form.addEventListener('input', () => { dirty = true; clearTimeout(timer); timer = setTimeout(save, 800); });
    window.addEventListener('beforeunload', (e) => { if (dirty) e.preventDefault(); });
    document.addEventListener('keydown', (e) => {
        if ((e.ctrlKey || e.metaKey) && e.key === 's') { e.preventDefault(); form.requestSubmit($('[data-status="draft"], [data-publish="0"]', form)); }
    });

    form.addEventListener('submit', (e) => {
        const b = e.submitter;
        if (b?.dataset.status) form.elements.status.value = b.dataset.status;
        if (b?.dataset.publish) $('input[type=hidden][name=is_published]', form).value = b.dataset.publish;
        if (area) {
            $('textarea[name=content]', form).value = area.innerHTML;
            if (!area.textContent.trim()) { e.preventDefault(); note.textContent = 'Isi berita masih kosong.'; area.focus(); return; }
        }
        save();
        dirty = false;
        // Draf lokal dihapus setelah halaman daftar menampilkan pesan berhasil.
        sessionStorage.setItem('sent-draft', key);
    });

    // Penghitung huruf.
    $$('[data-count]', form).forEach((f) => {
        const c = document.createElement('small');
        const show = () => { c.textContent = `${f.value.length}/${f.maxLength}`; };
        f.after(c); f.addEventListener('input', show); show();
    });

    // Gambar: pratinjau dan tarik-lepas.
    const drop = $('.drop', form);
    if (drop) {
        const input = $('input[type=file]', drop);
        const show = () => {
            if (!input.files[0]) return;
            const img = $('[data-preview]', drop);
            img.src = URL.createObjectURL(input.files[0]);
            img.hidden = false;
        };
        input.addEventListener('change', show);
        ['dragover', 'drop'].forEach((t) => drop.addEventListener(t, (e) => {
            e.preventDefault();
            if (t === 'drop' && e.dataTransfer.files[0]?.type.startsWith('image/')) { input.files = e.dataTransfer.files; show(); }
        }));
    }

    $('[data-show-preview]', form)?.addEventListener('click', () => {
        const d = $('[data-preview-dialog]');
        $('h1', d).textContent = form.elements.title.value || 'Tanpa judul';
        $('article div', d).innerHTML = area.innerHTML;
        d.showModal();
    });
}
if ($('[data-toast-stack]')) {
    const sent = sessionStorage.getItem('sent-draft');
    if (sent) { localStorage.removeItem(sent); sessionStorage.removeItem('sent-draft'); }
}

// Halaman artikel: bilah progres baca dan tombol bagikan.
const article = $('.news-detail');
if (article) {
    const bar = document.body.appendChild(Object.assign(document.createElement('div'), { className: 'read-bar' }));
    addEventListener('scroll', () => {
        const max = document.documentElement.scrollHeight - innerHeight;
        bar.style.transform = `scaleX(${max > 0 ? scrollY / max : 1})`;
    }, { passive: true });
    const share = Object.assign(document.createElement('button'), { type: 'button', className: 'btn btn-secondary btn-sm', textContent: 'Bagikan' });
    share.onclick = async () => {
        try {
            if (navigator.share) await navigator.share({ title: document.title, url: location.href });
            else { await navigator.clipboard.writeText(location.href); share.textContent = 'Tautan disalin'; }
        } catch { /* dibatalkan */ }
    };
    $('header', article).append(share);
}
