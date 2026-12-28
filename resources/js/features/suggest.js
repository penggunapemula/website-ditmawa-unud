import { $, $$, reducedMotion } from '../lib';

/* Kotak pencarian dengan saran langsung (pola combobox). Tanpa JavaScript, formulir tetap bekerja. */
function attach(form, index) {
    const input = $('input[name="q"]', form);
    const list = document.createElement('div');
    list.className = 'suggest-list';
    list.id = `saran-${index}`;
    list.setAttribute('role', 'listbox');
    list.setAttribute('aria-label', 'Saran pencarian');
    list.hidden = true;
    const status = document.createElement('p');
    status.className = 'sr-only';
    status.setAttribute('role', 'status');
    form.append(list, status);
    input.setAttribute('role', 'combobox');
    input.setAttribute('aria-controls', list.id);
    input.setAttribute('aria-autocomplete', 'list');
    input.setAttribute('aria-expanded', 'false');

    let timer;
    let request;
    let active = -1;

    const show = (open) => {
        list.hidden = !open;
        input.setAttribute('aria-expanded', String(open));
        if (!open) {
            active = -1;
            input.removeAttribute('aria-activedescendant');
        }
    };
    const stop = () => {
        clearTimeout(timer);
        request?.abort();
        show(false);
    };
    const line = (className, text) => {
        const node = document.createElement('span');
        node.className = className;
        node.textContent = text;
        return node;
    };

    const render = (items) => {
        list.replaceChildren(...items.map((item, position) => {
            const link = document.createElement('a');
            link.id = `${list.id}-${position}`;
            link.href = item.url;
            link.tabIndex = -1;
            link.setAttribute('role', 'option');
            link.setAttribute('aria-selected', 'false');
            link.append(line('suggest-title', item.title), line('suggest-group', item.group));
            return link;
        }));
        if (!items.length) list.append(line('suggest-empty', 'Belum ada yang cocok. Coba kata lain.'));
        active = -1;
        input.removeAttribute('aria-activedescendant');
        show(true);
        /* Di ponsel, naikkan kotak cari supaya saran tidak tertutup dock atau papan ketik. */
        if (innerWidth < 768 && form.getBoundingClientRect().top > 130) {
            scrollBy({ top: form.getBoundingClientRect().top - 96, behavior: reducedMotion() ? 'auto' : 'smooth' });
        }
        status.textContent = items.length ? `${items.length} saran tersedia` : 'Tidak ada saran';
    };

    input.addEventListener('input', () => {
        stop();
        const term = input.value.trim();
        if (term.length < 2) return;
        timer = setTimeout(async () => {
            request = new AbortController();
            try {
                const response = await fetch(`${form.dataset.suggest}?${new URLSearchParams({ q: term })}`, { headers: { Accept: 'application/json' }, signal: request.signal });
                if (response.ok) render((await response.json()).items);
            } catch { /* saran hanya bantuan; tombol Cari tetap bisa dipakai */ }
        }, 220);
    });

    input.addEventListener('keydown', (event) => {
        if (list.hidden) return;
        const options = $$('[role="option"]', list);
        if (event.key === 'Escape') {
            event.preventDefault();
            stop();
        } else if ((event.key === 'ArrowDown' || event.key === 'ArrowUp') && options.length) {
            event.preventDefault();
            const step = event.key === 'ArrowDown' ? 1 : -1;
            active = active < 0 && step < 0 ? options.length - 1 : (active + step + options.length) % options.length;
            options.forEach((option, position) => option.setAttribute('aria-selected', String(position === active)));
            input.setAttribute('aria-activedescendant', options[active].id);
            options[active].scrollIntoView({ block: 'nearest' });
        } else if (event.key === 'Enter' && active >= 0) {
            event.preventDefault();
            options[active].click();
        }
    });

    form.addEventListener('focusout', (event) => {
        if (!form.contains(event.relatedTarget)) stop();
    });
    /* Safari tidak memberi fokus pada tautan saat diklik, jadi daftar tidak boleh tertutup lebih dulu. */
    list.addEventListener('mousedown', (event) => event.preventDefault());
}

export default function suggest() {
    $$('[data-suggest]').forEach(attach);
}
