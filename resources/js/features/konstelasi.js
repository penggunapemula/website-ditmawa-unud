/*
 * Konstelasi Udayana: titik emas berkumpul membentuk cincin bersimetri empat.
 * Kanvas berada di kolomnya sendiri, berhenti saat di luar layar, dan tidak dipakai
 * bila gerak dikurangi (cincin SVG statis tetap tampil).
 */
import { $, reducedMotion } from '../lib';

const RINGS = [[0.46, 0.4, 1], [0.355, 0.3, -1], [0.25, 0.2, 1], [0.15, 0.1, -1]];

export default function konstelasi() {
    const stage = $('[data-constellation]');
    const canvas = stage && $('canvas', stage);
    const context = canvas?.getContext('2d');
    if (!context || reducedMotion()) return;

    const total = matchMedia('(max-width: 767px)').matches ? 180 : 440;
    const dots = [];
    RINGS.forEach(([radius, share, way], ring) => {
        const count = Math.round(total * share / 4) * 4;
        for (let i = 0; i < count; i++) {
            const angle = (i / count) * Math.PI * 2;
            const quarter = i % (count / 4) === 0;
            dots.push({
                ring, angle, way, radius: radius * (1 + 0.025 * Math.cos(angle * 4)),
                size: quarter ? 3.6 : 1.1 + (ring % 2) * 0.5 + Math.random() * 0.8,
                from: [Math.random() * 1.6 - 0.8, Math.random() * 1.6 - 0.8],
                delay: Math.random() * 500, x: 0, y: 0, dx: 0, dy: 0,
            });
        }
    });

    let size = 0;
    let frame = 0;
    let started = 0;
    let formed = false;
    let visible = true;
    const pointer = { x: -999, y: -999 };

    const resize = () => {
        const ratio = Math.min(2, devicePixelRatio || 1);
        size = stage.clientWidth;
        canvas.width = canvas.height = size * ratio;
        context.setTransform(ratio, 0, 0, ratio, 0, 0);
    };

    const draw = (now) => {
        started ||= now;
        const elapsed = now - started;
        context.clearRect(0, 0, size, size);
        for (const dot of dots) {
            const t = Math.min(1, Math.max(0, (elapsed - dot.delay) / 1500));
            const eased = 1 - (1 - t) ** 3;
            const angle = dot.angle + dot.way * elapsed * 0.000045;
            const tx = size / 2 + Math.cos(angle) * dot.radius * size;
            const ty = size / 2 + Math.sin(angle) * dot.radius * size;
            const x = size / 2 + dot.from[0] * size + (tx - size / 2 - dot.from[0] * size) * eased;
            const y = size / 2 + dot.from[1] * size + (ty - size / 2 - dot.from[1] * size) * eased;
            /* Kursor mendorong titik dengan halus, lalu titik kembali sendiri. */
            const px = x + dot.dx - pointer.x;
            const py = y + dot.dy - pointer.y;
            const distance = Math.hypot(px, py) || 1;
            const push = distance < 70 ? (70 - distance) / 70 : 0;
            dot.dx += ((px / distance) * push * 30 - dot.dx) * 0.09;
            dot.dy += ((py / distance) * push * 30 - dot.dy) * 0.09;
            context.globalAlpha = 0.35 + 0.65 * eased;
            context.fillStyle = dot.ring % 2 ? '#DBE4FB' : '#F2C200';
            context.beginPath();
            context.arc(x + dot.dx, y + dot.dy, dot.size, 0, 6.2832);
            context.fill();
        }
        if (!formed && elapsed > 1500) {
            formed = true;
            stage.classList.remove('is-gathering');
        }
        frame = visible ? requestAnimationFrame(draw) : 0;
    };

    const run = () => {
        cancelAnimationFrame(frame);
        frame = visible ? requestAnimationFrame(draw) : 0;
    };

    stage.classList.add('has-canvas', 'is-gathering');
    resize();
    new ResizeObserver(resize).observe(stage);
    new IntersectionObserver(([entry]) => {
        visible = entry.isIntersecting && !document.hidden;
        run();
    }).observe(stage);
    document.addEventListener('visibilitychange', () => {
        visible = !document.hidden;
        run();
    });
    /* Berhenti juga saat lembaran sudah menutupi hero yang tertahan. */
    addEventListener('scroll', () => {
        const covered = scrollY > stage.closest('[data-hero]').offsetHeight * 0.85;
        if (covered === visible) {
            visible = !covered;
            run();
        }
    }, { passive: true });
    stage.closest('[data-hero]').addEventListener('pointermove', (event) => {
        const box = canvas.getBoundingClientRect();
        pointer.x = event.clientX - box.left;
        pointer.y = event.clientY - box.top;
    }, { passive: true });
    stage.closest('[data-hero]').addEventListener('pointerleave', () => { pointer.x = pointer.y = -999; });
}
