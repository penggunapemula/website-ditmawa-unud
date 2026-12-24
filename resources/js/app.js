import './bootstrap';
import './ruang';
import './operator';

/**
 * Perilaku global kerangka aplikasi: sidebar, dropdown, toast, modal, konfirmasi, loading state.
 * Skrip khusus modul berada di app/Modules/<Modul>/Resources/js.
 */
const root = document.body;
const shell = document.getElementById('shell');
const COLLAPSE_KEY = 'sidebar-collapsed';

// Sidebar: collapse di desktop (diingat), drawer di tablet/mobile.
const isDesktop = () => window.matchMedia('(min-width: 1025px)').matches;
try { if (shell && localStorage.getItem(COLLAPSE_KEY) === '1' && isDesktop()) shell.classList.add('is-collapsed'); } catch { /* storage tidak tersedia */ }

document.querySelectorAll('[data-nav-toggle]').forEach((btn) => btn.addEventListener('click', () => {
    if (isDesktop()) {
        const collapsed = shell.classList.toggle('is-collapsed');
        try { localStorage.setItem(COLLAPSE_KEY, collapsed ? '1' : '0'); } catch { /* abaikan */ }
    } else {
        shell.classList.toggle('nav-open');
    }
}));
// Drawer: tutup dengan Esc atau saat menu dipilih.
document.addEventListener('keydown', (e) => { if (e.key === 'Escape') shell?.classList.remove('nav-open'); });
document.querySelectorAll('.sidebar .nav-link').forEach((a) => a.addEventListener('click', () => shell.classList.remove('nav-open')));
document.querySelectorAll('[data-nav-close]').forEach((el) => el.addEventListener('click', () => shell.classList.remove('nav-open')));

// Dropdown <details>: tutup saat klik di luar atau menekan Esc.
document.addEventListener('click', (e) => {
    document.querySelectorAll('details.dd[open]').forEach((d) => { if (!d.contains(e.target)) d.removeAttribute('open'); });
});
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') document.querySelectorAll('details.dd[open]').forEach((d) => d.removeAttribute('open'));
});

// Toast otomatis hilang.
document.querySelectorAll('[data-toast-stack]').forEach((stack) => {
    const close = () => stack.remove();
    stack.querySelector('[data-toast-close]')?.addEventListener('click', close);
    setTimeout(close, 6000);
});

// Modal <dialog>: tombol buka/tutup deklaratif.
document.addEventListener('click', (e) => {
    const open = e.target.closest('[data-modal-open]');
    if (open) { document.getElementById(open.dataset.modalOpen)?.showModal(); return; }
    if (e.target.closest('[data-modal-close]')) { e.target.closest('dialog')?.close(); return; }
    if (e.target.matches('dialog.modal')) e.target.close(); // klik latar
});

// Konfirmasi aksi berisiko: <form data-confirm="pesan">.
document.addEventListener('submit', (e) => {
    const form = e.target.closest('form[data-confirm]');
    if (form && !window.confirm(form.dataset.confirm)) e.preventDefault();
});

// Cegah kirim ganda & tampilkan loading pada tombol submit.
document.addEventListener('submit', (e) => {
    const form = e.target;
    if (e.defaultPrevented || !(form instanceof HTMLFormElement) || form.dataset.noLoading !== undefined) return;
    const btn = form.querySelector('button:not([type]), button[type="submit"]');
    if (btn && !btn.disabled) {
        setTimeout(() => { btn.disabled = true; btn.classList.add('is-loading'); }, 0);
        setTimeout(() => { btn.disabled = false; btn.classList.remove('is-loading'); }, 15000);
    }
});

// Tampilkan/sembunyikan kata sandi.
document.querySelectorAll('[data-pw-toggle]').forEach((btn) => btn.addEventListener('click', () => {
    const input = btn.parentElement.querySelector('input');
    input.type = input.type === 'password' ? 'text' : 'password';
}));

