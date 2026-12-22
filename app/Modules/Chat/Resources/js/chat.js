// Chat: kirim via fetch, real-time via Laravel Echo (Reverb) bila tersedia, polling sebagai fallback.
const box = document.getElementById('chat-messages');
const form = document.getElementById('chat-form');

if (box) {
    let lastId = parseInt(box.dataset.lastId || '0', 10);
    const scroll = () => { box.scrollTop = box.scrollHeight; };
    scroll();

    async function poll() {
        try {
            const res = await fetch(`${box.dataset.pollUrl}?after=${lastId}`, { headers: { Accept: 'application/json' } });
            if (!res.ok) return;
            const data = await res.json();
            if (data.count > 0) {
                box.insertAdjacentHTML('beforeend', data.html);
                lastId = data.last_id;
                scroll();
            }
        } catch (e) { /* abaikan, coba lagi pada siklus berikutnya */ }
    }

    form?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const body = new FormData(form);
        if (!body.get('body')?.toString().trim() && !form.querySelector('input[type=file]').files.length) return;
        const res = await fetch(form.action, { method: 'POST', body, headers: { Accept: 'application/json', 'X-CSRF-TOKEN': window.csrfToken } });
        if (res.ok) { form.reset(); await poll(); } else { alert('Pesan gagal dikirim.'); }
    });

    // Real-time (opsional). Aktif bila VITE_REVERB_APP_KEY diisi dan laravel-echo + pusher-js terpasang.
    if (import.meta.env.VITE_REVERB_APP_KEY) {
        import('./echo.js').then(({ default: Echo }) => {
            Echo.private(`conversations.${box.dataset.conversationId}`).listen('.message.sent', poll);
        }).catch(() => {});
    }
    // Polling tetap berjalan (lebih jarang bila WebSocket aktif) sebagai fallback.
    setInterval(poll, import.meta.env.VITE_REVERB_APP_KEY ? 30000 : 5000);
}
