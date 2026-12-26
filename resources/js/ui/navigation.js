import { $, $$, on } from '../lib';

export default function navigation() {
    const nav = $('[data-nav]');
    if (nav) {
        const shrink = () => nav.classList.toggle('is-compact', scrollY > 24);
        addEventListener('scroll', shrink, { passive: true });
        shrink();
    }

    const close = (except) => $$('[data-dropdown].is-open').forEach((drop) => {
        if (drop === except) return;
        drop.classList.remove('is-open');
        $('button', drop).setAttribute('aria-expanded', 'false');
    });
    on('click', '[data-dropdown] > button', (_, button) => {
        const drop = button.parentElement;
        const open = drop.classList.toggle('is-open');
        button.setAttribute('aria-expanded', String(open));
        close(drop);
    });
    document.addEventListener('click', (event) => {
        if (!event.target.closest('[data-dropdown]')) close();
    });
    document.addEventListener('keydown', (event) => {
        const drop = event.target.closest?.('[data-dropdown]');
        if (!drop) return;
        const button = $('button', drop);
        const links = $$('.nav-panel a', drop);
        if (event.key === 'Escape') {
            close();
            button.focus();
        }
        if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
            event.preventDefault();
            drop.classList.add('is-open');
            button.setAttribute('aria-expanded', 'true');
            const step = event.key === 'ArrowDown' ? 1 : -1;
            const index = links.indexOf(document.activeElement);
            const next = index < 0 ? (step > 0 ? 0 : links.length - 1) : (index + step + links.length) % links.length;
            setTimeout(() => links[next]?.focus(), 30);
        }
    });
    $$('[data-dropdown]').forEach((drop) => drop.addEventListener('focusout', (event) => {
        if (!drop.contains(event.relatedTarget)) {
            drop.classList.remove('is-open');
            $('button', drop).setAttribute('aria-expanded', 'false');
        }
    }));

    /* Sorot bagian yang sedang dibaca pada navigasi samping. */
    $$('[data-spy]').forEach((spy) => {
        const links = $$('a[href^="#"]', spy);
        const observer = new IntersectionObserver((entries) => entries.forEach((entry) => {
            if (entry.isIntersecting) {
                links.forEach((link) => link.classList.toggle('is-active', link.hash === `#${entry.target.id}`));
            }
        }), { rootMargin: '-20% 0px -65% 0px' });
        links.forEach((link) => {
            const section = document.getElementById(link.hash.slice(1));
            if (section) observer.observe(section);
        });
    });
}
