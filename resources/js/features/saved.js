import { $, $$, on, store, toast } from '../lib';

const read = () => store.get('saved', []);

function refresh() {
    const items = read();
    const ids = new Set(items.map((item) => item.id));
    $$('[data-save]').forEach((button) => {
        const saved = ids.has(JSON.parse(button.dataset.save).id);
        button.setAttribute('aria-pressed', String(saved));
        $('[data-save-label]', button).textContent = saved ? 'Tersimpan' : 'Simpan';
    });
    $$('[data-saved-count]').forEach((badge) => {
        badge.textContent = items.length;
        badge.hidden = !items.length;
    });
    renderPage(items);
}

function renderPage(items) {
    const page = $('[data-saved-page]');
    if (!page) return;
    const sorted = [...items].sort((a, b) => (a.date ?? '9999').localeCompare(b.date ?? '9999'));
    $('[data-saved-list]', page).replaceChildren(...sorted.map((item) => {
        const row = document.createElement('li');
        row.className = 'row';
        const link = Object.assign(document.createElement('a'), { textContent: item.title });
        if (/^(https?:\/\/|\/)/.test(item.url)) link.href = item.url;
        const date = item.date ? new Date(`${item.date}T00:00`).toLocaleDateString('id-ID', { dateStyle: 'long' }) : 'Tanpa tenggat';
        const info = Object.assign(document.createElement('small'), { textContent: `${item.type} · ${date}` });
        const remove = Object.assign(document.createElement('button'), { type: 'button', className: 'btn btn-danger-ghost', textContent: 'Hapus' });
        remove.addEventListener('click', () => {
            store.set('saved', read().filter((other) => other.id !== item.id));
            refresh();
        });
        row.append(link, info, remove);
        return row;
    }));
    $('[data-saved-empty]', page).hidden = items.length > 0;
    const dated = items.filter((item) => /^(beasiswa|agenda|jadwal|pkm)-\d+$/.test(item.id));
    const exportLink = $('[data-saved-ics]', page);
    exportLink.hidden = !dated.length;
    exportLink.href = `${page.dataset.ics}?uid=${dated.map((item) => item.id).join(',')}`;
}

export default function saved() {
    on('click', '[data-save]', (_, button) => {
        const item = JSON.parse(button.dataset.save);
        const items = read();
        const exists = items.some((other) => other.id === item.id);
        store.set('saved', exists ? items.filter((other) => other.id !== item.id) : [...items, item]);
        toast(exists ? 'Dihapus dari pengingat.' : 'Disimpan di perangkat ini.');
        refresh();
    });
    refresh();
}
