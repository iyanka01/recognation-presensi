// Service worker untuk PWA Presensi.
self.addEventListener('install', (event) => {
    event.waitUntil(self.skipWaiting());
});

self.addEventListener('activate', (event) => {
    event.waitUntil(self.clients.claim());
});

self.addEventListener('fetch', (event) => {
    const { request } = event;

    // Form login dan permintaan lain tetap ditangani langsung oleh browser.
    if (request.method !== 'GET' || request.mode !== 'navigate') {
        return;
    }

    event.respondWith(fetch(request).catch(() => new Response(
        'Server Presensi tidak dapat dijangkau. Periksa koneksi, lalu muat ulang halaman.',
        {
            status: 503,
            headers: {
                'Content-Type': 'text/plain; charset=utf-8',
                'Cache-Control': 'no-store',
            },
        }
    )));
});
