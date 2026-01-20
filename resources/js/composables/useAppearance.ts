import { onMounted, ref } from 'vue';

type Appearance = 'light' | 'dark' | 'system';

export function updateTheme(value: Appearance) {
    if (typeof window === 'undefined') {
        return;
    }

    // DARK MODE PERMANENTLY DISABLED FOR ALL PAGES
    // Always remove dark class and ensure light mode
    document.documentElement.classList.remove('dark');
    document.documentElement.classList.add('light');
    return;
    
    // Old code - disabled
    /*
    if (value === 'system') {
        const mediaQueryList = window.matchMedia(
            '(prefers-color-scheme: dark)',
        );
        const systemTheme = mediaQueryList.matches ? 'dark' : 'light';

        document.documentElement.classList.toggle(
            'dark',
            systemTheme === 'dark',
        );
    } else {
        document.documentElement.classList.toggle('dark', value === 'dark');
    }
    */
}

const setCookie = (name: string, value: string, days = 365) => {
    if (typeof document === 'undefined') {
        return;
    }

    const maxAge = days * 24 * 60 * 60;

    document.cookie = `${name}=${value};path=/;max-age=${maxAge};SameSite=Lax`;
};

const mediaQuery = () => {
    if (typeof window === 'undefined') {
        return null;
    }

    return window.matchMedia('(prefers-color-scheme: dark)');
};

const getStoredAppearance = () => {
    if (typeof window === 'undefined') {
        return null;
    }

    return localStorage.getItem('appearance') as Appearance | null;
};

const handleSystemThemeChange = () => {
    // DARK MODE PERMANENTLY DISABLED FOR ALL PAGES
    // Always force light mode - ignore system theme changes
    if (typeof window !== 'undefined') {
        document.documentElement.classList.remove('dark');
        document.documentElement.classList.add('light');
        console.log('[useAppearance] System theme change ignored - forcing light mode');
    }
    return;
    
    // Old code - disabled
    /*
    const currentAppearance = getStoredAppearance();
    updateTheme(currentAppearance || 'system');
    */
};

export function initializeTheme() {
    if (typeof window === 'undefined') {
        return;
    }

    // DARK MODE PERMANENTLY DISABLED FOR ALL PAGES
    // Always force light mode
    document.documentElement.classList.remove('dark');
    document.documentElement.classList.add('light');
    return;
    
    // Old code - disabled
    /*
    const savedAppearance = getStoredAppearance();
    updateTheme(savedAppearance || 'system');
    mediaQuery()?.addEventListener('change', handleSystemThemeChange);
    */
}

const appearance = ref<Appearance>('system');

export function useAppearance() {
    onMounted(() => {
        const savedAppearance = localStorage.getItem(
            'appearance',
        ) as Appearance | null;

        if (savedAppearance) {
            appearance.value = savedAppearance;
        }
    });

    function updateAppearance(value: Appearance) {
        appearance.value = value;

        // Store in localStorage for client-side persistence...
        localStorage.setItem('appearance', value);

        // Store in cookie for SSR...
        setCookie('appearance', value);

        updateTheme(value);
    }

    return {
        appearance,
        updateAppearance,
    };
}
