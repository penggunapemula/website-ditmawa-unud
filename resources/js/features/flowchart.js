/*
 * Perjalanan Pendaftaran. Garis digambar dari posisi simpul yang sebenarnya,
 * lalu titik emas dianimasikan mengikuti jalur SVG (tanpa mengubah tata letak).
 */
import { $, $$, on, reducedMotion } from '../lib';

class Journey {
    constructor(root) {
        this.root = root;
        this.nodes = $$('.node', root);
        this.map = $('.flow-map', root);
        this.canvas = $('.flow-canvas', root);
        this.track = $('[data-flow-track]', root);
        this.pin = $('.flow-pin', root);
        this.scrolled = -1;
        this.index = 0;
        this.timer = null;
        this.speed = Number($('[data-flow-speed]', root).value);

        this.base = $('.flow-base', root);
        this.done = $('.flow-done', root);
        this.back = $('.flow-back', root);
        this.dot = $('.flow-dot', root);

        this.bind();
        new ResizeObserver(() => this.draw()).observe(this.canvas);
        this.pinned();
        addEventListener('scroll', () => this.follow(), { passive: true });
        addEventListener('resize', () => this.pinned());
        this.show(0, { silent: true });
    }

    bind() {
        const click = (selector, handler) => $(selector, this.root).addEventListener('click', handler);
        click('[data-flow-prev]', () => this.stop().show(this.index - 1));
        click('[data-flow-next]', () => this.stop().show(this.index + 1));
        click('[data-flow-reset]', () => this.stop().show(0));
        click('[data-flow-play]', () => (this.timer ? this.stop() : this.play()));
        $('[data-flow-speed]', this.root).addEventListener('change', (event) => {
            this.speed = Number(event.target.value);
            if (this.timer) this.stop().play();
        });
        this.nodes.forEach((node, i) => {
            $('[data-node]', node).addEventListener('click', () => {
                this.stop().show(i);
            });
            $$('[data-answer]', node).forEach((button) => button.addEventListener('click', () => this.answer(i, button)));
        });
        this.root.addEventListener('keydown', (event) => {
            const step = { ArrowDown: 1, ArrowRight: 1, ArrowUp: -1, ArrowLeft: -1 }[event.key];
            if (!step || event.target.matches('select')) return;
            event.preventDefault();
            this.stop().show(this.index + step);
            $('[data-node]', this.nodes[this.index]).focus();
        });
    }

    /* Pusat simpul relatif terhadap peta; ukuran diambil saat digambar. */
    points() {
        const box = this.canvas.getBoundingClientRect();
        return this.nodes.map((node) => {
            const card = $('[data-node]', node).getBoundingClientRect();
            return { x: card.left + card.width / 2 - box.left, top: card.top - box.top, y: card.top + card.height / 2 - box.top, bottom: card.bottom - box.top, left: card.left - box.left };
        });
    }

    segment(a, b) {
        const middle = (a.bottom + b.top) / 2;
        return `C ${a.x} ${middle}, ${b.x} ${middle}, ${b.x} ${b.y}`;
    }

    path(points, upto) {
        if (!points.length) return '';
        let d = `M ${points[0].x} ${points[0].y}`;
        for (let i = 1; i <= upto; i++) d += ` ${this.segment(points[i - 1], points[i])}`;
        return d;
    }

    draw() {
        if (this.root.hidden) return;
        const points = this.points();
        this.base.setAttribute('d', this.path(points, points.length - 1));
        this.done.setAttribute('d', this.path(points, this.index));
        this.back.setAttribute('d', this.nodes.map((node, i) => {
            if (!node.classList.contains('node-ask') || i === 0) return '';
            const from = points[i];
            const to = points[i - 1];
            const bend = Math.max(6, Math.min(from.left, to.left) - 18);
            if (from.x - to.x > 40) return `M ${from.left} ${from.y} Q ${to.x - 40} ${from.y}, ${to.x - 40} ${to.bottom}`;
            return `M ${from.left} ${from.y} C ${bend} ${from.y}, ${bend} ${to.y}, ${to.left} ${to.y}`;
        }).join(' '));
        this.place(points[this.index]);
    }

    /* Guliran memajukan langkah hanya bila layar cukup tinggi dan gerak tidak dikurangi. */
    pinned() {
        this.root.classList.toggle('is-pinned', !reducedMotion() && innerHeight >= 560);
    }

    /* Langkah yang sesuai dengan posisi guliran, atau null bila diagram tidak sedang tertahan. */
    target() {
        if (this.root.hidden || !this.root.classList.contains('is-pinned')) return null;
        const box = this.track.getBoundingClientRect();
        const offset = parseFloat(getComputedStyle(this.pin).top) || 0;
        const room = box.height - this.pin.offsetHeight;
        if (room <= 0 || box.top > offset || box.bottom < offset + this.pin.offsetHeight) return null;
        return Math.round(Math.min(1, (offset - box.top) / room) * (this.nodes.length - 1));
    }

