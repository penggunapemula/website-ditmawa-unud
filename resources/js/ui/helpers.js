import { $$, on, toast, dismissLater } from '../lib';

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

export default function helpers() {
    countdowns();
    $$('[data-toasts] .toast').forEach(dismissLater);

    on('click', '[data-copy]', async (_, button) => {
        await copy(button.dataset.copy);
        toast('Disalin.');
    });
    on('click', '[data-print]', () => print());

    if (document.body.hasAttribute('data-pwa') && 'serviceWorker' in navigator) {
        navigator.serviceWorker.register('/sw.js').catch(() => {});
    }
}
