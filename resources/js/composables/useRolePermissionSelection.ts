import { computed, type Ref } from 'vue'

export interface PermissionItem {
    id: number
    name: string
}

export interface PermissionModule {
    key: string
    label: string
    permissions: PermissionItem[]
}

/**
 * Select / deselect all permissions globally or per module for role forms.
 */
export function useRolePermissionSelection(
    permissionModules: Ref<PermissionModule[]>,
    permissionIds: Ref<number[]>,
) {
    const allIdsFlat = computed(() =>
        permissionModules.value.flatMap((m) => m.permissions.map((p) => p.id)),
    )

    const isAllSelected = computed(() => {
        const ids = allIdsFlat.value
        if (ids.length === 0) {
            return false
        }
        const set = new Set(permissionIds.value)
        return ids.every((id) => set.has(id))
    })

    const toggleSelectAll = () => {
        const all = allIdsFlat.value
        if (all.length === 0) {
            return
        }
        if (isAllSelected.value) {
            const remove = new Set(all)
            permissionIds.value = permissionIds.value.filter((id) => !remove.has(id))
        } else {
            permissionIds.value = [...new Set([...permissionIds.value, ...all])]
        }
    }

    const moduleIds = (module: PermissionModule) => module.permissions.map((p) => p.id)

    const isModuleFullySelected = (module: PermissionModule) => {
        const mids = moduleIds(module)
        if (mids.length === 0) {
            return false
        }
        const set = new Set(permissionIds.value)
        return mids.every((id) => set.has(id))
    }

    const toggleModule = (module: PermissionModule) => {
        const mids = moduleIds(module)
        if (mids.length === 0) {
            return
        }
        if (isModuleFullySelected(module)) {
            const remove = new Set(mids)
            permissionIds.value = permissionIds.value.filter((id) => !remove.has(id))
        } else {
            permissionIds.value = [...new Set([...permissionIds.value, ...mids])]
        }
    }

    const selectAllLabel = computed(() => (isAllSelected.value ? 'Deselect all' : 'Select all'))

    const moduleToggleLabel = (module: PermissionModule) =>
        isModuleFullySelected(module) ? 'Deselect all' : 'Select all'

    return {
        allIdsFlat,
        isAllSelected,
        toggleSelectAll,
        isModuleFullySelected,
        toggleModule,
        selectAllLabel,
        moduleToggleLabel,
    }
}
