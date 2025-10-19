// EasyStock Service Worker
const CACHE_NAME = 'easystock-v1.0.2';
const STATIC_CACHE_NAME = 'easystock-static-v1.0.2';
const DYNAMIC_CACHE_NAME = 'easystock-dynamic-v1.0.2';

// Ressources à mettre en cache lors de l'installation
const STATIC_ASSETS = [
    '/',
    '/login',
    '/dashboard',
    '/manifest.json',
    '/favicon.ico',
    '/favicon-16x16.png',
    '/favicon-32x32.png',
    '/favicon-192x192.png',
    '/apple-touch-icon.png',
    '/pwa-icon-512x512.png',
    '/images/EasyLogo.png',
    '/js/dashboard-common.js',
    '/css/app.css',
    // CDN resources
    'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
    'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',
    'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap',
    'https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css',
    'https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css'
];

// Ressources dynamiques à mettre en cache
const DYNAMIC_ASSETS = [
    '/products',
    '/categories',
    '/invoices',
    '/clients',
    '/fournisseurs'
];

// Installation du service worker
self.addEventListener('install', (event) => {
    console.log('[SW] Installation du service worker...');
    
    event.waitUntil(
        caches.open(STATIC_CACHE_NAME)
            .then((cache) => {
                console.log('[SW] Mise en cache des ressources statiques...');
                return cache.addAll(STATIC_ASSETS);
            })
            .then(() => {
                console.log('[SW] Installation terminée');
                return self.skipWaiting();
            })
            .catch((error) => {
                console.error('[SW] Erreur lors de l\'installation:', error);
            })
    );
});

// Activation du service worker
self.addEventListener('activate', (event) => {
    console.log('[SW] Activation du service worker...');
    
    event.waitUntil(
        caches.keys()
            .then((cacheNames) => {
                return Promise.all(
                    cacheNames.map((cacheName) => {
                        if (cacheName !== STATIC_CACHE_NAME && cacheName !== DYNAMIC_CACHE_NAME) {
                            console.log('[SW] Suppression de l\'ancien cache:', cacheName);
                            return caches.delete(cacheName);
                        }
                    })
                );
            })
            .then(() => {
                console.log('[SW] Activation terminée');
                return self.clients.claim();
            })
    );
});

// Interception des requêtes
self.addEventListener('fetch', (event) => {
    const { request } = event;
    const url = new URL(request.url);
    
    // Stratégie pour les ressources statiques
    if (isStaticAsset(request.url)) {
        event.respondWith(
            caches.match(request)
                .then((cachedResponse) => {
                    if (cachedResponse) {
                        console.log('[SW] Ressource statique servie depuis le cache:', request.url);
                        return cachedResponse;
                    }
                    
                    return fetch(request)
                        .then((response) => {
                            // Mettre en cache les nouvelles ressources statiques
                            if (response.status === 200) {
                                const responseClone = response.clone();
                                caches.open(STATIC_CACHE_NAME)
                                    .then((cache) => {
                                        cache.put(request, responseClone);
                                    });
                            }
                            return response;
                        })
                        .catch(() => {
                            // Fallback pour les ressources critiques
                            if (request.url.includes('/dashboard') || request.url.includes('/login')) {
                                return caches.match('/');
                            }
                            return new Response('Ressource non disponible hors ligne', {
                                status: 503,
                                statusText: 'Service Unavailable'
                            });
                        });
                })
        );
    }
    
    // Stratégie pour les API et pages dynamiques
    else if (isApiRequest(request.url) || isPageRequest(request.url)) {
        event.respondWith(
            caches.open(DYNAMIC_CACHE_NAME)
                .then((cache) => {
                    return fetch(request)
                        .then((response) => {
                            // Mettre en cache les réponses réussies
                            if (response.status === 200) {
                                const responseClone = response.clone();
                                cache.put(request, responseClone);
                            }
                            return response;
                        })
                        .catch(() => {
                            // Essayer de servir depuis le cache
                            return cache.match(request)
                                .then((cachedResponse) => {
                                    if (cachedResponse) {
                                        console.log('[SW] Ressource dynamique servie depuis le cache:', request.url);
                                        return cachedResponse;
                                    }
                                    
                                    // Fallback pour les pages
                                    if (isPageRequest(request.url)) {
                                        return caches.match('/');
                                    }
                                    
                                    return new Response('Données non disponibles hors ligne', {
                                        status: 503,
                                        statusText: 'Service Unavailable'
                                    });
                                });
                        });
                })
        );
    }
});

// Fonction pour identifier les ressources statiques
function isStaticAsset(url) {
    return STATIC_ASSETS.some(asset => url.includes(asset)) ||
           url.includes('/css/') ||
           url.includes('/js/') ||
           url.includes('/images/') ||
           url.includes('cdnjs.cloudflare.com') ||
           url.includes('cdn.jsdelivr.net') ||
           url.includes('fonts.googleapis.com') ||
           url.includes('fonts.gstatic.com') ||
           url.includes('.css') ||
           url.includes('.js') ||
           url.includes('.png') ||
           url.includes('.jpg') ||
           url.includes('.jpeg') ||
           url.includes('.gif') ||
           url.includes('.svg') ||
           url.includes('.ico');
}

// Fonction pour identifier les requêtes API
function isApiRequest(url) {
    return url.includes('/api/') ||
           url.includes('/ajax/') ||
           url.endsWith('.json') ||
           (url.includes('127.0.0.1:8000') && url.includes('/api'));
}

// Fonction pour identifier les requêtes de pages
function isPageRequest(url) {
    return url.includes('/dashboard') ||
           url.includes('/products') ||
           url.includes('/categories') ||
           url.includes('/invoices') ||
           url.includes('/clients') ||
           url.includes('/fournisseurs') ||
           url.includes('/login') ||
           url.includes('/register');
}

// Gestion des messages du client
self.addEventListener('message', (event) => {
    if (event.data && event.data.type === 'SKIP_WAITING') {
        self.skipWaiting();
    }
    
    if (event.data && event.data.type === 'GET_VERSION') {
        event.ports[0].postMessage({
            version: CACHE_NAME
        });
    }
});

// Gestion des notifications push (pour futures fonctionnalités)
self.addEventListener('push', (event) => {
    if (event.data) {
        const data = event.data.json();
        const options = {
            body: data.body,
            icon: '/favicon-192x192.png',
            badge: '/favicon-32x32.png',
            vibrate: [100, 50, 100],
            data: {
                dateOfArrival: Date.now(),
                primaryKey: data.primaryKey || 1
            },
            actions: [
                {
                    action: 'explore',
                    title: 'Ouvrir EasyStock',
                    icon: '/favicon-32x32.png'
                },
                {
                    action: 'close',
                    title: 'Fermer',
                    icon: '/favicon-32x32.png'
                }
            ]
        };
        
        event.waitUntil(
            self.registration.showNotification(data.title, options)
        );
    }
});

// Gestion des clics sur les notifications
self.addEventListener('notificationclick', (event) => {
    event.notification.close();
    
    if (event.action === 'explore') {
        event.waitUntil(
            clients.openWindow('/dashboard')
        );
    } else if (event.action === 'close') {
        // Fermer la notification
        event.notification.close();
    } else {
        // Action par défaut
        event.waitUntil(
            clients.openWindow('/dashboard')
        );
    }
});

// Gestion des erreurs
self.addEventListener('error', (event) => {
    console.error('[SW] Erreur dans le service worker:', event.error);
});

self.addEventListener('unhandledrejection', (event) => {
    console.error('[SW] Promise rejetée non gérée:', event.reason);
});
