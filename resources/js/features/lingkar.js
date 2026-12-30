/* Mikro-interaksi "Lingkar Udayana". Semuanya tambahan: halaman tetap utuh bila berkas ini gagal. */
import { $, $$, on, reducedMotion } from '../lib';

const GLOW = '.glass, .glass-dark, .tile, .needs-grid a, .systems-mini a, .dir-list li > a, .dir-list li > button, .org-dir a, .stories a, .todo > a, .deadlines li, .programs > div, .facts > div, .media-grid li';

function pointer() {
    if (!matchMedia('(hover: hover)').matches) return;
    let magnet;
    let tilted;
    on('pointermove', `${GLOW}, .btn-primary, .btn-amber`, (event) => {
        const glow = event.target.closest(GLOW);
        if (glow) {
            const box = glow.getBoundingClientRect();
            glow.style.setProperty('--gx', `${event.clientX - box.left}px`);
            glow.style.setProperty('--gy', `${event.clientY - box.top}px`);
        }
    });
    document.addEventListener('pointermove', (event) => {
        if (reducedMotion()) return;
        const target = event.target instanceof Element ? event.target : null;
        const button = target?.closest('.btn-primary, .btn-amber');
        if (magnet && magnet !== button) magnet.style.translate = '';
        magnet = button;
        if (button) {
            const box = button.getBoundingClientRect();
            button.style.translate = `${((event.clientX - box.left) / box.width - 0.5) * 8}px ${((event.clientY - box.top) / box.height - 0.5) * 6}px`;
        }
        const tile = target?.closest('.mosaic:not(.is-list) .tile');
        if (tilted && tilted !== tile) ['--rx', '--ry'].forEach((name) => tilted.style.removeProperty(name));
        tilted = tile;
        if (tile) {
            const box = tile.getBoundingClientRect();
            tile.style.setProperty('--ry', `${((event.clientX - box.left) / box.width - 0.5) * 9}deg`);
            tile.style.setProperty('--rx', `${(0.5 - (event.clientY - box.top) / box.height) * 9}deg`);
        }
    }, { passive: true });
}

/* Hero tertahan dan berlapis parallax; lembaran berikutnya naik menutupinya. */
function hero() {
    const box = $('[data-hero]');
    if (!box || reducedMotion()) return;
    const fit = () => box.classList.toggle('is-stuck', box.offsetHeight <= innerHeight);
    const move = () => {
        if (scrollY < innerHeight * 1.2) box.style.setProperty('--sy', Math.round(scrollY));
    };
    fit();
    move();
    addEventListener('resize', fit);
    addEventListener('scroll', move, { passive: true });
}

/* Tur layanan menempel saat digulir dan menampilkan satu layanan bergantian. */
function tour() {
    const box = $('[data-tour]');
    if (!box) return;
    const panels = $$('[data-tour-panel]', box);
    const steps = $('.tour-steps', box);
    const buttons = $$('[data-tour-go]', box);
    let current = -1;

    const show = (index) => {
        if (index === current) return;
        current = index;
        panels.forEach((panel, i) => {
            panel.classList.toggle('is-current', i === index);
            panel.classList.toggle('is-past', i < index);
        });
        buttons.forEach((button, i) => button.toggleAttribute('aria-current', i === index));
        const bar = $('.tour-bar b', box);
        if (bar) bar.style.transform = `scaleX(${(index + 1) / panels.length})`;
    };
    const room = () => box.offsetHeight - innerHeight;
    const follow = () => {
        if (!box.classList.contains('is-live')) return;
        const progress = Math.min(1, Math.max(0, -box.getBoundingClientRect().top / room()));
        show(Math.min(panels.length - 1, Math.floor(progress * panels.length)));
    };
    const setup = () => {
        const live = !reducedMotion() && innerHeight >= 600;
        box.classList.toggle('is-live', live);
        steps.hidden = !live;
        current = -1;
        follow();
    };
    const go = (index) => {
        const top = box.getBoundingClientRect().top + scrollY;
        scrollTo({ top: top + room() * ((index + 0.5) / panels.length), behavior: 'smooth' });
    };
    buttons.forEach((button, i) => button.addEventListener('click', () => go(i)));
    /* Fokus papan ketik ke panel tersembunyi ikut membuka panelnya. */
    panels.forEach((panel, i) => panel.addEventListener('focusin', () => show(i)));
    addEventListener('scroll', follow, { passive: true });
    addEventListener('resize', setup);
    setup();
}

function organizationGrowth() {
    const tree = $('[data-org-tree]');
    if (!tree || reducedMotion()) return;
    $$('li', tree).forEach((li) => {
        let depth = 0;
        for (let node = li.parentElement.closest('li'); node; node = node.parentElement.closest('li')) depth++;
        li.style.setProperty('--d', depth);
        const list = $(':scope > ul', li);
        list?.style.setProperty('--d', depth + 1);
    });
    tree.classList.add('is-growing');
    setTimeout(() => tree.classList.remove('is-growing'), 4000);
}

function skeletons() {
    $$('img[loading="lazy"]').forEach((image) => {
        if (image.complete) return;
        image.classList.add('is-loading');
        ['load', 'error'].forEach((type) => image.addEventListener(type, () => image.classList.remove('is-loading'), { once: true }));
    });
}

/* Semua masukan berkas dibungkus area unggah berbahasa Indonesia. */
function uploadAreas() {
    $$('input[type="file"]').forEach((input) => {
        const area = document.createElement('label');
        area.className = 'unggah';
        const action = Object.assign(document.createElement('b'), { textContent: input.multiple ? 'Pilih berkas-berkas' : 'Pilih berkas' });
        const status = document.createElement('span');
        const empty = 'atau seret ke sini. Belum ada berkas dipilih.';
        status.textContent = empty;
        input.before(area);
        area.append(action, status, input);
        input.addEventListener('change', () => {
            status.textContent = [...input.files].map((file) => file.name).join(', ') || empty;
        });
        input.form?.addEventListener('reset', () => { status.textContent = empty; });
        ['dragenter', 'dragover'].forEach((type) => area.addEventListener(type, () => area.classList.add('is-over')));
        ['dragleave', 'drop'].forEach((type) => area.addEventListener(type, () => area.classList.remove('is-over')));
    });
}

/* Masuk: tombol berubah menjadi centang saat berhasil. Gagal jaringan kembali ke kirim biasa. */
function login() {
    const form = $('form[data-masuk]');
    if (!form) return;
    const button = $('.btn-masuk', form);
    const error = $('[data-masuk-error]', form);
    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        button.disabled = true;
        button.classList.add('is-busy');
        error.hidden = true;
        try {
            const response = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } });
            const data = await response.json();
            if (response.ok && data.redirect) {
                button.classList.remove('is-busy');
                button.classList.add('is-ok');
                button.setAttribute('aria-label', 'Berhasil masuk');
                setTimeout(() => location.assign(data.redirect), reducedMotion() ? 100 : 700);
                return;
            }
            if (response.status !== 422) throw new Error('kirim biasa');
            error.textContent = data.message;
            error.hidden = false;
            form.classList.remove('shake');
            requestAnimationFrame(() => form.classList.add('shake'));
        } catch {
            form.submit();
            return;
        }
        button.disabled = false;
        button.classList.remove('is-busy');
    });
}

export default function lingkar() {
    [pointer, hero, tour, organizationGrowth, skeletons, uploadAreas, login].forEach((start) => start());
}
