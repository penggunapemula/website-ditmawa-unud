/* Konsol live chat operator. Daftar dan percakapan diperbarui otomatis selama tab terlihat. */
import { $, $$, csrf, store, toast } from '../lib';

const ZONE = 'Asia/Makassar';
const clock = new Intl.DateTimeFormat('id-ID', { timeZone: ZONE, hour: '2-digit', minute: '2-digit' });
const stamp = new Intl.DateTimeFormat('id-ID', { timeZone: ZONE, day: '2-digit', month: '2-digit', hour: '2-digit', minute: '2-digit' });
const long = new Intl.DateTimeFormat('id-ID', { timeZone: ZONE, dateStyle: 'medium', timeStyle: 'short' });
const make = (tag, className, text) => {
    const node = document.createElement(tag);
    if (className) node.className = className;
    if (text !== undefined) node.textContent = text;
    return node;
};
const waited = (since) => {
    const minutes = Math.max(0, Math.floor((Date.now() - Date.parse(since)) / 60000));
    if (minutes < 60) return `${minutes} menit`;
    return minutes < 1440 ? `${Math.floor(minutes / 60)} jam` : `${Math.floor(minutes / 1440)} hari`;
};

export default function inbox() {
    const root = $('[data-inbox]');
    if (!root) return;
    const base = root.dataset.base;
    const chats = $('[data-ib-chats]', root);
    const log = $('[data-ib-log]', root);
    const reply = $('[data-ib-reply]', root);
    const input = reply.elements.body;
    const statusForm = $('[data-ib-status]', root);
    const select = $('[data-ib-use]', root);
    const title = document.title;
    const drafts = new Map();

    let active = Number(root.dataset.active) || null;
    let lastId = Number(log.lastElementChild?.dataset.id ?? 0);
    let filter = '';
    let search = '';
    let unreadBefore = null;
    let listTurn = 0;
    let busy = false;
    let sending = false;
    let clientId = null;
    let expired = false;

    const api = async (url, method = 'GET', body) => {
        const response = await fetch(url, {
            method,
            headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrf(), ...(body && { 'Content-Type': 'application/json' }) },
            body: body && JSON.stringify(body),
            signal: AbortSignal.timeout(20000),
        });
        if ([401, 419].includes(response.status) && !expired) {
            expired = true;
            toast('Sesi berakhir. Muat ulang halaman untuk masuk kembali.', true);
        }
        if (!response.ok) throw response;
        return response.json();
    };

    /* Suara dibuat di peramban, mati kecuali operator menyalakannya. */
    const sound = $('[data-ib-sound]', root);
    sound.checked = store.get('chat-sound', false);
    sound.addEventListener('change', () => { store.set('chat-sound', sound.checked); if (sound.checked) beep(); });
    let audio;
    function beep() {
        try {
            audio ??= new AudioContext();
            const tone = audio.createOscillator();
            const gain = audio.createGain();
            tone.frequency.value = 880;
            gain.gain.value = 0.08;
            tone.connect(gain).connect(audio.destination);
            tone.start();
            tone.stop(audio.currentTime + 0.15);
        } catch { /* peramban menolak suara sebelum ada interaksi */ }
    }

    /* ---------- Daftar ---------- */

    function row(chat) {
        const item = make('li');
        const link = make('a');
        link.href = `${base}?chat=${chat.id}`;
        link.dataset.id = chat.id;
        if (chat.id === active) link.setAttribute('aria-current', 'true');
        const info = make('span', 'ib-info');
        const meta = [chat.mode === 'ai' ? 'Asisten AI' : 'Operator'];
        if (chat.status === 'selesai') meta.push('Selesai');
        info.append(make('strong', '', chat.label), make('small', '', chat.preview), make('em', '', meta.join(' · ')));
        if (chat.waiting_since) info.append(make('span', 'ib-wait', `Menunggu ${waited(chat.waiting_since)}`));
        const side = make('span', 'ib-side');
        const at = make('time', '', clock.format(new Date(chat.at)));
        at.dateTime = chat.at;
        side.append(at);
        if (chat.unread) {
            const count = make('b', 'count', chat.unread);
            count.append(make('span', 'sr-only', ' belum dibaca'));
            side.append(count);
        }
        const avatar = make('span', 'ib-avatar', chat.id);
        avatar.setAttribute('aria-hidden', 'true');
        link.append(avatar, info, side);
        item.append(link);
        return item;
    }

    async function loadList() {
        const turn = ++listTurn;
        try {
            const data = await api(`${base}/percakapan?${new URLSearchParams({ filter, q: search })}`);
            if (turn !== listTurn) return;
            const focused = chats.contains(document.activeElement) ? document.activeElement.dataset.id : null;
            chats.replaceChildren(...data.chats.map(row));
            if (focused) $(`a[data-id="${focused}"]`, chats)?.focus({ preventScroll: true });
            $('[data-ib-empty]', root).hidden = data.chats.length > 0;
            $('[data-ib-list-error]', root).hidden = true;
            const waiting = $('[data-ib-waiting]', root);
            waiting.textContent = data.waiting;
            waiting.hidden = !data.waiting;
            document.title = data.unread ? `(${data.unread}) ${title}` : title;
            if (unreadBefore !== null && data.unread > unreadBefore) {
                toast('Pesan baru dari pengunjung.');
                if (sound.checked) beep();
            }
            unreadBefore = data.unread;
        } catch {
            if (turn === listTurn) $('[data-ib-list-error]', root).hidden = false;
        }
    }

    /* ---------- Percakapan ---------- */

    function append(messages) {
        const stick = log.scrollHeight - log.scrollTop - log.clientHeight < 80;
        for (const m of messages) {
            if (m.id <= lastId) continue;
            lastId = m.id;
            const item = make('li', `ib-msg from-${m.sender}`);
            item.dataset.id = m.id;
            const who = { user: 'Pengunjung', ai: 'Asisten AI', operator: 'Operator' }[m.sender] ?? m.sender;
            item.append(make('p', 'bubble', m.body), make('small', '', `${who} · ${stamp.format(new Date(m.at))}`));
            log.append(item);
        }
        if (stick) log.scrollTop = log.scrollHeight;
    }

    function detail(chat) {
        const done = chat.status === 'selesai';
        $('[data-ib-title]', root).textContent = chat.label;
        statusForm.action = `${base}/${chat.id}/status`;
        statusForm.elements.status.value = done ? 'aktif' : 'selesai';
        $('button', statusForm).textContent = done ? 'Buka kembali' : 'Tandai selesai';
        reply.action = `${base}/${chat.id}`;
        const set = (key, value) => { $(`[data-d="${key}"]`, root).textContent = value; };
        set('created', long.format(new Date(chat.created_at)));
        set('mode', chat.mode === 'ai' ? 'Asisten AI' : 'Operator');
        set('status', done ? 'Selesai' : 'Aktif');
        set('count', chat.count);
        $('[data-ib-detail]', root).hidden = false;
    }

    async function loadThread() {
        const id = active;
        if (!id) return;
        const data = await api(`${base}/${id}/pesan?after=${lastId}`);
        if (id !== active) return;
        append(data.messages);
        detail(data.chat);
    }

    async function open(id, push = true) {
        if (active) drafts.set(active, input.value);
        active = id;
        lastId = 0;
        clientId = null;
        root.dataset.view = id ? 'chat' : 'list';
        $('[data-ib-none]', root).hidden = !!id;
        $('[data-ib-open]', root).hidden = !id;
        $('[data-ib-detail]', root).hidden = true;
        log.replaceChildren();
        input.value = drafts.get(id) ?? '';
        $$('a[data-id]', chats).forEach((link) => link.toggleAttribute('aria-current', Number(link.dataset.id) === id));
        if (push) history.pushState({ chat: id }, '', id ? `${base}?chat=${id}` : base);
        if (!id) return;
        const loading = make('li', 'ib-loading', 'Memuat percakapan…');
        log.append(loading);
        try {
            await loadThread();
            loading.remove();
            log.scrollTop = log.scrollHeight;
            input.focus({ preventScroll: true });
            loadList();
        } catch {
            loading.textContent = 'Percakapan belum bisa dimuat. Mencoba lagi otomatis.';
        }
    }

    async function tick() {
        if (document.hidden || busy || expired) return;
        busy = true;
        try {
            if (active) {
                await loadThread();
                $('.ib-loading', log)?.remove();
            }
        } catch { /* dicoba lagi pada putaran berikutnya */ }
        await loadList();
        busy = false;
    }

    chats.addEventListener('click', (event) => {
        const link = event.target.closest('a[data-id]');
        if (!link || event.ctrlKey || event.metaKey) return;
        event.preventDefault();
        event.stopPropagation();
        open(Number(link.dataset.id));
    });
    $('[data-ib-back]', root).addEventListener('click', (event) => {
        event.preventDefault();
        event.stopPropagation();
        open(null);
    });
    addEventListener('popstate', () => open(Number(new URLSearchParams(location.search).get('chat')) || null, false));
    $$('[data-ib-filter]', root).forEach((button) => button.addEventListener('click', () => {
        filter = button.dataset.ibFilter;
        $$('[data-ib-filter]', root).forEach((other) => other.setAttribute('aria-pressed', String(other === button)));
        loadList();
    }));
    let typing;
    $('[data-ib-search]', root).addEventListener('input', (event) => {
        clearTimeout(typing);
        typing = setTimeout(() => { search = event.target.value.trim(); loadList(); }, 250);
    });

    reply.addEventListener('submit', async (event) => {
        event.preventDefault();
        const body = input.value.trim();
        const id = active;
        if (!body || !id || sending) return;
        sending = true;
        const send = $('button', reply);
        send.disabled = true;
        send.classList.add('is-busy');
        clientId ??= crypto.randomUUID?.() ?? `${Date.now()}-${Math.random().toString(36).slice(2, 12)}`;
        try {
            const data = await api(reply.action, 'POST', { body, client_id: clientId });
            clientId = null;
            drafts.delete(id);
            if (id === active) {
                input.value = '';
                append(data.messages);
                detail(data.chat);
                log.scrollTop = log.scrollHeight;
            }
            toast('Balasan terkirim.');
            loadList();
        } catch {
            toast('Balasan gagal terkirim. Teks tetap ada, tekan kirim lagi.', true);
        } finally {
            sending = false;
            send.disabled = false;
            send.classList.remove('is-busy');
        }
    });
    input.addEventListener('input', () => { clientId = null; });
    input.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' && (event.ctrlKey || event.metaKey)) {
            event.preventDefault();
            reply.requestSubmit();
        }
    });
    statusForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        const status = statusForm.elements.status.value;
        try {
            const data = await api(statusForm.action, 'POST', { status });
            detail(data.chat);
            toast(status === 'selesai' ? 'Percakapan ditandai selesai.' : 'Percakapan dibuka kembali.');
            loadList();
        } catch {
            toast('Status gagal diubah.', true);
        }
    });
    select.addEventListener('change', () => {
        if (!select.value) return;
        input.value = `${input.value}${input.value ? '\n' : ''}${select.value}`.slice(0, 2000);
        clientId = null;
        select.value = '';
        input.focus();
    });

    /* ---------- Template balasan cepat ---------- */
    const panel = $('.ib-templates', root);
    async function refreshTemplates() {
        const page = new DOMParser().parseFromString(await (await fetch(base)).text(), 'text/html');
        $('[data-ib-templates]', panel).replaceChildren(...page.querySelector('[data-ib-templates]').childNodes);
        select.replaceChildren(...page.querySelector('[data-ib-use]').childNodes);
    }
    panel.addEventListener('submit', async (event) => {
        event.preventDefault();
        event.stopPropagation();
        const form = event.target;
        const remove = form.hasAttribute('data-ib-template-delete');
        if (remove && !confirm('Hapus template ini?')) return;
        try {
            await api(form.action, remove ? 'DELETE' : form.elements._method?.value ?? 'POST', remove ? undefined : { title: form.elements.title.value, body: form.elements.body.value });
            if (!form.dataset.ibTemplate && !remove) form.reset();
            await refreshTemplates();
            toast(remove ? 'Template dihapus.' : 'Template disimpan.');
        } catch {
            toast('Template gagal disimpan.', true);
        }
    });

    log.scrollTop = log.scrollHeight;
    loadList();
    setInterval(tick, 5000);
    document.addEventListener('visibilitychange', () => !document.hidden && tick());
}
