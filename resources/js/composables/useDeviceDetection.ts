import { ref, onMounted, onUnmounted } from 'vue';

/**
 * Composable for device detection using window width
 * Returns reactive isMobile state that updates on window resize
 *
 * @param breakpoint - Width breakpoint in pixels (default: 768px for md breakpoint)
 * @returns { isMobile } - Reactive boolean indicating if device is mobile
 *
 * @example
 * const { isMobile } = useDeviceDetection()
 * // isMobile.value will be true if window width < 768px
 */
export function useDeviceDetection(breakpoint: number = 768) {
    const updateIsMobile = () => {
        if (typeof window === 'undefined') return false;
        return window.innerWidth < breakpoint;
    };
    const isMobile = ref(updateIsMobile());

    const handleResize = () => {
        isMobile.value = updateIsMobile();
    };

    onMounted(() => {
        isMobile.value = updateIsMobile();
        window.addEventListener('resize', handleResize);
    });

    onUnmounted(() => {
        window.removeEventListener('resize', handleResize);
    });

    return {
        isMobile,
    };
}

