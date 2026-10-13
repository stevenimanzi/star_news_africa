const CACHE_NAME = 'sna-pwa-v1';
const STATIC_ASSETS = [
  '/',
  '/favicon.png',
  '/images/logo.png',
  '/manifest.json'
];

self.addEventListener('install', event => {
  self.skipWaiting();
  event.waitUntil(
    caches.open(CACHE_NAME).then(cache => {
      return cache.addAll(STATIC_ASSETS).catch(() => {});
    })
  );
});

self.addEventListener('activate', event => {
  event.waitUntil(
    caches.keys().then(keys => {
      return Promise.all(
        keys.map(key => {
          if (key !== CACHE_NAME) {
            return caches.delete(key);
          }
        })
      );
    }).then(() => self.clients.claim())
  );
});

self.addEventListener('fetch', event => {
  const req = event.request;
  
  // Only handle GET requests
  if (req.method !== 'GET') return;

  const url = new URL(req.url);

  // Avoid caching admin routes
  if (url.pathname.startsWith('/admin')) {
    return;
  }

  // Static assets: Stale-while-revalidate or cache first
  if (req.destination === 'style' || req.destination === 'script' || req.destination === 'image' || req.destination === 'font') {
    event.respondWith(
      caches.match(req).then(cached => {
        if (cached) return cached;
        return fetch(req).then(res => {
          if (res.ok && res.status === 200) {
            const clone = res.clone();
            caches.open(CACHE_NAME).then(cache => cache.put(req, clone));
          }
          return res;
        }).catch(() => cached);
      })
    );
    return;
  }

  // HTML Navigation: Network first, fallback to cached
  if (req.mode === 'navigate') {
    event.respondWith(
      fetch(req).then(res => {
        if (res.ok && res.status === 200) {
          const clone = res.clone();
          caches.open(CACHE_NAME).then(cache => cache.put(req, clone));
        }
        return res;
      }).catch(async () => {
        const cached = await caches.match(req);
        if (cached) return cached;
        const homeCached = await caches.match('/');
        if (homeCached) return homeCached;
        return new Response('<!DOCTYPE html><html><head><meta charset="utf-8"><title>Nta Murongo - Star News Africa</title></head><body style="font-family:sans-serif;text-align:center;padding:50px 20px;"><h2>Nta murongo wa interineti ufite (Offline)</h2><p>Fungura interineti yawe hanyuma usubiremo.</p><button onclick="location.reload()" style="padding:10px 20px;border-radius:20px;background:#1a56db;color:#fff;border:none;cursor:pointer;">Ongera ugerageze</button></body></html>', {
          headers: { 'Content-Type': 'text/html; charset=utf-8' }
        });
      })
    );
  }
});
