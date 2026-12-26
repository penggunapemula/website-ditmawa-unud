import { $$, on, postJson, store, toast, dismissLater } from '../lib';

async function copy(text) {
    try {
        await navigator.clipboard.writeText(text);
    } catch {
        const area = document.createElement('textarea');
        area.value = text;
        document.body.append(area);
        area.select();
        document.execCommand('copy');
        area.remove();
    }
}

function countdowns() {
    const nodes = $$('[data-countdown]').map((node) => ({ node, label: node.textContent.trim(), end: Date.parse(node.dataset.countdown) }));
    if (!nodes.length) return;
    const tick = () => nodes.forEach(({ node, label, end }) => {
        const left = end - Date.now();
        if (Number.isNaN(left)) return;
        const days = Math.floor(left / 864e5);
        const hours = Math.floor(left / 36e5) % 24;
        let text = days > 0 ? `${days} hari ${hours} jam lagi` : `${hours} jam ${Math.floor(left / 6e4) % 60} menit lagi`;
        if (node.classList.contains('big')) {
            const pad = (value) => String(value).padStart(2, '0');
            text = `${days} hari ${pad(hours)}:${pad(Math.floor(left / 6e4) % 60)}:${pad(Math.floor(left / 1e3) % 60)} lagi`;
        }
        if (left <= 0) text = 'Sudah ditutup';
        node.textContent = label ? `${label} · ${text}` : text;
    });
    tick();
    setInterval(tick, 1000);
}

function preferences() {
    const classes = { text: 'text-large', motion: 'motion-off' };
    const apply = () => Object.entries(classes).forEach(([key, name]) => {
        const active = store.get(`a11y-${key}`, false);
        document.documentElement.classList.toggle(name, active);
        $$(`[data-a11y="${key}"]`).forEach((button) => button.setAttribute('aria-pressed', String(active)));
    });
    on('click', '[data-a11y]', (_, button) => {
        const key = `a11y-${button.dataset.a11y}`;
        store.set(key, !store.get(key, false));
        apply();
    });
    apply();
}

export default function helpers() {
    preferences();
    countdowns();
    $$('[data-toasts] .toast').forEach(dismissLater);

    on('click', '[data-copy]', async (_, button) => {
        await copy(button.dataset.copy);
        toast('Disalin.');
    });
    on('click', '[data-print]', () => print());
    on('click', '[data-top]', () => scrollTo({ top: 0 }));

    on('click', '[data-helpful]', async (_, button) => {
        const box = button.closest('[data-feedback]');
        $$('button', box).forEach((other) => { other.disabled = true; });
        try {
            const response = await postJson(box.dataset.feedback, { path: box.dataset.path, helpful: button.dataset.helpful === '1' });
            if (!response.ok) throw new Error();
            box.textContent = 'Terima kasih atas masukannya.';
        } catch {
            $$('button', box).forEach((other) => { other.disabled = false; });
            toast('Masukan belum terkirim. Coba lagi.', true);
        }
    });

    if (document.body.hasAttribute('data-pwa') && 'serviceWorker' in navigator) {
        navigator.serviceWorker.register('/sw.js').catch(() => {});
    }
}
