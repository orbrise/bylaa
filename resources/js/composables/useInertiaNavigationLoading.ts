import { onMounted, onUnmounted, ref } from 'vue';
import { router } from '@inertiajs/vue3';

/**
 * True while an Inertia visit is in flight (navigation, reload, form visit, etc.).
 * Use for local overlays (e.g. main column only) instead of blocking the entire viewport.
 */
export function useInertiaNavigationLoading(): { isLoading: ReturnType<typeof ref<boolean>> } {
    const isLoading = ref(false);
    let removeListeners: Array<() => void> = [];

    onMounted(() => {
        const endLoading = (): void => {
            isLoading.value = false;
        };

        removeListeners = [
            router.on('start', () => {
                isLoading.value = true;
            }),
            router.on('finish', endLoading),
            router.on('cancel', endLoading),
            router.on('error', endLoading),
            router.on('invalid', endLoading),
            router.on('exception', endLoading),
        ];
    });

    onUnmounted(() => {
        removeListeners.forEach((off) => off());
        removeListeners = [];
    });

    return { isLoading };
}