// Input berkas: tampilkan nama berkas terpilih pada dropzone.
document.querySelectorAll('.dropzone input[type="file"]').forEach((input) => input.addEventListener('change', () => {
    const zone = input.closest('.dropzone');
    const name = input.files[0]?.name;
    zone.classList.toggle('has-file', Boolean(name));
    const label = zone.querySelector('[data-file-name]');
    if (label && name) label.textContent = name;
}));

root.classList.add('is-ready');

// Rich text editor ringkas untuk CMS berita.
document.querySelectorAll('[data-rich-editor]').forEach((editor) => {
    const area = editor.querySelector('.rich-editor-area');
    const hidden = editor.querySelector('textarea');
    const sync = () => { hidden.value = area.innerHTML.trim(); };
    area.addEventListener('input', sync);
    editor.closest('form')?.addEventListener('submit', sync);
    editor.querySelectorAll('[data-command]').forEach((button) => button.addEventListener('click', () => {
        area.focus();
        document.execCommand(button.dataset.command, false, button.dataset.value || null);
        sync();
    }));
});

// Navigasi publik responsif.
const publicMenu = document.querySelector('[data-public-menu]');
const publicNav = document.querySelector('[data-public-nav]');
publicMenu?.addEventListener('click', () => {
    const open = publicNav.classList.toggle('is-open');
    publicMenu.setAttribute('aria-expanded', open ? 'true' : 'false');
});

// Daftar bacaan lokal untuk berita dan pengumuman.
const readingDialog = document.querySelector('[data-reading-list-dialog]');
if (readingDialog) {
    const READING_LIST_KEY = 'unud-reading-list-v1';
    const status = readingDialog.querySelector('[data-reading-list-status]');
    const list = readingDialog.querySelector('[data-reading-list-items]');
    const empty = readingDialog.querySelector('[data-reading-list-empty]');
    const isSavedItem = (item) => item && typeof item.id === 'string' && typeof item.title === 'string'
        && typeof item.url === 'string' && safeReadingUrl(item.url);
    const safeReadingUrl = (value) => {
        try {
            const url = new URL(value, location.href);
            return url.origin === location.origin && /^\/(berita|pengumuman)\//.test(url.pathname)
                ? `${url.pathname}${url.search}${url.hash}` : null;
        } catch {
            return null;
        }
    };
    const readReadingList = () => {
        try {
            const stored = localStorage.getItem(READING_LIST_KEY);
            const entries = stored ? JSON.parse(stored) : [];
            return Array.isArray(entries) ? entries.filter(isSavedItem) : [];
        } catch {
            status.textContent = 'Penyimpanan browser tidak tersedia. Periksa pengaturan privasi browser.';
            return null;
        }
    };
    const writeReadingList = (entries) => {
        try {
            localStorage.setItem(READING_LIST_KEY, JSON.stringify(entries));
            return true;
        } catch {
            status.textContent = 'Perubahan tidak dapat disimpan. Periksa ruang penyimpanan browser.';
            return false;
        }
    };
    const renderReadingList = () => {
        const entries = readReadingList();
        if (!entries) return;
        const savedIds = new Set(entries.map((entry) => entry.id));
        document.querySelectorAll('[data-reading-list-count]').forEach((counter) => { counter.textContent = String(entries.length); });
        document.querySelectorAll('[data-reading-list-item]').forEach((button) => {
            const saved = savedIds.has(button.dataset.readingListItem);
            button.setAttribute('aria-pressed', String(saved));
            button.textContent = saved ? 'Tersimpan' : 'Simpan untuk nanti';
        });
        list.replaceChildren(...entries.map((entry) => {
            const item = document.createElement('li');
            const link = document.createElement('a');
            link.href = safeReadingUrl(entry.url);
            link.textContent = entry.title;
            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'reading-list-remove';
            remove.dataset.readingListRemove = entry.id;
            remove.textContent = 'Hapus';
            item.append(link, remove);
            return item;
        }));
        empty.hidden = entries.length > 0;
    };
    const saveButton = (button) => {
        const entries = readReadingList();
        if (!entries) return;
        const id = button.dataset.readingListItem;
        const next = entries.some((entry) => entry.id === id)
            ? entries.filter((entry) => entry.id !== id)
            : [...entries, { id, title: button.dataset.readingListTitle, url: button.dataset.readingListUrl }];
        if (writeReadingList(next)) {
            status.textContent = next.some((entry) => entry.id === id) ? 'Disimpan ke daftar bacaan.' : 'Dihapus dari daftar bacaan.';
            renderReadingList();
        }
    };
    document.addEventListener('click', (event) => {
        const save = event.target.closest('[data-reading-list-item]');
        if (save) { saveButton(save); return; }
        const remove = event.target.closest('[data-reading-list-remove]');
        if (remove) {
            const entries = readReadingList();
            if (!entries) return;
            const next = entries.filter((entry) => entry.id !== remove.dataset.readingListRemove);
            if (writeReadingList(next)) {
                status.textContent = 'Dihapus dari daftar bacaan.';
                renderReadingList();
            }
        }
    });
    document.querySelector('[data-reading-list-open]')?.addEventListener('click', () => {
        renderReadingList();
        if (!readingDialog.open) readingDialog.showModal();
        publicNav?.classList.remove('is-open');
        publicMenu?.setAttribute('aria-expanded', 'false');
    });
    readingDialog.querySelectorAll('[data-reading-list-close]').forEach((button) => button.addEventListener('click', () => readingDialog.close()));
    readingDialog.addEventListener('click', (event) => { if (event.target === readingDialog) readingDialog.close(); });
    addEventListener('storage', (event) => { if (event.key === READING_LIST_KEY) renderReadingList(); });
    renderReadingList();
}

