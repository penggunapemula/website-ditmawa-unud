export const $ = (selector, root = document) => root.querySelector(selector);
export const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
export const on = (type, selector, handler, options) =>
    document.addEventListener(type, (event) => {
        const target = event.target instanceof Element ? event.target.closest(selector) : null;
        if (target) handler(event, target);
    }, options);
export const reducedMotion = () =>
    matchMedia('(prefers-reduced-motion: reduce)').matches || document.documentElement.classList.contains('motion-off');
export const csrf = () => $('meta[name="csrf-token"]')?.content ?? '';
export const postJson = (url, body) =>
    fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf() },
        body: JSON.stringify(body),
    });

/* Penyimpanan lokal bisa melempar galat (mode privat), jadi selalu dibungkus. */
export const store = {
    get(key, fallback) {
        try {
            return JSON.parse(localStorage.getItem(`ditmawa:${key}`)) ?? fallback;
        } catch {
            return fallback;
        }
    },
    set(key, value) {
        try {
            localStorage.setItem(`ditmawa:${key}`, JSON.stringify(value));
        } catch { /* diabaikan: preferensi tidak wajib tersimpan */ }
    },
};

export function toast(message, isError = false) {
    const box = $('[data-toasts]');
    if (!box) return;
    const item = document.createElement('p');
    item.className = `toast${isError ? ' is-error' : ''}`;
    item.textContent = message;
    box.append(item);
    dismissLater(item);
}

export function dismissLater(item) {
    setTimeout(() => {
        item.classList.add('is-leaving');
        setTimeout(() => item.remove(), 320);
    }, 4500);
}
