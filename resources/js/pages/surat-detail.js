// Pemantauan status mendekati real-time: polling ringan, panel diperbarui hanya bila versi berubah.
const panel = document.getElementById('status-panel');
if (panel) {
    let version = panel.dataset.version;
    const url = panel.dataset.statusUrl;
    const FINAL = ['completed', 'rejected', 'cancelled'];
    let timer;

    const tick = async () => {
        if (document.hidden) return;
        try {
            const res = await fetch(url, { headers: { Accept: 'application/json' }, credentials: 'same-origin' });
            if (!res.ok) return;
            const data = await res.json();
            if (data.version !== version) {
                version = data.version;
                panel.innerHTML = data.html;
                panel.dispatchEvent(new CustomEvent('status:updated', { detail: data }));
                const toast = document.createElement('div');
                toast.className = 'toast-stack';
                toast.innerHTML = '<div class="toast toast-success" role="status"><span>Status pengajuan diperbarui.</span></div>';
                document.body.appendChild(toast);
                setTimeout(() => toast.remove(), 4000);
            }
            if (FINAL.includes(data.status)) clearInterval(timer);
        } catch { /* jaringan sementara terputus: coba lagi pada siklus berikut */ }
    };
    timer = setInterval(tick, 15000);
    document.addEventListener('visibilitychange', () => { if (!document.hidden) tick(); });
}