// Pencarian kata kunci pada tabel (client-side) — tampil bila baris cukup banyak.
document.querySelectorAll('[data-filterable]').forEach((wrap) => {
    const rows = [...wrap.querySelectorAll('tbody tr')].filter((r) => r.children.length > 1 || !r.querySelector('.empty'));
    if (rows.length < 6) return;
    const tools = document.createElement('div');
    tools.className = 'table-tools';
    tools.innerHTML = '<input type="search" class="input" placeholder="Cari di tabel…" aria-label="Cari di tabel"><span class="count"></span>';
    wrap.before(tools);
    const input = tools.querySelector('input');
    const count = tools.querySelector('.count');
    const apply = () => {
        const q = input.value.trim().toLowerCase();
        let shown = 0;
        rows.forEach((r) => { const hit = !q || r.textContent.toLowerCase().includes(q); r.classList.toggle('is-filtered-out', !hit); if (hit) shown++; });
        count.textContent = q ? `${shown} dari ${rows.length} baris` : '';
    };
    input.addEventListener('input', apply);
});

// Pencarian menu cepat (Ctrl/⌘ + K).
const menuLinks = [...document.querySelectorAll('.sidebar .nav-link')];
if (menuLinks.length) {
    const d = document.createElement('dialog');
    d.className = 'cmdk';
    d.innerHTML = '<input class="input" placeholder="Ketik nama menu…" aria-label="Cari menu"><div></div>';
    document.body.append(d);
    const input = d.querySelector('input'), list = d.querySelector('div');
    const draw = () => list.replaceChildren(...menuLinks.filter((a) => a.title.toLowerCase().includes(input.value.toLowerCase())).map((a) => Object.assign(document.createElement('a'), { href: a.href, textContent: a.title })));
    input.addEventListener('input', draw);
    input.addEventListener('keydown', (e) => { if (e.key === 'Enter') list.firstElementChild?.click(); });
    d.addEventListener('click', (e) => { if (e.target === d) d.close(); });
    document.addEventListener('keydown', (e) => {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') { e.preventDefault(); input.value = ''; draw(); d.showModal(); }
    });
}

