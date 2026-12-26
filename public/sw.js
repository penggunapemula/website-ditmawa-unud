/*
 * Hanya halaman luring dan aset statis yang disimpan. Halaman HTML selalu diambil dari jaringan,
 * dan area operator, formulir, serta data pribadi tidak pernah masuk cache.
 */
const CACHE = 'ditmawa-v1';
const OFFLINE = '/luring';

self.addEventListener('install', (event) => {
    event.waitUntil(
        fetch(OFFLINE).then(async (response) => {
            const cache = await caches.open(CACHE);
            const html = await response.clone().text();
            const assets = [...html.matchAll(/(?:href|src)="([^"]*\/(?:build\/assets|images)\/[^"]+)"/g)].map((match) => match[1]);
            await cache.put(OFFLINE, response);
            await Promise.allSettled(assets.map((asset) => cache.add(asset)));
        }).then(() => self.skipWaiting()),
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then((keys) => Promise.all(keys.filter((key) => key !== CACHE).map((key) => caches.delete(key))))
            .then(() => self.clients.claim()),
    );
});

self.addEventListener('fetch', (event) => {
    const { request } = event;
    const url = new URL(request.url);
    if (request.method !== 'GET' || url.origin !== location.origin || url.pathname.startsWith('/operator')) return;

    if (request.mode === 'navigate') {
        event.respondWith(fetch(request).catch(() => caches.match(OFFLINE)));
        return;
    }
    if (url.pathname.startsWith('/build/') || url.pathname.startsWith('/images/')) {
        event.respondWith(caches.match(request).then((hit) => hit ?? fetch(request).then((response) => {
            if (response.ok) {
                const copy = response.clone();
                caches.open(CACHE).then((cache) => cache.put(request, copy));
            }
            return response;
        })));
    }
});
