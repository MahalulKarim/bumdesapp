
const CACHE_NAME = 'moku-app-cache-v1';

// Daftar aset statis utama yang wajib di-cache agar loading awal super cepat
const urlsToCache = [
    '/',
    '/offline', // Buat sebuah route/view khusus jika user tidak ada internet
];

// 1. EVENT: INSTALL (Menyimpan aset statis ke cache gadget)
self.addEventListener('install', event => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then(cache => {
                console.log('PWA: Membuka cache dan menyimpan aset utama');
                return cache.addAll(urlsToCache);
            })
            .then(() => self.skipWaiting()) // Paksa service worker langsung aktif
    );
});

// 2. EVENT: ACTIVATE (Membersihkan cache versi lama jika ada update)
self.addEventListener('activate', event => {
    event.waitUntil(
        caches.keys().then(cacheNames => {
            return Promise.all(
                cacheNames.map(cache => {
                    if (cache !== CACHE_NAME) {
                        console.log('PWA: Menghapus cache usang:', cache);
                        return caches.delete(cache);
                    }
                })
            );
        }).then(() => self.clients.claim())
    );
});

// 3. EVENT: FETCH (Strategi Network First - Ambil data terbaru dari internet, jika offline baru ambil dari cache)
self.addEventListener('fetch', event => {
    // Abaikan permintaan POST (seperti input data transaksi) atau URL eksternal agar tidak merusak sistem
    if (event.request.method !== 'GET' || !event.request.url.startsWith(self.location.origin)) {
        return;
    }

    event.respondWith(
        fetch(event.request)
            .then(response => {
                // Jika sukses dapat data dari internet, clone dan simpan/update ke cache khusus untuk halaman GET
                if (response.status === 200 && response.type === 'basic') {
                    const responseToCache = response.clone();
                    caches.open(CACHE_NAME).then(cache => {
                        cache.put(event.request, responseToCache);
                    });
                }
                return response;
            })
            .catch(() => {
                // Jika koneksi internet mati/gagal, ambil dari cache gadget
                return caches.match(event.request).then(cachedResponse => {
                    if (cachedResponse) {
                        return cachedResponse;
                    }
                    // Jika halaman tidak ada di cache sama sekali, arahkan ke halaman offline
                    return caches.match('/offline');
                });
            })
    );
});

// 4. EVENT: PUSH NOTIFICATION (Menangkap sinyal notifikasi dari Firebase/Backend)
self.addEventListener('push', event => {
    let data = { title: 'Moku Notification', body: 'Ada pembaruan di aplikasi!' };
    
    if (event.data) {
        try {
            data = event.data.json();
        } catch (e) {
            data = { title: 'Moku Notification', body: event.data.text() };
        }
    }

    const options = {
        body: data.body,
        icon: data.icon || '/favicon.ico', // Otomatis mengarah ke logo favicon/app kamu
        badge: '/badge-icon.png', // Icon kecil di status bar HP
        vibrate: [200, 100, 200], // Efek getar di HP
        data: {
            url: data.url || '/member/dashboard' // URL tujuan saat notifikasi di-klik
        }
    };

    event.waitUntil(
        self.registration.showNotification(data.title, options)
    );
});

// 5. EVENT: NOTIFICATION CLICK (Aksi ketika user menyentuh banner notifikasi di HP)
self.addEventListener('notificationclick', event => {
    event.notification.close(); // Tutup banner notifikasi

    event.waitUntil(
        clients.matchAll({ type: 'window', includeUncontrolled: true }).then(clientList => {
            const targetUrl = event.notification.data.url;
            
            // Jika aplikasi PWA sedang terbuka, fokuskan layarnya dan arahkan ke URL target
            for (const client of clientList) {
                if (client.url === targetUrl && 'focus' in client) {
                    return client.focus();
                }
            }
            // Jika aplikasi sedang ditutup, buka jendela baru menuju URL target
            if (clients.openWindow) {
                return clients.openWindow(targetUrl);
            }
        })
    );
});