    follow() {
        const index = this.target();
        /* Pilihan lewat tombol dipertahankan sampai guliran benar-benar berpindah langkah. */
        if (index === null || index === this.scrolled) return;
        this.scrolled = index;
        if (index !== this.index) this.stop().show(index);
    }

    /* Menggeser isi peta saja, bukan halaman, agar langkah aktif tetap terlihat. */
    reveal() {
        const node = $('[data-node]', this.nodes[this.index]);
        const map = this.map.getBoundingClientRect();
        const box = node.getBoundingClientRect();
        const behavior = reducedMotion() ? 'auto' : 'smooth';
        if (this.map.scrollHeight > this.map.clientHeight + 1) {
            this.map.scrollTo({ top: this.map.scrollTop + box.top - map.top - (map.height - box.height) / 2, behavior });
        } else if (box.top < 90 || box.bottom > innerHeight - 100) {
            node.scrollIntoView({ block: 'center', behavior });
        }
    }

    place(point) {
        if (!point) return;
        this.dot.setAttribute('cx', point.x);
        this.dot.setAttribute('cy', point.top);
    }

    travel(from) {
        const points = this.points();
        if (reducedMotion() || Math.abs(this.index - from) !== 1) return;
        const start = points[from];
        const end = points[this.index];
        const probe = document.createElementNS('http://www.w3.org/2000/svg', 'path');
        const [a, b] = from < this.index ? [start, end] : [end, start];
        probe.setAttribute('d', `M ${a.x} ${a.y} ${this.segment(a, b)}`);
        const length = probe.getTotalLength();
        const began = performance.now();
        const duration = Math.min(700, this.speed * 0.6);
        const frame = (now) => {
            const t = Math.min(1, (now - began) / duration);
            const eased = t < 0.5 ? 2 * t * t : 1 - (-2 * t + 2) ** 2 / 2;
            const point = probe.getPointAtLength(length * (from < this.index ? eased : 1 - eased));
            this.dot.setAttribute('cx', point.x);
            this.dot.setAttribute('cy', point.y);
            if (t < 1) requestAnimationFrame(frame);
            else this.place(this.points()[this.index]);
        };
        requestAnimationFrame(frame);
    }

    show(index, { silent = false } = {}) {
        if (index < 0 || index >= this.nodes.length) return this;
        const previous = this.index;
        if (!silent) this.scrolled = this.target() ?? this.scrolled;
        this.index = index;
        this.nodes.forEach((node, i) => {
            node.classList.toggle('is-active', i === index);
            node.classList.toggle('is-done', i < index);
            $('[data-node]', node).toggleAttribute('aria-current', i === index);
            const no = $('.ask-no', node);
            if (no && i !== index) no.hidden = true;
        });
        /* aria-live pada panel membacakan isi langkah yang baru tampil. */
        $$('[data-panel]', this.root).forEach((panel) => { panel.hidden = Number(panel.dataset.panel) !== index; });
        const bar = $('[data-flow-bar]', this.root);
        bar.setAttribute('aria-valuenow', index + 1);
        $('b', bar).style.transform = `scaleX(${(index + 1) / this.nodes.length})`;
        $('.flow-finish', this.root).hidden = index !== this.nodes.length - 1;
        this.draw();
        if (!silent) {
            this.travel(previous);
            this.reveal();
        }
        return this;
    }

    answer(index, button) {
        this.stop().show(index);
        const node = this.nodes[index];
        $$('[data-answer]', node).forEach((other) => other.setAttribute('aria-pressed', String(other === button)));
        const no = $('.ask-no', node);
        if (button.dataset.answer === 'yes') {
            no.hidden = true;
            this.show(index + 1);
            return;
        }
        /* Jawaban Tidak: titik berbelok kembali ke tahap perbaikan. */
        no.hidden = false;
        setTimeout(() => {
            this.show(Math.max(0, index - 1));
            no.hidden = false; // Penjelasan tetap terbaca setelah titik kembali.
        }, 900);
    }

    play() {
        if (this.index === this.nodes.length - 1) this.show(0);
        this.root.classList.add('is-playing');
        this.timer = setInterval(() => {
            if (this.index === this.nodes.length - 1) return this.stop();
            this.show(this.index + 1);
        }, this.speed);
        return this;
    }

    stop() {
        clearInterval(this.timer);
        this.timer = null;
        this.root.classList.remove('is-playing');
        return this;
    }
}

export default function journeys() {
    const list = $$('[data-flow]').map((root) => new Journey(root));
    if (!list.length) return;
    on('tabchange', '[data-segmented]', () => list.forEach((journey) => (journey.root.hidden ? journey.stop() : requestAnimationFrame(() => journey.draw()))));
}
