import { $, $$, on, reducedMotion } from '../lib';

/* Odometer: tiap angka bergulir ke nilainya. Pembaca layar mendapat angka utuh. */
function countUp(element) {
    const total = Number(element.dataset.count);
    if (!Number.isFinite(total) || reducedMotion() || element.dataset.rolled) return;
    element.dataset.rolled = '1';
    const text = total.toLocaleString('id-ID');
    const spoken = Object.assign(document.createElement('span'), { className: 'sr-only', textContent: text });
    element.replaceChildren(spoken, ...[...text].map((char, i) => {
        const column = document.createElement('span');
        column.className = 'odo';
        column.setAttribute('aria-hidden', 'true');
        if (!/\d/.test(char)) {
            column.textContent = char;
            return column;
        }
        const strip = document.createElement('i');
        strip.style.setProperty('--i', i);
        strip.append(...Array.from({ length: 10 }, (_, n) => Object.assign(document.createElement('i'), { textContent: n })));
        column.append(strip);
        requestAnimationFrame(() => requestAnimationFrame(() => { strip.style.transform = `translateY(${-Number(char) * 10}%)`; }));
        return column;
    }));
}

/* Efek masuk hanya dipasang pada elemen di bawah layar, jadi konten tetap terlihat tanpa JavaScript. */
export function observeEntrances(root = document) {
    if (reducedMotion()) return;
    const observer = new IntersectionObserver((entries) => entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        entry.target.classList.remove('is-waiting');
        if (entry.target.dataset.count !== undefined) countUp(entry.target);
        observer.unobserve(entry.target);
    }), { rootMargin: '0px 0px -8% 0px' });

    $$('.reveal, [data-chart]', root).forEach((element) => {
        if (element.getBoundingClientRect().top > innerHeight * 0.9) element.classList.add('is-waiting');
        else if (element.matches('[data-chart]')) {
            element.classList.add('is-waiting');
            requestAnimationFrame(() => requestAnimationFrame(() => element.classList.remove('is-waiting')));
            return;
        }
        observer.observe(element);
    });
    $$('[data-count]', root).forEach((element) => observer.observe(element));
}

export default function motion() {
    observeEntrances();

    on('pointermove', '.hero .btn, .page-head .btn', (event, button) => {
        const box = button.getBoundingClientRect();
        button.style.setProperty('--x', `${event.clientX - box.left}px`);
        button.style.setProperty('--y', `${event.clientY - box.top}px`);
    });

    const bar = $('[data-read-progress]');
    const article = $('[data-article]');
    if (bar && article) {
        const update = () => {
            const length = article.offsetHeight - innerHeight;
            const done = length <= 0 ? 1 : (scrollY - article.offsetTop) / length;
            bar.style.transform = `scaleX(${Math.max(0, Math.min(1, done))})`;
        };
        addEventListener('scroll', update, { passive: true });
        update();
    }
}
