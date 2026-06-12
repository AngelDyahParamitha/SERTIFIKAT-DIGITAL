const CACHE_NAME = 'sertifikat-manager-v2';
const STATIC_ASSETS = [
    '/',
    '/login',
    '/dashboard',
    '/icon.png',
    '/favicon.ico',
];

// =============================================
// INSTALL: Cache static assets
// =============================================
self.addEventListener('install', (event) => {
    console.log('[SW] Installing Service Worker...');
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => {
            return cache.addAll(STATIC_ASSETS).catch(() => {
                // Abaikan error jika beberapa asset tidak bisa di-cache
            });
        })
    );
    self.skipWaiting();
});

// =============================================
// ACTIVATE: Bersihkan cache lama
// =============================================
self.addEventListener('activate', (event) => {
    console.log('[SW] Activating Service Worker...');
    event.waitUntil(
        caches.keys().then((cacheNames) => {
            return Promise.all(
                cacheNames
                    .filter((name) => name !== CACHE_NAME)
                    .map((name) => caches.delete(name))
            );
        })
    );
    self.clients.claim();
});

// =============================================
// FETCH: Network-first strategy
// =============================================
self.addEventListener('fetch', (event) => {
    // Hanya handle GET requests
    if (event.request.method !== 'GET') return;

    // Skip chrome-extension, browser-sync, dll
    if (!event.request.url.startsWith('http')) return;

    event.respondWith(
        fetch(event.request)
            .then((networkResponse) => {
                // Simpan response ke cache jika sukses
                if (networkResponse && networkResponse.status === 200) {
                    const responseClone = networkResponse.clone();
                    caches.open(CACHE_NAME).then((cache) => {
                        cache.put(event.request, responseClone);
                    });
                }
                return networkResponse;
            })
            .catch(() => {
                // Jika network gagal, coba dari cache
                return caches.match(event.request).then((cachedResponse) => {
                    if (cachedResponse) {
                        return cachedResponse;
                    }
                    // Fallback ke halaman offline jika tidak ada cache
                    if (event.request.destination === 'document') {
                        return caches.match('/login');
                    }
                });
            })
    );
});

// =============================================
// PUSH NOTIFICATION: Terima notifikasi push
// =============================================
self.addEventListener('push', (event) => {
    console.log('[SW] Push notification diterima.');

    let data = {
        title: 'Sertifikat Manager',
        body: 'Ada notifikasi baru terkait sertifikat Anda.',
        icon: '/icon-192x192.png',
        badge: '/icon-192x192.png',
        data: { url: '/dashboard' }
    };

    // Parse data dari server
    if (event.data) {
        try {
            data = event.data.json();
        } catch (e) {
            data.body = event.data.text();
        }
    }

    const options = {
        body: data.body,
        icon: data.icon || '/icon-192x192.png',
        badge: data.badge || '/icon-192x192.png',
        vibrate: [200, 100, 200],
        data: data.data || { url: '/dashboard' },
        actions: [
            {
                action: 'view',
                title: 'Lihat Detail',
            },
            {
                action: 'close',
                title: 'Tutup',
            }
        ]
    };

    event.waitUntil(
        self.registration.showNotification(data.title, options)
    );
});

// =============================================
// NOTIFICATION CLICK: Handle klik notifikasi
// =============================================
self.addEventListener('notificationclick', (event) => {
    console.log('[SW] Notifikasi diklik:', event.action);
    event.notification.close();

    if (event.action === 'close') return;

    const targetUrl = event.notification.data?.url || '/dashboard';

    event.waitUntil(
        clients.matchAll({ type: 'window', includeUncontrolled: true }).then((clientList) => {
            // Jika ada tab yang sudah terbuka, fokus ke sana
            for (const client of clientList) {
                if (client.url.includes(self.location.origin) && 'focus' in client) {
                    client.navigate(targetUrl);
                    return client.focus();
                }
            }
            // Jika tidak ada tab terbuka, buka tab baru
            if (clients.openWindow) {
                return clients.openWindow(targetUrl);
            }
        })
    );
});
