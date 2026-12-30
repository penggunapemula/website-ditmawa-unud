import { on } from '../lib';

export default function charts() {
    let tip;
    const show = (target) => {
        tip ??= Object.assign(document.createElement('div'), { className: 'tooltip', role: 'tooltip' });
        document.body.append(tip);
        const box = target.getBoundingClientRect();
        tip.textContent = target.dataset.tip;
        const half = tip.offsetWidth / 2 + 8;
        tip.style.left = `${Math.max(half, Math.min(innerWidth - half, box.left + box.width / 2))}px`;
        tip.style.top = `${box.top}px`;
    };
    const hide = () => tip?.remove();
    on('pointerover', '[data-tip]', (_, target) => show(target));
    on('focusin', '[data-tip]', (_, target) => show(target));
    /* Pada sentuhan, nilai tetap tampil sampai pengguna menyentuh tempat lain. */
    on('pointerout', '[data-tip]', (event) => event.pointerType === 'mouse' && hide());
    on('click', '[data-tip]', (_, target) => show(target));
    document.addEventListener('pointerdown', (event) => !event.target.closest?.('[data-tip]') && hide());
    on('focusout', '[data-tip]', hide);
    addEventListener('scroll', hide, { passive: true });
}
