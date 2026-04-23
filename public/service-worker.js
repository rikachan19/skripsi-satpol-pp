const CACHE_NAME = 'satpolpp-cache-v1';
const urlsToCache = [
  '/',
  '/manifest.json'
];

self.addEventListener('install', event => {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then(cache => cache.addAll(urlsToCache))
  );
});

self.addEventListener('fetch', event => {
  if (event.request.method === 'GET') {
     event.respondWith(
       fetch(event.request).catch(async () => {
         const cache = await caches.open(CACHE_NAME);
         return await cache.match(event.request);
       })
     );
  }
});

const DB_NAME = 'satpol-offline-db';
const STORE_NAME = 'offline_laporan_queue';

function getOfflineDB() {
    return new Promise((resolve, reject) => {
        const request = indexedDB.open(DB_NAME, 1);
        request.onupgradeneeded = event => {
            const db = event.target.result;
            if (!db.objectStoreNames.contains(STORE_NAME)) {
                db.createObjectStore(STORE_NAME, { keyPath: 'id', autoIncrement: true });
            }
        };
        request.onsuccess = event => resolve(event.target.result);
        request.onerror = event => reject(event.target.error);
    });
}

self.addEventListener('sync', event => {
    if (event.tag === 'sync-laporan') {
        event.waitUntil(syncLaporanData());
    }
});

async function syncLaporanData() {
    const db = await getOfflineDB();
    const transaction = db.transaction(STORE_NAME, 'readonly');
    const store = transaction.objectStore(STORE_NAME);
    
    return new Promise((resolve, reject) => {
        const getRequest = store.getAll();
        getRequest.onsuccess = async () => {
            const items = getRequest.result;
            for (const item of items) {
                try {
                    // Coba kirim data laporan patroli ke server (pastikan server bisa nerima JSON base64)
                    const response = await fetch('/api/laporan-patroli', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(item.payload)
                    });
                    
                    if (response.ok) {
                        // Jika berhasil terkirim, hapus dari antrian IndexedDB
                        const deleteTx = db.transaction(STORE_NAME, 'readwrite');
                        deleteTx.objectStore(STORE_NAME).delete(item.id);
                    }
                } catch (error) {
                    console.error('Network still offline or server error, keep in DB.');
                }
            }
            resolve();
        };
        getRequest.onerror = () => reject();
    });
}
