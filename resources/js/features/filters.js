import { $, $$, on, reducedMotion, store, toast } from '../lib';

/* Grafik baru berangkat dari nilai lama sehingga perubahan filter terlihat mengalir. */
function morph(before, after) {
    if (reducedMotion()) return;
    const old = $$('[data-chart]', before);
    $$('[data-chart]', after).forEach((chart, i) => {
        const previous = old[i];
        if (!previous) return;
        const from = new Map($$('.bars li', previous).map((row) => [$('span', row).textContent, $('b', row).style.getPropertyValue('--w')]));
        $$('.bars li', chart).forEach((row) => tween($('b', row), '--w', from.get($('span', row).textContent) ?? '0%'));
        const arcs = $$('.donut circle', previous);
        $$('.donut circle', chart).forEach((arc, j) => arcs[j] && ['stroke-dasharray', 'stroke-dashoffset'].forEach((name) => {
            const next = arc.getAttribute(name);
            arc.setAttribute(name, arcs[j].getAttribute(name));
            requestAnimationFrame(() => requestAnimationFrame(() => arc.setAttribute(name, next)));
        }));
    });
}

function tween(element, property, start) {
    const next = element.style.getPropertyValue(property);
    element.style.setProperty(property, start);
    requestAnimationFrame(() => requestAnimationFrame(() => element.style.setProperty(property, next)));
}

const escapeRegex = (value) => value.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');

/* Menandai kata dengan node teks, tanpa innerHTML, sehingga isi tidak pernah dieksekusi. */
function mark(element, term) {
    element.dataset.original ??= element.textContent;
    const text = element.dataset.original;
    element.textContent = '';
    if (term.length < 2) {
        element.textContent = text;
        return;
    }
    text.split(new RegExp(`(${escapeRegex(term)})`, 'gi')).forEach((part, index) => {
        if (index % 2 === 0) return element.append(part);
        const found = document.createElement('mark');
        found.textContent = part;
        element.append(found);
    });
}

function apply(box) {
    const term = ($('[data-filter-text]', box)?.value ?? '').trim().toLowerCase();
    const category = $('[data-filter][aria-pressed="true"]', box)?.dataset.filter ?? '';
    let visible = 0;
    $$('[data-item]', box).forEach((item) => {
        const show = (!category || item.dataset.category === category) && (!term || (item.dataset.text ?? '').includes(term));
        item.hidden = !show;
        visible += show ? 1 : 0;
    });
    $$('[data-group]', box).forEach((group) => { group.hidden = !$('[data-item]:not([hidden])', group); });
    const empty = $('[data-filter-empty]', box);
    if (empty) empty.hidden = visible > 0 || !$('[data-item]', box);
    if (box.hasAttribute('data-highlight')) $$('[data-mark]', box).forEach((element) => mark(element, term));
}

export default function filters() {
    on('input', '[data-directory] [data-filter-text]', (_, input) => apply(input.closest('[data-directory]')));
    on('click', '[data-directory] [data-filter]', (_, button) => {
        const box = button.closest('[data-directory]');
        $$('[data-filter]', box).forEach((other) => other.setAttribute('aria-pressed', String(other === button)));
        apply(box);
    });
    $$('[data-term]').forEach((list) => $$('[data-mark]', list).forEach((element) => mark(element, list.dataset.term)));

    on('click', '[data-layout-toggle]', (event, button) => {
        const swap = () => {
            const isList = $(button.dataset.layoutToggle).classList.toggle('is-list');
            button.setAttribute('aria-pressed', String(isList));
            button.textContent = isList ? 'Tampilan kisi' : 'Tampilan daftar';
            store.set('prestasi-list', isList);
        };
        /* Ubin meluncur ke susunan barunya bila peramban mendukung View Transitions. */
        if (event.isTrusted && !reducedMotion() && document.startViewTransition) document.startViewTransition(swap);
        else swap();
    });
    if (store.get('prestasi-list', false)) $('[data-layout-toggle]')?.click();

    /* Filter statistik tanpa memuat ulang halaman; tetap berfungsi sebagai form biasa tanpa JavaScript. */
    on('submit', '[data-ajax-filter]', async (event, form) => {
        event.preventDefault();
        const url = `${form.action}?${new URLSearchParams(new FormData(form))}`;
        const target = $(form.dataset.ajaxFilter);
        target.classList.add('is-loading');
        try {
            const response = await fetch(url);
            if (!response.ok) throw new Error();
            const page = new DOMParser().parseFromString(await response.text(), 'text/html');
            const fresh = page.querySelector(form.dataset.ajaxFilter);
            const before = target.cloneNode(true);
            const swap = () => {
                target.replaceChildren(...fresh.childNodes);
                if (store.get('prestasi-list', false)) $('#prestasi-list', target)?.classList.add('is-list');
            };
            /* Susunan baru meluncur dari yang lama bila peramban mendukung. */
            if (document.startViewTransition && !reducedMotion()) await document.startViewTransition(swap).updateCallbackDone;
            else swap();
            morph(before, target);
            history.replaceState(null, '', url);
        } catch {
            toast('Data belum bisa dimuat. Coba lagi.', true);
        } finally {
            target.classList.remove('is-loading');
        }
    });
}
