import { $, $$, postJson } from '../lib';

const bubble = (m) => {
    const node = Object.assign(document.createElement('p'), { className: `bubble from-${m.sender}`, textContent: m.body });
    for (const source of m.sources ?? []) {
        if (!/^https?:\/\//.test(source.url)) continue;
        node.append(Object.assign(document.createElement('a'), { className: 'chat-source', href: source.url, textContent: source.title }));
    }
    return node;
};

const paint = (log, messages) => {
    if (!messages.length) return;
    const signature = JSON.stringify(messages);
    if (log.dataset.signature === signature) return;
    log.dataset.signature = signature;
    $('[data-chat-intro]', log)?.remove();
    log.replaceChildren(...messages.map(bubble));
    log.scrollTop = log.scrollHeight;
};

function visitor() {
    const chat = $('[data-chat]');
    if (!chat) return;
    const log = $('[data-chat-log]', chat);
    const sent = $('[data-chat-sent]', chat);
    const form = $('[data-chat-form]', chat);
    const { body: input, mode } = form.elements;
    const send = $('button:not([type="button"])', form);
    let busy = false;
    const load = async () => {
        if (busy) return;
        try {
            const response = await fetch(chat.dataset.url, { headers: { Accept: 'application/json' } });
            if (response.ok && !busy) paint(log, (await response.json()).messages);
        } catch { /* dicoba lagi pada putaran berikutnya */ }
    };
    let timer;
    new MutationObserver(() => {
        clearInterval(timer);
        if (!chat.open) return;
        load();
        timer = setInterval(load, 5000);
    }).observe(chat, { attributes: true, attributeFilter: ['open'] });

    const handoff = $('[data-chat-operator]', chat);
    const status = $('[data-chat-status]', chat);
    const operatorStatus = status.textContent;
    const sync = () => {
        handoff.hidden = mode.value === 'operator';
        status.textContent = mode.value === 'ai' ? 'Asisten AI, menjawab dari data website.' : operatorStatus;
    };
    sync();
    mode.addEventListener('change', sync);
    handoff.addEventListener('click', () => {
        mode.value = 'operator';
        sync();
        sent.textContent = 'Tulis pesan untuk operator, lalu kirim.';
        input.focus();
    });
    chat.addEventListener('click', (event) => {
        const chip = event.target.closest('[data-chat-ask]');
        if (!chip || busy) return;
        mode.value = 'ai';
        sync();
        input.value = chip.dataset.chatAsk;
        form.requestSubmit();
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const text = input.value.trim();
        if (!text || busy) return;
        busy = true;
        send.disabled = true;
        sent.textContent = '';
        // Pesan langsung tampil, diikuti tanda sedang mengetik saat menunggu AI.
        $('[data-chat-intro]', log)?.remove();
        const pending = [bubble({ sender: 'user', body: text })];
        if (mode.value === 'ai') {
            const typing = Object.assign(document.createElement('p'), { className: 'bubble from-ai chat-typing', innerHTML: '<i></i><i></i><i></i><span class="sr-only">Asisten sedang mengetik</span>' });
            pending.push(typing);
        }
        log.append(...pending);
        log.scrollTop = log.scrollHeight;
        input.value = '';
        try {
            const response = await postJson(chat.dataset.url, { body: text, mode: mode.value });
            if (!response.ok) throw response;
            const { messages } = await response.json();
            log.dataset.signature = '';
            paint(log, messages);
            sent.textContent = mode.value === 'operator' ? 'Terkirim' : '';
        } catch (error) {
            pending.forEach((node) => node.remove());
            input.value = text;
            sent.textContent = error.status === 429 ? 'Terlalu banyak pesan. Tunggu sebentar.'
                : error.status === 419 ? 'Sesi berakhir. Muat ulang halaman.' : 'Gagal terkirim. Periksa koneksi lalu kirim lagi.';
        }
        busy = false;
        send.disabled = false;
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
