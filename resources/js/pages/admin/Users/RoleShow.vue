<template>
  <AdminLayout>
    <Head :title="`${role.name} - Roles`" />

    <div class="space-y-6">
      <nav class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.users.roles')" class="hover:text-gray-700 dark:hover:text-gray-300">
          Roles
        </Link>
        <span>/</span>
        <span class="text-gray-700 dark:text-gray-300">{{ role.name }}</span>
      </nav>

      <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div>
          <h1 class="text-2xlarge font-semibold text-black-dark dark:text-white/90">{{ role.name }}</h1>
          <p class="mt-1 max-w-2xl text-small text-black-light dark:text-gray-400">
            {{ role.description || 'No description.' }}
          </p>
          <div class="mt-3 flex flex-wrap items-center gap-3 text-sm">
            <span class="inline-flex items-center rounded-full bg-purple-100 px-2.5 py-0.5 text-xs font-medium text-purple-700 dark:bg-purple-500/20 dark:text-purple-400">
              {{ totalPermissions }} permission{{ totalPermissions === 1 ? '' : 's' }}
            </span>
            <span
              :class="role.is_active ? 'text-success-600 dark:text-success-400' : 'text-gray-400'"
              class="text-sm font-medium"
            >
              {{ role.is_active ? 'Active' : 'Inactive' }}
            </span>
          </div>
        </div>
        <div class="flex shrink-0 gap-2">
          <Link
            v-if="can('Edit Roles')"
            :href="route('admin.users.roles.edit', { role: role.id })"
            class="px-4 py-2 text-small font-medium text-white bg-brand-500 rounded-md hover:bg-brand-600"
          >
            Edit role
          </Link>
          <Link
            :href="route('admin.users.roles')"
            class="px-4 py-2 text-small font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:hover:bg-gray-800"
          >
            Back to roles
          </Link>
        </div>
      </div>

      <div
        v-if="assignedPermissionModules.length === 0"
        class="rounded-lg border border-gray-200 bg-white px-4 py-12 text-center text-sm text-gray-500 dark:border-gray-800 dark:bg-white/3 dark:text-gray-400"
      >
        No permissions are assigned to this role yet.
      </div>

      <div v-else class="space-y-4">
        <section
          v-for="module in assignedPermissionModules"
          :key="module.key || module.label"
          class="rounded-lg border border-gray-200 bg-white overflow-hidden dark:border-gray-800 dark:bg-white/3"
        >
          <div class="flex items-center justify-between gap-3 border-b border-gray-200 bg-gray-50 px-4 py-3 dark:border-gray-800 dark:bg-gray-800/50">
            <div>
              <h2 class="text-sm font-semibold text-gray-800 dark:text-white/90">{{ module.label }}</h2>
              <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                {{ module.permissions.length }} permission{{ module.permissions.length === 1 ? '' : 's' }}
              </p>
            </div>
          </div>
          <ul class="divide-y divide-gray-200 dark:divide-gray-800">
            <li
              v-for="perm in module.permissions"
              :key="perm.id"
              class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300"
            >
              <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-brand-500" />
              <span>{{ perm.name }}</span>
            </li>
          </ul>
        </section>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { Head, Link } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'
import { useAdminPermission } from '@/composables/useAdminPermission'

const { route } = useRoute()
const { can } = useAdminPermission()

interface PermissionItem {
  id: number
  name: string
}

interface PermissionModule {
  key: string
  label: string
  permissions: PermissionItem[]
}

interface RoleSummary {
  id: number
  name: string
  description: string | null
  is_active: boolean
  permission_ids: number[]
}

interface Props {
  role: RoleSummary
  permissionModules: PermissionModule[]
}

const props = defineProps<Props>()

const totalPermissions = computed(() =>
  props.role.permission_ids.length,
)

const assignedPermissionModules = computed(() =>
  props.permissionModules
    .map((module) => ({
      ...module,
      permissions: module.permissions.filter((permission) =>
        props.role.permission_ids.includes(permission.id),
      ),
    }))
    .filter((module) => module.permissions.length > 0),
)
</script>
