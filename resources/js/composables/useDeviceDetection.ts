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
    const isMobile = ref(false);

    const checkDevice = () => {
        isMobile.value = window.innerWidth < breakpoint;
    };

    onMounted(() => {
        checkDevice();
        window.addEventListener('resize', checkDevice);
    });

    onUnmounted(() => {
        window.removeEventListener('resize', checkDevice);
    });

    return {
        isMobile,
    };
}

