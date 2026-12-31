/* Interaksi per halaman. Semuanya tambahan: halaman tetap utuh tanpa berkas ini. */
import { $, $$, on, store, toast } from '../lib';

/* Layanan dan Sistem Informasi: favorit disimpan di perangkat ini dan bisa disaring. */
function favorites() {
    $$('[data-favorites]').forEach((box) => {
        const key = `favorit-${box.dataset.favorites}`;
        const saved = new Set(store.get(key, []));
        const chip = Object.assign(document.createElement('button'), { type: 'button', className: 'fav-filter', textContent: 'Favorit saya' });
        chip.setAttribute('aria-pressed', 'false');
        const none = Object.assign(document.createElement('p'), { className: 'fav-none note', textContent: 'Belum ada favorit. Tekan bintang pada sebuah kartu untuk menyimpannya.', hidden: true });
        $('.filters fieldset', box)?.after(chip);
        $('[data-filter-empty]', box)?.before(none);

        const apply = () => {
            const only = chip.getAttribute('aria-pressed') === 'true';
            box.classList.toggle('only-favorites', only);
            none.hidden = !only || saved.size > 0;
            $$('[data-group]', box).forEach((group) => group.classList.toggle('no-favorite', !$('[data-item].is-favorite', group)));
        };
        chip.addEventListener('click', () => {
            chip.setAttribute('aria-pressed', String(chip.getAttribute('aria-pressed') !== 'true'));
            apply();
        });

        $$('[data-item]', box).forEach((item) => {
            const name = $('strong', item)?.textContent.trim() ?? '';
            const star = Object.assign(document.createElement('button'), { type: 'button', className: 'icon-btn fav' });
            star.innerHTML = '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1-4.4-4.3 6.1-.9z"/></svg>';
            const paint = () => {
                const on = saved.has(name);
                item.classList.toggle('is-favorite', on);
                star.setAttribute('aria-pressed', String(on));
                star.setAttribute('aria-label', `${on ? 'Hapus dari' : 'Tambah ke'} favorit: ${name}`);
            };
            star.addEventListener('click', () => {
                saved.has(name) ? saved.delete(name) : saved.add(name);
                store.set(key, [...saved]);
                paint();
                apply();
                toast(saved.has(name) ? 'Ditambahkan ke favorit.' : 'Dihapus dari favorit.');
            });
            item.classList.add('has-fav');
            item.append(star);
            paint();
        });
        apply();
    });
}

/* Profil: menandai bagian yang sedang dibaca, tanpa menambah menu. */
function activeSection() {
    const sections = $$('.narrative > section[id]');
    if (!sections.length) return;
    const update = () => {
        const line = innerHeight * 0.4;
        const current = sections.filter((section) => section.getBoundingClientRect().top <= line).at(-1) ?? sections[0];
        sections.forEach((section) => section.classList.toggle('is-current', section === current));
    };
    addEventListener('scroll', update, { passive: true });
    update();
}

/* Agenda: geser kalender ke kiri atau kanan untuk berpindah bulan. */
function swipeMonth() {
    $$('[data-calendar]').forEach((box) => {
        let start = null;
        box.addEventListener('touchstart', (event) => {
            const touch = event.changedTouches[0];
            start = { x: touch.clientX, y: touch.clientY };
        }, { passive: true });
        box.addEventListener('touchend', (event) => {
            if (!start) return;
            const touch = event.changedTouches[0];
            const dx = touch.clientX - start.x;
            if (Math.abs(dx) > 56 && Math.abs(dx) > Math.abs(touch.clientY - start.y) * 1.5) $(`[data-cal="${dx < 0 ? 1 : -1}"]`, box).click();
            start = null;
        }, { passive: true });
    });
}

export default function pages() {
    favorites();
    activeSection();
    swipeMonth();
}
