// Kill-switch service worker.
//
// The previous sw.js at this path was leftover Locanto code that intercepted
// fetches and rendered an iframe popup overlay. It was never wired up by the
// current Vue/Inertia codebase, but browsers that registered it before still
// serve cached content from it.
//
// This replacement does three things on activation:
//   1. Takes control of all open clients (claim).
//   2. Deletes every cache it can see (Cache Storage cleanup).
//   3. Unregisters itself, then forces a reload of any open windows so the
//      next request goes through the network without the old worker.
//
// After one more page load every browser that had the old worker will be clean.

self.addEventListener('install', () => {
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil((async () => {
        try {
            const cacheNames = await caches.keys();
            await Promise.all(cacheNames.map((name) => caches.delete(name)));
        } catch (e) {
            // best-effort cleanup
        }

        try {
            await self.registration.unregister();
        } catch (e) {
            // ignore
        }

        try {
            const clients = await self.clients.matchAll({ type: 'window' });
            for (const client of clients) {
                client.navigate(client.url);
            }
        } catch (e) {
            // ignore
        }
    })());
});

// Pass-through fetch: never serve cached content from this worker.
self.addEventListener('fetch', () => {});
