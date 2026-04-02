import { usePage } from '@inertiajs/vue3'
import { computed } from 'vue'

/**
 * RBAC helpers for the admin area (uses permissions shared from Laravel).
 */
export function useAdminPermission() {
    const page = usePage()

    const permissions = computed(() => (page.props as { adminPermissions?: string[] }).adminPermissions ?? [])

    const isSuperAdmin = computed(
        () => (page.props as { adminIsSuperAdmin?: boolean }).adminIsSuperAdmin ?? false,
    )

    const can = (permission: string): boolean =>
        isSuperAdmin.value || permissions.value.includes(permission)

    const canAny = (names: string[]): boolean =>
        isSuperAdmin.value || names.some((n) => permissions.value.includes(n))

    return { can, canAny, permissions, isSuperAdmin }
}