// Isi otomatis akun demo di halaman masuk.
document.querySelectorAll('[data-demo]').forEach((b) => b.addEventListener('click', () => {
    document.getElementById('email').value = b.dataset.demo;
    document.getElementById('password').value = 'password';
    b.closest('.auth-card').querySelector('form').requestSubmit();
}));

// Kompetisi: pencarian, hitung mundur, dan efek miring kartu.
document.querySelector('[data-comp-search]')?.addEventListener('input', (e) => {
    document.querySelectorAll('[data-comp]').forEach((c) => { c.hidden = !c.dataset.comp.includes(e.target.value.toLowerCase()); });
});
const deadlines = document.querySelectorAll('[data-deadline]');
const tick = () => deadlines.forEach((el) => {
    const s = Math.max(0, Math.floor((new Date(el.dataset.deadline) - Date.now()) / 1000));
    el.textContent = `Ditutup dalam ${Math.floor(s / 86400)} hari ${Math.floor(s / 3600) % 24} jam`;
});
if (deadlines.length) { tick(); setInterval(tick, 1000); }
// Bagan organisasi: cari, perbesar, dan rincian.
const org = document.querySelector('[data-org]');
if (org) {
    let zoom = 1;
    document.querySelectorAll('[data-org-zoom]').forEach((b) => b.addEventListener('click', () => {
        zoom = Math.min(1.4, Math.max(.6, zoom + Number(b.dataset.orgZoom)));
        org.style.zoom = zoom;
    }));
    document.querySelector('[data-org-search]').addEventListener('input', (e) => {
        const q = e.target.value.toLowerCase();
        org.querySelectorAll('.org-node').forEach((n) => n.classList.toggle('is-dim', !n.textContent.toLowerCase().includes(q)));
    });
    const dialog = document.querySelector('[data-org-dialog]');
    org.addEventListener('click', (e) => {
        const node = e.target.closest('.org-node');
        if (!node) return;
        dialog.querySelector('h2').textContent = node.dataset.name;
        dialog.querySelector('p').textContent = node.dataset.info;
        dialog.showModal();
    });
}

// Semua halaman: indikator gulir dan tombol kembali ke atas.
const up = Object.assign(document.createElement('button'), { className: 'btn btn-primary to-top', textContent: '↑', hidden: true, ariaLabel: 'Kembali ke atas' });
up.addEventListener('click', () => scrollTo({ top: 0, behavior: 'smooth' }));
document.body.append(up);
addEventListener('scroll', () => {
    up.hidden = scrollY < 400;
}, { passive: true });

document.querySelector('[data-cmdk-open]')?.addEventListener('click', () => document.dispatchEvent(new KeyboardEvent('keydown', { key: 'k', ctrlKey: true })));

// Landing: saring kalender kompetisi.
document.querySelectorAll('[data-filter]').forEach((b) => b.addEventListener('click', () => {
    document.querySelectorAll('[data-filter]').forEach((x) => x.setAttribute('aria-pressed', String(x === b)));
    document.querySelectorAll('[data-mode]').forEach((c) => { c.hidden = b.dataset.filter !== '' && c.dataset.mode !== b.dataset.filter; });
}));

// Status memuat pada tombol kirim.
document.addEventListener('submit', (e) => {
    const b = e.submitter;
    // Ditunda agar name/value tombol tetap terkirim dan validasi lain sempat membatalkan.
    if (b && e.target.method !== 'dialog') setTimeout(() => { if (!e.defaultPrevented) b.setAttribute('aria-busy', 'true'); });
});
addEventListener('pageshow', () => document.querySelectorAll('[aria-busy]').forEach((b) => b.removeAttribute('aria-busy')));

