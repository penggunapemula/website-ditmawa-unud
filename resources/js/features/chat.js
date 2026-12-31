/* Live chat pengunjung. Semua isi pesan dipasang sebagai teks, tidak pernah sebagai HTML. */
import { $, $$, on, postJson } from '../lib';

const ZONE = 'Asia/Makassar';
const time = new Intl.DateTimeFormat('id-ID', { timeZone: ZONE, hour: '2-digit', minute: '2-digit' });
const day = new Intl.DateTimeFormat('id-ID', { timeZone: ZONE, day: 'numeric', month: 'long', year: 'numeric' });
const make = (tag, className, text) => {
    const node = document.createElement(tag);
    if (className) node.className = className;
    if (text !== undefined) node.textContent = text;
    return node;
};
const button = (text, data = {}) => {
    const node = make('button', '', text);
    node.type = 'button';
    Object.assign(node.dataset, data);
    return node;
};
const session = {
    get: (key) => { try { return sessionStorage.getItem(`ditmawa:${key}`); } catch { return null; } },
    set: (key, value) => { try { sessionStorage.setItem(`ditmawa:${key}`, value); } catch { /* tidak wajib */ } },
};
const newId = () => crypto.randomUUID?.() ?? `${Date.now()}-${Math.random().toString(36).slice(2, 12)}`;

const FOLLOW_UPS = [
    [/beasiswa/i, ['Apa syarat beasiswa?', 'Kapan tenggat beasiswa?']],
    [/pkm|proposal/i, ['Apa saja skema PKM?', 'Kapan pendaftaran PKM ditutup?']],
    [/ukm|ormawa/i, ['Ormawa mana yang sedang merekrut?', 'Bagaimana cara bergabung?']],
    [/./, ['Kontak dan jam layanan', 'Bagaimana cara mengirim aspirasi?']],
];

