import { $, on } from '../lib';

/* <dialog> bawaan sudah menjebak fokus dan menutup dengan Esc. */
export default function dialogs() {
    on('click', '[data-open]', (_, trigger) => {
        const dialog = document.getElementById(trigger.dataset.open);
        if (dialog && !dialog.open) dialog.showModal();
    });
    on('click', '[data-close]', (_, button) => button.closest('dialog')?.close());
    on('click', 'dialog', (event, dialog) => {
        if (event.target !== dialog) return;
        const box = dialog.getBoundingClientRect();
        const inside = event.clientX >= box.left && event.clientX <= box.right && event.clientY >= box.top && event.clientY <= box.bottom;
        if (!inside) dialog.close();
    });

    /* Tautan seperti /layanan#nama-layanan langsung membuka rinciannya. */
    const openFromHash = () => {
        const target = location.hash && document.getElementById(decodeURIComponent(location.hash.slice(1)));
        if (!target) return;
        if (target.tagName === 'DETAILS') target.open = true;
        $('dialog.sheet', target)?.showModal();
    };
    addEventListener('hashchange', openFromHash);
    openFromHash();
}
