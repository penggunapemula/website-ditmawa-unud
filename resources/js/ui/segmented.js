import { $, $$, on } from '../lib';

function place(list) {
    const active = $('[aria-selected="true"]', list);
    const slider = $('.slider', list);
    if (!active || !slider || !active.offsetWidth) return;
    slider.style.width = `${active.offsetWidth}px`;
    slider.style.transform = `translateX(${active.offsetLeft}px)`;
}

function select(tab) {
    const list = tab.closest('[data-segmented]');
    $$('[role="tab"]', list).forEach((other) => {
        const chosen = other === tab;
        other.setAttribute('aria-selected', String(chosen));
        other.tabIndex = chosen ? 0 : -1;
        const panel = other.getAttribute('aria-controls') && document.getElementById(other.getAttribute('aria-controls'));
        if (panel) panel.hidden = !chosen;
    });
    place(list);
    if (tab.dataset.view) tab.closest('[data-agenda]')?.setAttribute('data-view', tab.dataset.view);
    list.dispatchEvent(new CustomEvent('tabchange', { bubbles: true }));
}

export default function segmented() {
    $$('[data-segmented]').forEach((list) => {
        const slider = document.createElement('span');
        slider.className = 'slider';
        slider.setAttribute('aria-hidden', 'true');
        list.prepend(slider);
        list.classList.add('has-slider');
        $$('[role="tab"]', list).forEach((tab) => { tab.tabIndex = tab.getAttribute('aria-selected') === 'true' ? 0 : -1; });
        new ResizeObserver(() => place(list)).observe(list);
    });
    on('click', '[data-segmented] [role="tab"]', (_, tab) => select(tab));
    on('keydown', '[data-segmented] [role="tab"]', (event, tab) => {
        const step = { ArrowRight: 1, ArrowLeft: -1 }[event.key];
        if (!step) return;
        const tabs = $$('[role="tab"]', tab.parentElement);
        const next = tabs[(tabs.indexOf(tab) + step + tabs.length) % tabs.length];
        select(next);
        next.focus();
    });
    /* Isian wajib pada tab tersembunyi: pindah ke tab itu agar pesan galat terlihat. */
    document.addEventListener('invalid', (event) => {
        const panel = event.target.closest('[role="tabpanel"][hidden]');
        if (panel) select($(`[aria-controls="${panel.id}"]`));
    }, true);
}
