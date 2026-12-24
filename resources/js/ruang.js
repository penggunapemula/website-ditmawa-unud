// Ruang Mahasiswa dan lipat bagan organisasi.
const all = (s) => document.querySelectorAll(s);
const one = (s) => document.querySelector(s);

all('[data-org-toggle]').forEach((b) => b.addEventListener('click', () => {
    const team = b.parentElement.querySelector(':scope > ul');
    team.hidden = !team.hidden;
    b.setAttribute('aria-expanded', !team.hidden);
    b.textContent = team.hidden ? 'Tampilkan tim' : 'Sembunyikan tim';
}));
// Pencarian membuka kembali tim yang dilipat.
one('[data-org-search]')?.addEventListener('input', () => all('[data-org-toggle][aria-expanded="false"]').forEach((b) => b.click()));

// Simpan agenda sebagai berkas kalender (.ics).
all('[data-ics]').forEach((b) => b.addEventListener('click', () => {
    const d = b.dataset;
    const esc = (s) => s.replace(/[\\;,]/g, '\\$&').replace(/\n/g, '\\n');
    const ics = ['BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//Ditmawa Unud//ID', 'BEGIN:VEVENT', `UID:${d.start}-${encodeURIComponent(d.title)}`, `DTSTAMP:${d.start}`, `DTSTART:${d.start}`, `DTEND:${d.end}`, `SUMMARY:${esc(d.title)}`, `LOCATION:${esc(d.place)}`, 'END:VEVENT', 'END:VCALENDAR'].join('\r\n');
    const url = URL.createObjectURL(new Blob([ics], { type: 'text/calendar' }));
    Object.assign(document.createElement('a'), { href: url, download: 'agenda.ics' }).click();
    setTimeout(() => URL.revokeObjectURL(url), 1000);
}));

one('[data-faq-search]')?.addEventListener('input', (e) => {
    const q = e.target.value.trim().toLowerCase();
    let shown = 0;
    all('.faq-list details').forEach((d) => { d.hidden = !d.textContent.toLowerCase().includes(q); if (!d.hidden) shown++; });
    one('[data-faq-none]').hidden = shown > 0;
});

all('[data-lightbox] img').forEach((img) => {
    img.tabIndex = 0;
    const open = () => {
        const box = one('[data-lightbox-dialog]');
        box.querySelector('img').src = img.src;
        box.querySelector('img').alt = img.alt;
        box.querySelector('p').textContent = img.alt;
        box.showModal();
    };
    img.addEventListener('click', open);
    img.addEventListener('keydown', (e) => { if (e.key === 'Enter') open(); });
});

one('[data-compose]')?.addEventListener('submit', (e) => {
    e.preventDefault();
    e.stopPropagation();
    const f = new FormData(e.target);
    location.href = `mailto:${e.target.dataset.compose}?subject=${encodeURIComponent(`[${f.get('topik')}] dari ${f.get('nama')}`)}&body=${encodeURIComponent(f.get('pesan'))}`;
});

// Flowchart: pilih langkah untuk membaca rinciannya, atau putar simulasinya.
const nodes = [...all('[data-node]')];
if (nodes.length) {
    let timer;
    const select = (n) => {
        nodes.forEach((x) => x.setAttribute('aria-pressed', x === n));
        one('[data-node-title]').textContent = n.textContent.trim();
        one('[data-node-text]').textContent = n.dataset.node;
    };
    const stop = () => { clearInterval(timer); timer = null; one('[data-flow-play]').textContent = 'Putar simulasi'; };
    nodes.forEach((n) => n.addEventListener('click', () => { stop(); select(n); }));
    one('[data-flow-play]').addEventListener('click', (e) => {
        if (timer) return stop();
        let i = 0;
        e.target.textContent = 'Hentikan';
        select(nodes[0]);
        timer = setInterval(() => { i += 1; if (i < nodes.length) select(nodes[i]); else stop(); }, 1400);
    });
}

// Kilau kaca mengikuti penunjuk.
document.addEventListener('pointermove', (e) => {
    const el = e.target.closest?.('.glass, .home-start nav a, .schedule article, .news-grid article, .stat-grid article, .cms-action');
    if (!el) return;
    const r = el.getBoundingClientRect();
    el.style.setProperty('--mx', `${e.clientX - r.left}px`);
    el.style.setProperty('--my', `${e.clientY - r.top}px`);
}, { passive: true });
