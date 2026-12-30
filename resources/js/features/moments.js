/* Momen interaktif tambahan. Semuanya peningkatan: tanpa berkas ini halaman tetap berfungsi penuh. */
import { $, $$, on, reducedMotion, store } from '../lib';

/* Agenda: memilih tanggal menyaring daftar; tombol "Hari ini" melompat ke tanggal sekarang. */
function agenda() {
    const box = $('[data-agenda]');
    const list = box && $('.agenda-list', box);
    if (!list) return;
    const bar = document.createElement('div');
    bar.className = 'filter-note';
    bar.hidden = true;
    bar.setAttribute('role', 'status');
    const text = document.createElement('span');
    const clear = Object.assign(document.createElement('button'), { type: 'button', className: 'btn btn-ghost', textContent: 'Tampilkan semua' });
    bar.append(text, clear);
    list.prepend(bar);

    const filter = (ids, label) => {
        const items = $$('.timeline > li', list);
        let shown = 0;
        items.forEach((item) => {
            item.hidden = ids !== null && !ids.includes(item.id);
            shown += item.hidden ? 0 : 1;
        });
        bar.hidden = ids === null;
        text.textContent = ids === null ? '' : `${label}: ${shown ? `${shown} kegiatan` : 'tidak ada di daftar ini'}`;
    };
    box.addEventListener('datepick', (event) => filter(event.detail.ids.map((id) => `agenda-${id}`), event.detail.label));
    box.addEventListener('dateclear', () => filter(null));
    clear.addEventListener('click', () => {
        $$('[data-cal-grid] [aria-pressed]', box).forEach((day) => day.removeAttribute('aria-pressed'));
        filter(null);
    });
}

/* Alur: geser kiri atau kanan untuk berpindah langkah, dan posisi terakhir diingat di perangkat. */
function flowMemory() {
    $$('[data-flow]').forEach((flow) => {
        const key = `langkah-${flow.id}`;
        const nodes = $$('[data-node]', flow);
        const current = () => nodes.findIndex((node) => node.hasAttribute('aria-current'));
        const saved = Number(store.get(key, 0));
        if (saved > 0 && nodes[saved]) nodes[saved].click();
        new MutationObserver(() => store.set(key, current())).observe(flow, { subtree: true, attributes: true, attributeFilter: ['aria-current'] });

        let start = null;
        const map = $('.flow-stage', flow);
        map.addEventListener('touchstart', (event) => {
            const touch = event.changedTouches[0];
            start = { x: touch.clientX, y: touch.clientY };
        }, { passive: true });
        map.addEventListener('touchend', (event) => {
            if (!start) return;
            const touch = event.changedTouches[0];
            const dx = touch.clientX - start.x;
            if (Math.abs(dx) > 56 && Math.abs(dx) > Math.abs(touch.clientY - start.y) * 1.5) {
                $(dx < 0 ? '[data-flow-next]' : '[data-flow-prev]', flow).click();
            }
            start = null;
        }, { passive: true });
    });
}

/* Ponsel: pilihan filter pindah ke lembar bawah, kotak cari tetap terlihat. */
function filterSheets() {
    $$('body.public form.toolbar').forEach((form, index) => {
        const selects = $$('select', form);
        if (!selects.length) return;
        form.classList.add('has-sheet');
        form.id ||= `filter-${index}`;
        const open = document.createElement('button');
        open.type = 'button';
        open.className = 'btn btn-ghost filter-open';
        open.setAttribute('aria-controls', form.id);
        open.setAttribute('aria-expanded', 'false');
        const active = selects.filter((select) => select.value !== '').length;
        open.textContent = active ? `Filter (${active})` : 'Filter';
        const close = Object.assign(document.createElement('button'), { type: 'button', className: 'btn btn-ghost filter-close', textContent: 'Tutup' });
        const submit = $('button:not([type="button"])', form);
        submit ? submit.after(open) : form.append(open);
        form.prepend(close);

        const toggle = (state) => {
            form.classList.toggle('is-sheet-open', state);
            open.setAttribute('aria-expanded', String(state));
            document.body.classList.toggle('has-filter-sheet', state);
            (state ? selects[0] : open).focus();
        };
        open.addEventListener('click', () => toggle(true));
        close.addEventListener('click', () => toggle(false));
        form.addEventListener('keydown', (event) => event.key === 'Escape' && form.classList.contains('is-sheet-open') && toggle(false));
        form.addEventListener('submit', () => form.classList.contains('is-sheet-open') && toggle(false));
    });
}

/* Garis emas di puncak layar begitu tautan atau formulir dipakai, supaya terasa langsung ditanggapi. */
function navigationFeedback() {
    const bar = Object.assign(document.createElement('div'), { className: 'nav-progress', hidden: true });
    bar.setAttribute('aria-hidden', 'true');
    document.body.append(bar);
    document.addEventListener('click', (event) => {
        const link = event.target.closest?.('a[href]');
        if (!link || event.defaultPrevented || event.button || event.metaKey || event.ctrlKey || event.shiftKey || link.target === '_blank' || link.hasAttribute('download')) return;
        const url = new URL(link.href, location.href);
        if (url.origin !== location.origin || /\.(ics|pdf|csv)$|\/unduh|\/ekspor\/|\/(pdf|csv)$/.test(url.pathname)) return;
        if (url.pathname === location.pathname && url.search === location.search) return;
        bar.hidden = false;
    });
    addEventListener('pageshow', () => { bar.hidden = true; });
}

/* Dokumen PDF dibaca di atas halaman pada layar lebar; di ponsel tetap membuka tab baru. */
function documentPreview() {
    let dialog;
    on('click', 'a[data-doc-preview]', (event, link) => {
        if (innerWidth < 900 || event.metaKey || event.ctrlKey) return;
        event.preventDefault();
        if (!dialog) {
            dialog = document.createElement('dialog');
            dialog.className = 'modal doc-modal';
            dialog.innerHTML = '<div class="doc-bar"><h2></h2><button type="button" class="btn btn-ghost" data-close>Tutup</button></div><iframe class="doc-preview"></iframe>';
            dialog.addEventListener('close', () => $('iframe', dialog).removeAttribute('src'));
            document.body.append(dialog);
        }
        $('h2', dialog).textContent = link.dataset.docPreview;
        Object.assign($('iframe', dialog), { src: link.href, title: link.dataset.docPreview });
        dialog.showModal();
    });
}

/* Rincian layanan mengembang dari kartu yang ditekan. */
function expandFromCard() {
    on('click', '.dir-list [data-open]', (_, card) => {
        const dialog = document.getElementById(card.dataset.open);
        if (!dialog?.open || reducedMotion()) return;
        const from = card.getBoundingClientRect();
        const to = dialog.getBoundingClientRect();
        dialog.style.animation = 'none';
        dialog.animate([
            { transformOrigin: '0 0', transform: `translate(${from.left - to.left}px, ${from.top - to.top}px) scale(${from.width / to.width}, ${from.height / to.height})`, opacity: 0.3 },
            { transformOrigin: '0 0', transform: 'none', opacity: 1 },
        ], { duration: 300, easing: 'cubic-bezier(.2,.7,.2,1)' });
    });
}

function nativeShare() {
    if (!navigator.share) return;
    $$('[data-share]').forEach((button) => {
        button.hidden = false;
        button.addEventListener('click', () => navigator.share({ url: button.dataset.share, title: button.dataset.shareTitle }).catch(() => {}));
    });
}

export default function moments() {
    [agenda, flowMemory, filterSheets, navigationFeedback, documentPreview, expandFromCard, nativeShare].forEach((start) => start());
}