// Alur kompetisi: tahap muncul berurutan saat digulir. Tanpa JS, semua tahap tetap terlihat.
const flow = document.querySelector('.flow');
if (flow && 'IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    flow.classList.add('is-animated');
    const io = new IntersectionObserver((entries) => entries.filter((e) => e.isIntersecting).forEach((e, i) => {
        io.unobserve(e.target);
        setTimeout(() => e.target.classList.add('is-in'), i * 180);
    }), { threshold: 0.4 });
    flow.querySelectorAll('li').forEach((li) => io.observe(li));
}

// Animasi masuk, hitung angka, dan isi progres. Dilewati bila pengguna mengurangi gerak.
if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches && 'IntersectionObserver' in window) {
    const ease = 'cubic-bezier(.2,.7,.2,1)';
    const countUp = (el) => {
        const text = el.textContent.trim();
        if (!/^\d+$/.test(text) || text === '0') return;
        const start = performance.now();
        const tick = (now) => {
            const p = Math.min(1, (now - start) / 900);
            el.textContent = String(Math.round(Number(text) * (1 - (1 - p) ** 3)));
            if (p < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    };
    const reveal = new IntersectionObserver((entries) => entries.filter((e) => e.isIntersecting).forEach((e, i) => {
        reveal.unobserve(e.target);
        e.target.style.opacity = '';
        e.target.animate([{ opacity: 0, transform: 'translateY(22px)' }, { opacity: 1, transform: 'none' }], { duration: 600, delay: i * 90, easing: ease, fill: 'backwards' });
        e.target.querySelectorAll('.stat-value, .lp-stats strong').forEach(countUp);
        e.target.querySelectorAll('progress').forEach((bar) => bar.animate([{ clipPath: 'inset(0 100% 0 0)' }, { clipPath: 'inset(0)' }], { duration: 900, easing: ease }));
    }), { rootMargin: '0px 0px -40px 0px' });
    document.querySelectorAll('.content > *:not(.section-nav), .lp-stats, .directorate-section, .comp-grid > *').forEach((el) => {
        el.style.opacity = '0';
        reveal.observe(el);
    });
}
// Filter program layanan; tautan ekspor mengikuti filter aktif.
const programs = document.querySelector('[data-programs]');
if (programs) {
    const tabs = [...programs.querySelectorAll('.prog-tabs button')];
    const search = programs.querySelector('[data-prog-search]');
    const items = [...programs.querySelectorAll('.prog-list li')];
    let cat = new URLSearchParams(location.search).get('kategori') || '';
    const apply = () => {
        const q = search.value.trim().toLowerCase();
        let shown = 0;
        items.forEach((li) => {
            li.hidden = !((!cat || li.dataset.cat === cat) && li.textContent.toLowerCase().includes(q));
            if (!li.hidden) shown++;
        });
        tabs.forEach((t) => t.setAttribute('aria-pressed', t.dataset.cat === cat));
        programs.querySelector('[data-prog-count]').textContent = shown ? `${shown} program ditampilkan` : 'Tidak ada program yang cocok. Ubah kata kunci atau pilih Semua.';
        programs.querySelectorAll('[data-prog-export]').forEach((a) => { a.href = `${programs.dataset.export}/${a.dataset.progExport}?${new URLSearchParams({ kategori: cat, q: search.value.trim() })}`; });
    };
    const animate = () => (document.startViewTransition ? document.startViewTransition(apply) : apply());
    tabs.forEach((t) => t.addEventListener('click', () => { cat = t.dataset.cat; animate(); }));
    search.addEventListener('input', apply);
    apply();
}
document.querySelectorAll('[data-hub-tab]').forEach((tab) => tab.addEventListener('click', () => {
    document.querySelectorAll('[data-hub-tab]').forEach((t) => t.setAttribute('aria-pressed', t === tab));
    document.querySelectorAll('[data-hub-panel]').forEach((p) => { p.hidden = p.dataset.hubPanel !== tab.dataset.hubTab; });
}));
