// Allied School Portal — Service Worker
// Developed by Syed Muhammad Tayyab
// Static files: cache-first. Pages & API: network-first (never serve stale data
// after an admin saves something); falls back to cache only when offline.

const CACHE_NAME = 'allied-portal-v2';
const STATIC_ASSETS = ['./', 'index.php', 'style.css', 'shared.js?v=2', 'manifest.json', 'app-icon.svg'];

self.addEventListener('install', event => {
    event.waitUntil(caches.open(CACHE_NAME).then(cache => cache.addAll(STATIC_ASSETS)).then(() => self.skipWaiting()));
});

self.addEventListener('activate', event => {
    event.waitUntil(caches.keys()
        .then(keys => Promise.all(keys.filter(k => k !== CACHE_NAME).map(k => caches.delete(k))))
        .then(() => self.clients.claim()));
});

self.addEventListener('fetch', event => {
    const req = event.request;
    if (req.method !== 'GET') return;                       // POSTs always go to the server
    const url = new URL(req.url);
    if (url.origin !== self.location.origin) return;         // CDNs handle their own caching

    const isApi = url.pathname.includes('/api/');
    const isStatic = /\.(css|js|svg|png|jpe?g|webp|gif|woff2?)$/i.test(url.pathname) && !isApi;

    if (isStatic) {
        event.respondWith(caches.match(req).then(hit => hit || fetch(req).then(res => {
            if (res.ok) { const copy = res.clone(); caches.open(CACHE_NAME).then(c => c.put(req, copy)); }
            return res;
        })));
        return;
    }

    // Network-first for PHP pages and API calls
    event.respondWith(fetch(req).then(res => {
        if (res.ok && !isApi) { const copy = res.clone(); caches.open(CACHE_NAME).then(c => c.put(req, copy)); }
        return res;
    }).catch(() => caches.match(req).then(hit => hit || (isApi
        ? new Response(JSON.stringify({ success: false, error: 'You are offline.' }), { headers: { 'Content-Type': 'application/json' } })
        : caches.match('index.php')))));
});
