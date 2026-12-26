import { $, $$, postJson } from '../lib';

const paint = (log, messages) => {
    if (!messages.length) return;
    const signature = JSON.stringify(messages);
    if (log.dataset.signature === signature) return;
    log.dataset.signature = signature;
    log.replaceChildren(...messages.map((m) => Object.assign(document.createElement('p'), { className: `bubble from-${m.sender}`, textContent: m.body })));
    log.scrollTop = log.scrollHeight;
};

function visitor() {
    const chat = $('[data-chat]');
    if (!chat) return;
    const log = $('[data-chat-log]', chat);
    const sent = $('[data-chat-sent]', chat);
    const load = async () => {
        try {
            const response = await fetch(chat.dataset.url, { headers: { Accept: 'application/json' } });
            if (response.ok) paint(log, (await response.json()).messages);
        } catch { /* dicoba lagi pada putaran berikutnya */ }
    };
    let timer;
    new MutationObserver(() => {
        clearInterval(timer);
        if (!chat.open) return;
        load();
        timer = setInterval(load, 5000);
    }).observe(chat, { attributes: true, attributeFilter: ['open'] });

    $('[data-chat-form]', chat).addEventListener('submit', async (event) => {
        event.preventDefault();
        const form = event.currentTarget;
        const input = form.elements.body;
        const button = $('button', form);
        button.disabled = true;
        sent.textContent = 'Mengirim';
        try {
            const response = await postJson(chat.dataset.url, { body: input.value, mode: form.elements.mode.value });
            if (!response.ok) throw new Error(response.status);
            paint(log, (await response.json()).messages);
            input.value = '';
            sent.textContent = 'Terkirim';
        } catch {
            sent.textContent = 'Gagal terkirim. Periksa koneksi lalu kirim lagi.';
        }
        button.disabled = false;
        input.focus();
    });
}

function operator() {
    const inbox = $('[data-inbox]');
    if (!inbox?.dataset.messages) return;
    const log = $('[data-inbox-log]', inbox);
    log.scrollTop = log.scrollHeight;
    setInterval(async () => {
        const response = await fetch(inbox.dataset.messages, { headers: { Accept: 'application/json' } }).catch(() => null);
        if (response?.ok) paint(log, (await response.json()).messages);
    }, 5000);
    $$('textarea', inbox)[0]?.focus({ preventScroll: true });
}

export default function chat() {
    visitor();
    operator();
}
