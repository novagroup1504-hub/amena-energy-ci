// Service Worker — Amena Energy CI
// Consultation offline uniquement. Saisie et modification nécessitent Internet.
// Stratégie network-first : le contenu frais est toujours récupéré en ligne,
// le cache ne sert que de secours hors connexion.

const CACHE_NAME = 'amena-cache-v4';
const OFFLINE_URL = '/offline.html';

// Ressources à mettre en cache pour fonctionnement offline (consultation)
const STATIC_ASSETS = [
    '/offline.html',
    '/manifest.json',
];

// ---- Installation --------------------------------------------------------

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => {
            return cache.addAll(STATIC_ASSETS);
        })
    );
    self.skipWaiting();
});

// ---- Activation ----------------------------------------------------------

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) => {
            return Promise.all(
                keys.filter((key) => key !== CACHE_NAME)
                    .map((key) => caches.delete(key))
            );
        })
    );
    self.clients.claim();
});

// ---- Fetch ---------------------------------------------------------------

self.addEventListener('fetch', (event) => {
    // Ne pas intercepter les requêtes non-GET (POST, PUT, etc.)
    // → Toute modification nécessite une connexion
    if (event.request.method !== 'GET') {
        return;
    }

    // Ne pas intercepter les requêtes vers d'autres origines
    if (!event.request.url.startsWith(self.location.origin)) {
        return;
    }

    // Ne pas intercepter les téléchargements (PDF, CSV, exports) :
    // laisser le navigateur gérer nativement la réponse binaire.
    var reqUrl = new URL(event.request.url);
    if (/\/export\/|\/download/i.test(reqUrl.pathname) ||
        /\.(pdf|csv|xlsx)$/i.test(reqUrl.pathname)) {
        return;
    }

    event.respondWith(
        fetch(event.request)
            .then((response) => {
                // Mettre en cache les pages HTML et les ressources statiques
                if (response && response.status === 200) {
                    const url = new URL(event.request.url);
                    const isHtml = event.request.headers.get('accept')?.includes('text/html');
                    const isStatic = url.pathname.startsWith('/build/');

                    if (isHtml || isStatic) {
                        const responseClone = response.clone();
                        caches.open(CACHE_NAME).then((cache) => {
                            cache.put(event.request, responseClone);
                        });
                    }
                }
                return response;
            })
            .catch(() => {
                // Hors ligne : servir le cache si disponible, sinon offline.html
                return caches.match(event.request).then((cached) => {
                    if (cached) return cached;

                    // Pour les navigations HTML, retourner la page offline
                    if (event.request.headers.get('accept')?.includes('text/html')) {
                        return caches.match(OFFLINE_URL);
                    }
                });
            })
    );
});
