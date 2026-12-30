/* Tombol kembali ke atas; cincin emasnya menunjukkan seberapa jauh halaman sudah dibaca. */
export default function totop() {
    if (!document.body.classList.contains('public')) return;
    const button = Object.assign(document.createElement('button'), { type: 'button', className: 'to-top', hidden: true });
    button.setAttribute('aria-label', 'Kembali ke atas');
    button.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 19V5M6 11l6-6 6 6"/></svg>';
    document.body.append(button);
    let queued = false;
    const update = () => {
        queued = false;
        const max = document.documentElement.scrollHeight - innerHeight;
        button.hidden = scrollY < innerHeight * 0.8;
        button.style.setProperty('--read', `${max > 0 ? Math.min(100, (scrollY / max) * 100) : 0}%`);
    };
    addEventListener('scroll', () => {
        if (queued) return;
        queued = true;
        requestAnimationFrame(update);
    }, { passive: true });
    button.addEventListener('click', () => {
        scrollTo({ top: 0, behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
        document.querySelector('.skip')?.focus({ preventScroll: true });
    });
    update();
}
