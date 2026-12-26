import { $, $$, on, reducedMotion } from '../lib';

const icon = (path) => `<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="${path}"/></svg>`;

function lightbox() {
    let dialog;
    let items = [];
    let index = 0;

    const show = (next) => {
        index = (next + items.length) % items.length;
        const item = items[index];
        const image = $('img', dialog);
        image.src = item.href;
        image.alt = item.dataset.caption || 'Foto';
        $('p', dialog).textContent = `${item.dataset.caption ?? ''} (${index + 1} dari ${items.length})`;
    };

    const build = () => {
        dialog = document.createElement('dialog');
        dialog.className = 'lightbox';
        dialog.setAttribute('aria-label', 'Penampil foto');
        dialog.innerHTML = `<div class="bar">
            <button type="button" class="icon-btn" data-step="-1" aria-label="Foto sebelumnya">${icon('m15 6-6 6 6 6')}</button>
            <button type="button" class="icon-btn" data-step="1" aria-label="Foto berikutnya">${icon('m9 6 6 6-6 6')}</button>
            <button type="button" class="icon-btn" data-close aria-label="Tutup">${icon('M6 6l12 12M18 6 6 18')}</button></div><img alt=""><p></p>`;
        document.body.append(dialog);
        $$('[data-step]', dialog).forEach((button) => button.addEventListener('click', () => show(index + Number(button.dataset.step))));
        dialog.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowLeft') show(index - 1);
            if (event.key === 'ArrowRight') show(index + 1);
        });
        let start = null;
        dialog.addEventListener('pointerdown', (event) => { start = event.clientX; });
        dialog.addEventListener('pointerup', (event) => {
            if (start !== null && Math.abs(event.clientX - start) > 50) show(index + (event.clientX < start ? 1 : -1));
            start = null;
        });
    };

    on('click', 'a[data-lightbox]', (event, link) => {
        event.preventDefault();
        if (!dialog) build();
        items = $$(`a[data-lightbox="${link.dataset.lightbox}"]`);
        show(items.indexOf(link));
        dialog.showModal();
        const from = link.getBoundingClientRect();
        if (!reducedMotion()) {
            $('img', dialog).animate([
                { transform: `translate(${from.left + from.width / 2 - innerWidth / 2}px, ${from.top + from.height / 2 - innerHeight / 2}px) scale(.3)`, opacity: 0.4 },
                { transform: 'none', opacity: 1 },
            ], { duration: 320, easing: 'cubic-bezier(.2,.7,.2,1)' });
        }
    });
}

function dragScroll() {
    $$('[data-drag-scroll]').forEach((box) => {
        let start = null;
        let moved = false;
        box.addEventListener('pointerdown', (event) => {
            if (event.pointerType !== 'mouse') return;
            start = { x: event.clientX, left: box.scrollLeft };
            moved = false;
        });
        addEventListener('pointermove', (event) => {
            if (!start) return;
            moved ||= Math.abs(event.clientX - start.x) > 6;
            if (moved) box.classList.add('is-dragging');
            box.scrollLeft = start.left - (event.clientX - start.x);
        });
        addEventListener('pointerup', () => {
            start = null;
            box.classList.remove('is-dragging');
        });
        box.addEventListener('dragstart', (event) => event.preventDefault());
        box.addEventListener('click', (event) => {
            if (!moved) return;
            event.preventDefault();
            event.stopPropagation();
        }, true);
    });
}

export default function gallery() {
    dragScroll();
    lightbox();
}
