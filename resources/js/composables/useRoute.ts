import { usePage } from '@inertiajs/vue3'
import { computed } from 'vue'

/**
 * Composable to use Laravel route() helper in Vue components
 * 
 * @example
 * const { route } = useRoute()
 * const dashboardUrl = route('admin.dashboard')
 * 
 * @example With parameters
 * const { route } = useRoute()
 * const adUrl = route('ad.details', { slug: 'my-ad-title' })
 * const categoryUrl = route('category', { slug: 'electronics' })
 */
export function useRoute() {
    const page = usePage()

    const routes = computed(() => {
        const sharedRoutes = (page.props as any).routes || {}
        // Debug: Log routes on first access
        if (Object.keys(sharedRoutes).length > 0 && import.meta.env.DEV) {
            // console.log('Routes available:', Object.keys(sharedRoutes).slice(0, 10), '...')
        }
        return sharedRoutes
    })

    /**
     * Get route URL by name (similar to Laravel's route() helper)
     * @param name Route name (e.g., 'admin.dashboard', 'ad.details')
     * @param params Optional route parameters
     * @returns Route URL
     */
    const route = (name: string, params: Record<string, any> = {}): string => {
        const routeTemplate = routes.value[name]

        if (!routeTemplate) {
            console.warn(`Route "${name}" not found in shared routes`, {
                availableRoutes: Object.keys(routes.value),
                routes: routes.value
            })
            return '#'
        }

        // Replace route parameters in URL
        let url = routeTemplate

        // Ensure URL starts with / if it doesn't already
        if (!url.startsWith('/')) {
            url = '/' + url
        }

        // Handle parameters
        Object.keys(params).forEach(key => {
            const value = params[key]
            if (value !== null && value !== undefined) {
                // Replace required parameters {id}
                url = url.replace(`{${key}}`, String(value))
                // Replace optional parameters {slug?}
                url = url.replace(`{${key}?}`, String(value))
            }
        })

        // Remove any remaining optional parameters that weren't provided
        url = url.replace(/\{[^}]+\?}/g, '')

        // Remove any remaining required parameters (shouldn't happen, but handle gracefully)
        url = url.replace(/\{[^}]+\}/g, '')

        // Clean up double slashes and trailing slashes (except root)
        url = url.replace(/\/+/g, '/').replace(/\/$/, '') || '/'

        return url
    }

    /**
     * Check if a route exists
     * @param name Route name
     * @returns boolean
     */
    const hasRoute = (name: string): boolean => {
        return name in routes.value
    }

    return {
        route,
        hasRoute,
        routes: routes,
    }
}