export default function chat() {
    const root = $('[data-chat]');
    if (!root) return;
    const launcher = $('[data-lc-launcher]');
    const badge = $('[data-lc-badge]');
    const log = $('[data-lc-log]', root);
    const list = $('[data-lc-messages]', root);
    const intro = $('[data-lc-intro]', root);
    const latest = $('[data-lc-latest]', root);
    const form = $('[data-lc-form]', root);
    const input = form.elements.body;
    const announce = $('[data-lc-announce]', root);
    const loading = $('[data-lc-loading]', root);
    const failed = $('[data-lc-error]', root);

    const messages = new Map(); // id -> pesan dari server
    const pending = new Map(); // client_id -> pesan yang belum terkonfirmasi
    let lastId = 0;
    let mode = 'ai';
    let active = root.dataset.active === '1';
    let loaded = !active;
    let timer;
    let polling = false;
    let sending = 0;

    const atBottom = () => log.scrollHeight - log.scrollTop - log.clientHeight < 80;
    const toBottom = () => { log.scrollTop = log.scrollHeight; latest.hidden = true; };

    /* ---------- Tampilan ---------- */

    function bubble(message, state) {
        const item = make('li', `lc-msg from-${message.sender}`);
        if (message.sender !== 'user') {
            const avatar = make('span', 'lc-avatar', message.sender === 'ai' ? 'AI' : 'OP');
            avatar.setAttribute('aria-hidden', 'true');
            item.append(avatar);
        }
        const column = make('div', 'lc-column');
        const text = make('p', 'bubble');
        text.append(make('span', 'sr-only', { user: 'Anda: ', ai: 'Asisten AI: ', operator: 'Operator: ' }[message.sender]), document.createTextNode(message.body));
        column.append(text);
        const sources = (message.sources ?? []).filter((source) => /^https?:\/\//.test(source.url));
        if (sources.length) {
            const cards = make('div', 'lc-sources');
            for (const source of sources) {
                const card = make('a', 'chat-source');
                card.href = source.url;
                card.append(make('small', '', 'Sumber'), make('strong', '', source.title));
                cards.append(card);
            }
            column.append(cards);
        }
        const meta = make('p', 'lc-time', time.format(message.at ? new Date(message.at) : new Date()));
        if (state === 'sending') meta.append(' · Mengirim…');
        if (state === 'failed') {
            item.classList.add('is-failed');
            meta.append(` · ${message.error}`, button('Kirim ulang', { lcRetry: message.client_id }));
        }
        column.append(meta);
        if (message.sender === 'ai') {
            const tools = make('div', 'lc-tools');
            const yes = button('Membantu', { lcRate: message.id, helpful: '1' });
            const no = button('Tidak', { lcRate: message.id, helpful: '0' });
            yes.setAttribute('aria-pressed', String(message.helpful === true));
            no.setAttribute('aria-pressed', String(message.helpful === false));
            tools.append(button('Salin', { lcCopy: message.body }), yes, no);
            column.append(tools);
        }
        item.append(column);
        return item;
    }

    function render() {
        const stick = atBottom();
        const all = [...[...messages.values()].sort((a, b) => a.id - b.id), ...pending.values()];
        intro.hidden = all.length > 0;
        const old = new Map([...list.children].filter((node) => node.dataset.key).map((node) => [node.dataset.key, node]));
        let lastDay = '';
        let previous = '';
        const lastUser = [...all].reverse().find((m) => m.sender === 'user');
        const nodes = [];
        for (const message of all) {
            const at = message.at ? new Date(message.at) : new Date();
            const label = day.format(at);
            if (label !== lastDay) {
                const key = `day-${label}`;
                const separator = old.get(key) ?? make('li', 'lc-day', label === day.format(new Date()) ? 'Hari ini' : label);
                separator.dataset.key = key;
                nodes.push(separator);
                lastDay = label;
                previous = '';
            }
            const key = String(message.id ?? message.client_id);
            const state = message.id ? '' : message.error ? 'failed' : 'sending';
            const version = `${state}|${message.helpful}`;
            let node = old.get(key);
            if (!node || node.dataset.version !== version) node = bubble(message, state);
            node.dataset.key = key;
            node.dataset.version = version;
            node.classList.toggle('is-grouped', previous === message.sender);
            previous = message.sender;
            $('.lc-sent', node)?.remove();
            if (message === lastUser && message.id) $('.lc-time', node).append(make('span', 'lc-sent', ' · Terkirim'));
            nodes.push(node);
        }
        // Indikator mengetik selama menunggu jawaban AI.
        if (sending && mode === 'ai') {
            const typing = make('li', 'lc-msg from-ai lc-typing');
            const dots = make('p', 'bubble');
            dots.append(make('i'), make('i'), make('i'), make('span', 'sr-only', 'Asisten sedang mengetik'));
            typing.append(make('span', 'lc-avatar', 'AI'), dots);
            nodes.push(typing);
        }
        const last = all.at(-1);
        if (last?.sender === 'ai' && !sending) {
            const chips = make('li', 'lc-chips');
            const question = [...all].reverse().find((m) => m.sender === 'user')?.body ?? '';
            if (!last.sources?.length || last.helpful === false) chips.append(button('Hubungi operator', { lcHandoff: '1' }));
            FOLLOW_UPS.find(([pattern]) => pattern.test(question))[1].forEach((q) => chips.append(button(q, { lcAsk: q })));
            nodes.push(chips);
        }
        // Hanya simpul yang berubah yang disentuh agar pembaca layar tidak membaca ulang semuanya.
        nodes.forEach((node, i) => { if (list.children[i] !== node) list.insertBefore(node, list.children[i] ?? null); });
        while (list.children.length > nodes.length) list.lastElementChild.remove();
        if (stick) toBottom();
        else latest.hidden = false;
    }

    function merge(incoming) {
        let added = [];
        for (const message of incoming) {
            if (!messages.has(message.id) && message.sender !== 'user') added.push(message);
            messages.set(message.id, message);
            lastId = Math.max(lastId, message.id);
            if (message.client_id) pending.delete(message.client_id);
        }
        render();
        return added;
    }

    function setBadge(count) {
        badge.hidden = !count;
        badge.textContent = count > 9 ? '9+' : count;
        launcher.setAttribute('aria-label', count ? `Buka live chat, ${count} pesan belum dibaca` : 'Buka live chat');
    }

    function setMode(next, focus = false) {
        mode = next;
        root.dataset.mode = next;
        $$('[data-lc-mode]', root).forEach((tab) => {
            const chosen = tab.dataset.lcMode === next;
            tab.setAttribute('aria-checked', String(chosen));
            tab.tabIndex = chosen ? 0 : -1;
            if (chosen && focus) tab.focus();
        });
        const open = root.dataset.openNow === '1';
        $('[data-lc-name]', root).textContent = next === 'ai' ? 'Asisten Ditmawa' : 'Operator Ditmawa';
        $('[data-lc-status]', root).textContent = next === 'ai' ? 'Asisten AI siap menjawab' : open ? 'Operator aktif' : 'Di luar jam layanan';
        $('[data-lc-dot]', root).className = next === 'ai' || open ? 'is-on' : '';
        input.placeholder = next === 'ai' ? 'Tanyakan sesuatu' : 'Tulis pesan untuk operator';
        session.set('chat-mode', next);
    }

    /* ---------- Jaringan ---------- */

    async function poll() {
        if (polling || sending || document.hidden || !active) return;
        polling = true;
        try {
            const query = new URLSearchParams({ after: loaded ? lastId : 0, read: root.open ? 1 : 0 });
            const response = await fetch(`${root.dataset.url}?${query}`, { headers: { Accept: 'application/json' }, signal: AbortSignal.timeout(15000) });
            if (!response.ok) throw response;
            const data = await response.json();
            root.dataset.openNow = data.open ? '1' : '0';
            const first = !loaded;
            loaded = true;
            failed.hidden = true;
            if (data.messages.length) {
                const added = merge(data.messages);
                if (!first && added.length) announce.textContent = `Pesan baru: ${added.at(-1).body}`;
            }
            setBadge(data.unread);
        } catch {
            if (!loaded && root.open) failed.hidden = false;
        } finally {
            loading.hidden = true;
            polling = false;
        }
    }

    function schedule() {
        clearInterval(timer);
        if (!document.hidden && active) timer = setInterval(poll, root.open ? 4000 : 20000);
    }

    async function deliver(entry) {
        delete entry.error;
        pending.set(entry.client_id, entry);
        sending++;
        render();
        toBottom();
        try {
            const response = await postJson(root.dataset.url, { body: entry.body, mode: entry.mode, client_id: entry.client_id });
            if (!response.ok) throw response;
            const data = await response.json();
            sending--;
            active = loaded = true;
            const added = merge(data.messages);
            announce.textContent = added.length ? `Pesan baru: ${added.at(-1).body}` : 'Pesan terkirim';
            if (!root.open) setBadge(added.length);
            schedule();
        } catch (error) {
            sending--;
            entry.error = error.status === 429 ? 'Terlalu banyak pesan, tunggu sebentar'
                : error.status === 419 ? 'Sesi berakhir, muat ulang halaman' : 'Gagal terkirim';
            announce.textContent = entry.error;
            render();
            toBottom();
        }
    }

    function send(text, to = mode) {
        const body = text.trim();
        if (!body || sending) return false;
        deliver({ sender: 'user', body: body.slice(0, 1000), mode: to, client_id: newId(), at: new Date().toISOString() });
        return true;
    }

    /* ---------- Kotak tulis ---------- */

    function resize() {
        input.style.height = 'auto';
        input.style.height = `${input.scrollHeight}px`;
        $('[data-lc-count]', root).textContent = `${input.value.length}/1000`;
        session.set('chat-draft', input.value);
    }
    input.value = session.get('chat-draft') ?? '';
    input.addEventListener('input', resize);
    input.addEventListener('keydown', (event) => {
        if (event.key !== 'Enter' || event.shiftKey || event.isComposing) return;
        event.preventDefault();
        form.requestSubmit();
    });
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        if (send(input.value)) {
            input.value = '';
            resize();
        }
        input.focus();
    });

    /* ---------- Aksi ---------- */

    root.addEventListener('click', async (event) => {
        const target = event.target.closest('button');
        if (!target) return;
        const data = target.dataset;
        if (data.lcMode) setMode(data.lcMode);
        else if (data.lcAsk) {
            setMode('ai');
            send(data.lcAsk, 'ai');
            input.focus();
        } else if (data.lcHandoff) {
            setMode('operator');
            announce.textContent = 'Beralih ke operator. Tulis pesan Anda.';
            input.focus();
        } else if (data.lcRetry) {
            const entry = pending.get(data.lcRetry);
            if (entry && !sending) deliver(entry);
        } else if (data.lcCopy) {
            try {
                await navigator.clipboard.writeText(data.lcCopy);
                target.textContent = 'Tersalin';
            } catch {
                target.textContent = 'Gagal menyalin';
            }
            setTimeout(() => { target.textContent = 'Salin'; }, 1500);
        } else if (data.lcRate) {
            const id = Number(data.lcRate);
            const response = await postJson(root.dataset.rate, { id, helpful: data.helpful === '1' }).catch(() => null);
            if (!response?.ok) return void (announce.textContent = 'Penilaian gagal disimpan.');
            messages.get(id).helpful = data.helpful === '1';
            render();
            announce.textContent = 'Terima kasih atas penilaiannya.';
        } else if (target.matches('[data-lc-reload]')) {
            failed.hidden = true;
            loading.hidden = false;
            poll();
        } else if (target.matches('[data-lc-expand]')) {
            const big = root.classList.toggle('is-big');
            target.setAttribute('aria-pressed', String(big));
            target.setAttribute('aria-label', big ? 'Perkecil panel' : 'Perbesar panel');
        } else if (target.matches('[data-lc-latest]')) toBottom();
    });
    $('.lc-tabs', root).addEventListener('keydown', (event) => {
        if (!['ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown'].includes(event.key)) return;
        event.preventDefault();
        setMode(mode === 'ai' ? 'operator' : 'ai', true);
    });
    log.addEventListener('scroll', () => { latest.hidden = atBottom(); }, { passive: true });

    /* ---------- Buka, tutup, papan ketik ponsel ---------- */

    const viewport = window.visualViewport;
    const fit = () => {
        root.style.setProperty('--lc-height', `${viewport.height}px`);
        root.style.setProperty('--lc-top', `${viewport.offsetTop}px`);
        if (document.activeElement === input) toBottom();
    };
    viewport?.addEventListener('resize', fit);
    viewport?.addEventListener('scroll', fit);

    const greet = $('[data-lc-greet]');
    new MutationObserver(() => {
        schedule();
        if (!root.open) return;
        greet.hidden = true;
        const hour = Number(new Intl.DateTimeFormat('en-GB', { timeZone: ZONE, hour: '2-digit', hourCycle: 'h23' }).format(new Date()));
        $('[data-lc-hello]', root).textContent = `Selamat ${hour < 11 ? 'pagi' : hour < 15 ? 'siang' : hour < 19 ? 'sore' : 'malam'}`;
        setMode(mode);
        if (viewport) fit();
        setBadge(0);
        loading.hidden = loaded;
        poll();
        requestAnimationFrame(() => {
            resize();
            toBottom();
            // Di layar sentuh papan ketik tidak dipaksa muncul.
            if (matchMedia('(pointer: fine)').matches) input.focus();
        });
    }).observe(root, { attributes: true, attributeFilter: ['open'] });

    on('click', '[data-lc-launcher], [data-lc-greet-open]', () => { if (!root.open) root.showModal(); });
    on('click', '[data-lc-greet-close]', () => { greet.hidden = true; });
    if (!session.get('chat-greeted')) {
        setTimeout(() => {
            if (root.open || document.querySelector('dialog[open]')) return;
            greet.hidden = false;
            session.set('chat-greeted', '1');
        }, 2500);
    }
    document.addEventListener('visibilitychange', () => { schedule(); if (!document.hidden) poll(); });

    setMode(session.get('chat-mode') === 'operator' ? 'operator' : 'ai');
    schedule();
    if (active) poll();
}
