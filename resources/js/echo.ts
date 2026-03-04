/**
 * Laravel Echo bootstrap for real-time chat (Pusher).
 * Set VITE_PUSHER_APP_KEY and VITE_PUSHER_APP_CLUSTER in .env, BROADCAST_CONNECTION=pusher.
 */
const pusherKey = import.meta.env.VITE_PUSHER_APP_KEY;
const pusherCluster = import.meta.env.VITE_PUSHER_APP_CLUSTER ?? 'ap2';

if (pusherKey && pusherCluster) {
    const csrfToken = () => document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]')?.content ?? '';
    import('laravel-echo')
        .then(({ default: Echo }) =>
            import('pusher-js').then(({ default: Pusher }) => {
                (window as unknown as { Pusher: unknown }).Pusher = Pusher;
                (window as unknown as { Echo: unknown }).Echo = new Echo({
                    broadcaster: 'pusher',
                    key: pusherKey,
                    cluster: pusherCluster,
                    forceTLS: true,
                    enabledTransports: ['ws', 'wss'],
                    authEndpoint: `${window.location.origin}/broadcasting/auth`,
                    auth: {
                        headers: {
                            'X-CSRF-TOKEN': csrfToken(),
                            Accept: 'application/json',
                        },
                    },
                });
            })
        )
        .catch(() => { });
}
