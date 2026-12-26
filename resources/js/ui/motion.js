import { $, $$, on, reducedMotion } from '../lib';

function countUp(element) {
    const total = Number(element.dataset.count);
    if (!Number.isFinite(total) || reducedMotion()) return;
    const started = performance.now();
    const tick = (now) => {
        const progress = Math.min(1, (now - started) / 800);
        element.textContent = Math.round(total * (1 - (1 - progress) ** 3)).toLocaleString('id-ID');
        if (progress < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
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

    const hero = $('[data-hero]');
    const ring = hero && $('.hero-orbit', hero);
    if (ring && !reducedMotion()) {
        let pointer = 0;
        const turn = () => ring.style.setProperty('--turn', (pointer + Math.min(scrollY, 600) / 30).toFixed(1));
        hero.addEventListener('pointermove', (event) => {
            pointer = (event.clientX / innerWidth - 0.5) * 24;
            turn();
        }, { passive: true });
        addEventListener('scroll', turn, { passive: true });
    }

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
