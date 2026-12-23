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

all('[data-tool]').forEach((tab) => tab.addEventListener('click', () => {
    all('[data-tool]').forEach((t) => t.setAttribute('aria-pressed', t === tab));
    all('[data-panel]').forEach((p) => { p.hidden = p.dataset.panel !== tab.dataset.tool; });
}));

all('[data-goal]').forEach((b) => b.addEventListener('click', () => {
    all('[data-goal]').forEach((x) => x.setAttribute('aria-pressed', x === b));
    const box = one('[data-goal-result]');
    box.hidden = false;
    box.querySelector('h3').textContent = `${b.dataset.goal} cocok untuk Anda`;
    box.querySelector('p').textContent = b.dataset.title;
    box.querySelector('a').href = b.dataset.url;
}));

const courses = one('[data-courses]');
if (courses) {
    const grades = { A: 4, 'B+': 3.5, B: 3, 'C+': 2.5, C: 2, 'D+': 1.5, D: 1, E: 0 };
    let rows = store.get('ip-rows', [{ n: '', s: 3, g: 'A' }, { n: '', s: 3, g: 'B+' }, { n: '', s: 2, g: 'B' }]);
    const total = () => {
        const sks = rows.reduce((t, r) => t + r.s, 0);
        one('[data-sks]').textContent = sks;
        one('[data-ip]').textContent = (sks ? rows.reduce((t, r) => t + r.s * grades[r.g], 0) / sks : 0).toFixed(2);
        store.set('ip-rows', rows);
    };
    const draw = () => {
        courses.replaceChildren(...rows.map((r) => {
            const row = document.createElement('div');
            row.className = 'course';
            row.innerHTML = `<input class="input" placeholder="Nama mata kuliah" aria-label="Nama mata kuliah"><input class="input" type="number" min="1" max="8" aria-label="SKS"><select class="input" aria-label="Nilai">${Object.keys(grades).map((g) => `<option>${g}</option>`).join('')}</select><button type="button" class="btn btn-secondary">Hapus</button>`;
            const [name, sks, grade, del] = row.children;
            name.value = r.n; sks.value = r.s; grade.value = r.g;
            name.oninput = () => { r.n = name.value; total(); };
            sks.oninput = () => { r.s = Math.max(0, Math.min(8, Number(sks.value) || 0)); total(); };
            grade.onchange = () => { r.g = grade.value; total(); };
            del.onclick = () => { rows = rows.filter((x) => x !== r); draw(); };
            return row;
        }));
        total();
    };
    one('[data-add-course]').addEventListener('click', () => { rows.push({ n: '', s: 3, g: 'A' }); draw(); });
    draw();
}

const checks = [...all('[data-check]')];
if (checks.length) {
    const done = store.get('checklist', []);
    const update = () => {
        const ids = checks.filter((c) => c.checked).map((c) => c.dataset.check);
        store.set('checklist', ids);
        one('[data-progress]').value = ids.length;
        one('[data-progress-text]').textContent = `${ids.length} dari ${checks.length} selesai`;
    };
    checks.forEach((c) => { c.checked = done.includes(c.dataset.check); c.addEventListener('change', update); });
    update();
}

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
