/* Sorot mengikuti penunjuk, kartu miring halus, dan kemunculan berurutan. */
import { $$, on, reducedMotion } from '../lib';

const lit = '.card, .tile, .stories a, .contact-cards li, .kpis .glass, .chart-card, .quick a';
const staggered = '.mosaic > *, .contact-cards > li, .dir-list > li, .org-dir > li, .charts > *, .stories > a, .kpis > div, .news-list > li, .notice-list > li, .timeline > li, .accordion, .foot-grid > section';

function entrances() {
    const observer = new IntersectionObserver((entries) => entries.filter((entry) => entry.isIntersecting).forEach((entry, i) => {
        const element = entry.target;
        element.style.opacity = '';
        element.animate([{ opacity: 0, translate: '0 28px' }, { opacity: 1, translate: '0 0' }], { duration: 600, delay: Math.min(i, 6) * 80, easing: 'cubic-bezier(.2,.8,.2,1)', fill: 'backwards' });
        observer.unobserve(element);
    }));
    $$(staggered).forEach((element) => {
        if (element.getBoundingClientRect().top < innerHeight) return;
        element.style.opacity = '0';
        observer.observe(element);
    });
    addEventListener('beforeprint', () => $$(staggered).forEach((element) => { element.style.opacity = ''; }));
}

export default function effects() {
    if (reducedMotion()) return;
    entrances();

    on('pointermove', lit, (event, card) => {
        const box = card.getBoundingClientRect();
        card.style.setProperty('--mx', `${event.clientX - box.left}px`);
        card.style.setProperty('--my', `${event.clientY - box.top}px`);
    });

    if (!matchMedia('(hover: hover)').matches) return;
    $$('.quick a, .mosaic:not(.is-list) > .tile, .stories > a').forEach((card) => {
        card.dataset.tilt = '';
        card.addEventListener('pointermove', (event) => {
            const box = card.getBoundingClientRect();
            card.style.setProperty('--ry', `${((event.clientX - box.left) / box.width - 0.5) * 7}deg`);
            card.style.setProperty('--rx', `${(0.5 - (event.clientY - box.top) / box.height) * 7}deg`);
        });
        card.addEventListener('pointerleave', () => {
            card.style.removeProperty('--rx');
            card.style.removeProperty('--ry');
        });
    });
}
