// BRX Agro Global Service Worker (Offline Cache & PWA Support)
// The PWA progressive feature is strictly bound to the official domain and localhost
if (self.location.hostname.endsWith('vercel.app')) {
    self.registration.unregister();
}

const CACHE_NAME = 'brx-agro-offline-v4';
const OFFLINE_URL = '/offline.html';

const PRECACHE_ASSETS = [
    '/',
    OFFLINE_URL,
    '/site.webmanifest',
    '/favicon.ico',
    '/img/icon-192x192.png',
    '/img/icon-512x512.png',
    '/img/apple-touch-icon.png',
    '/img/brx-emblem-nav.png',
    '/fonts/comic-relief.css',
    '/fonts/open-sans.css',
    '/lib/bootstrap-icons/bootstrap-icons.min.css',
    '/lib/font-awesome/all.min.css',
    '/css/bootstrap.min.css',
    '/css/style.css',
    '/css/auth.css',
    '/lib/jquery/jquery.min.js',
    '/lib/bootstrap/bootstrap.bundle.min.js',
    '/js/auth.js',
    '/script.js',
    '/img/carousel-1.jpg',
    '/img/banner-container-cargo.webp',
    '/img/banner-shipping.webp',
    '/img/banner-harvest.webp',
    '/img/banner-warehouse.webp',
    '/img/sunflower-bg.webp'
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => {
            return Promise.allSettled(
                PRECACHE_ASSETS.map((asset) =>
                    cache.add(asset).catch((err) => {
                        console.warn('[SW] Precache skipped asset:', asset, err.message);
                    })
                )
            );
        })
    );
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) => {
            return Promise.all(
                keys.filter((key) => key !== CACHE_NAME).map((key) => caches.delete(key))
            );
        }).then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (event) => {
    // Only intercept GET requests (skip mutations / POST checkout / auth)
    if (event.request.method !== 'GET') {
        return;
    }

    const url = new URL(event.request.url);

    // Skip cross-origin or chrome-extension requests
    if (url.origin !== self.location.origin) {
        return;
    }

    // Skip admin routes to ensure real-time security
    if (url.pathname.startsWith('/admin')) {
        return;
    }

    // 1. Navigation Requests (Page Loads): Network First with full offline fallback
    if (event.request.mode === 'navigate') {
        event.respondWith(
            fetch(event.request)
                .then((networkResponse) => {
                    if (networkResponse && networkResponse.status === 200) {
                        const copy = networkResponse.clone();
                        caches.open(CACHE_NAME).then((cache) => {
                            cache.put(event.request, copy);
                        });
                    }
                    return networkResponse;
                })
                .catch(async () => {
                    const cache = await caches.open(CACHE_NAME);
                    // Match the requested page from cache
                    const cachedPage = await cache.match(event.request, { ignoreSearch: true });
                    if (cachedPage) return cachedPage;

                    // Match homepage from cache
                    const cachedHome = await cache.match('/', { ignoreSearch: true });
                    if (cachedHome) return cachedHome;

                    // Match offline page
                    const offlinePage = await cache.match(OFFLINE_URL);
                    if (offlinePage) return offlinePage;

                    // Ultimate fallback
                    return new Response(
                        '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Offline — BRX AGRO GLOBAL</title><style>body{background:#0f1318;color:#f0f4f8;font-family:system-ui,-apple-system,sans-serif;display:flex;align-items:center;justify-content:center;height:100vh;margin:0;text-align:center;padding:1.5rem}.c{background:#171d25;border:1px solid rgba(120,162,47,0.3);border-radius:16px;padding:2rem;max-width:440px}h1{color:#78a22f;font-size:1.4rem;margin:0 0 .5rem}p{color:#9aa8b6;font-size:.9rem;line-height:1.5;margin:0 0 1.25rem}button{background:#78a22f;color:#fff;border:0;padding:.6rem 1.2rem;border-radius:8px;font-weight:700;cursor:pointer}</style></head><body><div class="c"><h1>Offline Mode</h1><p>You appear to be offline. Reconnect to access live commodity trade desk features.</p><button onclick="window.location.reload()">Retry Connection</button></div></body></html>',
                        { headers: { 'Content-Type': 'text/html; charset=utf-8' } }
                    );
                })
        );
        return;
    }

    // 2. Static Assets (CSS, JS, Fonts, Images): Cache First with background revalidation
    event.respondWith(
        caches.match(event.request, { ignoreSearch: true }).then((cachedResponse) => {
            if (cachedResponse) {
                // Return cached asset instantly, revalidate in background if online
                fetch(event.request).then((networkResponse) => {
                    if (networkResponse && networkResponse.status === 200) {
                        caches.open(CACHE_NAME).then((cache) => {
                            cache.put(event.request, networkResponse);
                        });
                    }
                }).catch(() => {});
                return cachedResponse;
            }

            // Not in cache: fetch from network and cache
            return fetch(event.request)
                .then((networkResponse) => {
                    if (networkResponse && networkResponse.status === 200) {
                        const copy = networkResponse.clone();
                        caches.open(CACHE_NAME).then((cache) => {
                            cache.put(event.request, copy);
                        });
                    }
                    return networkResponse;
                })
                .catch(async () => {
                    // Safe offline fallbacks (never return undefined)
                    if (event.request.destination === 'image') {
                        const fallbackImg = await caches.match('/img/brx-emblem-nav.png');
                        if (fallbackImg) return fallbackImg;
                    }
                    return new Response('', { status: 408, statusText: 'Offline Asset Unavailable' });
                });
        })
    );
});
