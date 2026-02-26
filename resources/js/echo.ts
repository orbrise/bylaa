/**
 * Laravel Echo + Reverb (real-time) bootstrap.
 * To enable real-time chat:
 * 1. Run: php artisan install:broadcasting
 * 2. Run: npm install laravel-echo pusher-js
 * 3. Add to .env: BROADCAST_CONNECTION=reverb, REVERB_APP_ID, REVERB_APP_KEY, REVERB_APP_SECRET
 * 4. Add VITE_* vars to .env (see .env.example after install:broadcasting)
 * 5. Import this file from app.ts: import './echo';
 * 6. Run: php artisan reverb:start
 */
const key = import.meta.env.VITE_REVERB_APP_KEY;
const host = import.meta.env.VITE_REVERB_HOST;
const port = import.meta.env.VITE_REVERB_PORT;
const scheme = import.meta.env.VITE_REVERB_SCHEME ?? 'https';

if (key && host) {
    import('laravel-echo')
        .then(({ default: Echo }) =>
            import('pusher-js').then(({ default: Pusher }) => {
                (window as unknown as { Pusher: unknown }).Pusher = Pusher;
                (window as unknown as { Echo: unknown }).Echo = new Echo({
                    broadcaster: 'reverb',
                    key,
                    wsHost: host,
                    wsPort: port ?? 80,
                    wssPort: port ?? 443,
                    forceTLS: scheme === 'https',
                    enabledTransports: ['ws', 'wss'],
                });
            })
        )
        .catch(() => {
            // laravel-echo or pusher-js not installed
        });
}
