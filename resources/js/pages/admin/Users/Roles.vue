<template>
  <AdminLayout>
    <Head title="Roles" />

    <div class="space-y-6">
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xlarge font-semibold text-black-dark dark:text-white/90">Roles</h1>
          <p class="text-small text-black-light dark:text-gray-400">
            Manage roles and permissions
          </p>
        </div>
        <Link
          v-if="can('Create Roles')"
          :href="route('admin.users.roles.create')"
          class="px-4 py-2 text-small font-medium text-white bg-brand-500 rounded-md hover:bg-brand-600"
        >
          Add Role
        </Link>
      </div>

      <div class="flex items-center gap-4">
        <div class="flex-1">
          <input
            v-model="search"
            type="text"
            placeholder="Search roles by name..."
            class="w-full h-9 rounded-md border border-gray-300 bg-transparent px-4 py-1 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-1 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
            @input="handleSearch"
          />
        </div>
      </div>

      <div class="rounded-lg border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-gray-50 border-b dark:bg-gray-800/50">
              <tr>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                  Role
                </th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                  Description
                </th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                  Permissions
                </th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                  Status
                </th>
                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                  Actions
                </th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
              <tr v-for="role in roles.data" :key="role.id" class="hover:bg-gray-50 dark:hover:bg-white/5">
                <td class="px-4 py-3 whitespace-nowrap">
                  <Link
                    :href="route('admin.users.roles.show', { role: role.id })"
                    class="text-sm font-medium text-gray-800 hover:text-brand-600 dark:text-white/90 dark:hover:text-brand-400"
                  >
                    {{ role.name }}
                  </Link>
                </td>
                <td class="px-4 py-3 max-w-md">
                  <p class="text-sm text-gray-500 dark:text-gray-400 line-clamp-2">
                    {{ role.description || '—' }}
                  </p>
                </td>
                <td class="px-4 py-3 whitespace-nowrap">
                  <span class="inline-flex items-center rounded-full bg-purple-100 px-2.5 py-0.5 text-xs font-medium text-purple-700 dark:bg-purple-500/20 dark:text-purple-400">
                    {{ role.permissions?.length || 0 }} permissions
                  </span>
                </td>
                <td class="px-4 py-3 whitespace-nowrap">
                  <span
                    :class="role.is_active ? 'text-success-600 dark:text-success-400' : 'text-gray-400'"
                    class="text-sm font-medium"
                  >
                    {{ role.is_active ? 'Active' : 'Inactive' }}
                  </span>
                </td>
                <td class="px-4 py-3 whitespace-nowrap text-right">
                  <div class="flex items-center justify-end gap-2">
                    <Link
                      :href="route('admin.users.roles.show', { role: role.id })"
                      class="p-2 text-brand-500 hover:text-brand-600 hover:bg-brand-50 dark:text-brand-400 dark:hover:bg-brand-500/10 rounded-lg transition-colors"
                      title="View"
                    >
                      <EyeIcon class="w-5 h-5" />
                    </Link>
                    <Link
                      v-if="can('Edit Roles')"
                      :href="route('admin.users.roles.edit', { role: role.id })"
                      class="p-2 text-gray-500 hover:text-gray-600 hover:bg-gray-50 dark:hover:text-gray-300 dark:hover:bg-gray-500/10 rounded-lg transition-colors"
                      title="Edit"
                    >
                      <EditIcon class="w-5 h-5" />
                    </Link>
                  </div>
                </td>
              </tr>
              <tr v-if="roles.data.length === 0">
                <td colspan="5" class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                  No roles found
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <div v-if="roles.links && roles.links.length > 3" class="px-4 py-3 border-t border-gray-200 dark:border-gray-800">
          <div class="flex items-center justify-between">
            <div class="text-sm text-gray-500 dark:text-gray-400">
              Showing {{ roles.from }} to {{ roles.to }} of {{ roles.total }} roles
            </div>
            <div class="flex gap-2">
              <Link
                v-for="link in roles.links"
                :key="link.label"
                :href="link.url || '#'"
                :class="[
                  'px-3 py-2 text-sm rounded-lg',
                  link.active
                    ? 'bg-brand-500 text-white'
                    : 'bg-white text-gray-700 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700',
                  !link.url && 'opacity-50 cursor-not-allowed',
                ]"
                v-html="link.label"
              />
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Create Role Modal -->
    <div
      v-if="showCreateRoleModal"
      class="fixed inset-0 z-[100000] flex items-center justify-center bg-black/50 px-4"
      @click.self="closeCreateRoleModal"
    >
      <div class="w-full max-w-lg rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Add Role</h3>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Create a new admin role.</p>

        <form class="mt-5 space-y-4" @submit.prevent="submitCreateRole">
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Role Name *</label>
            <input
              v-model="createRoleForm.name"
              type="text"
              class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-1 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
              placeholder="e.g. Content Manager"
            />
            <div v-if="createRoleForm.errors.name" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ createRoleForm.errors.name }}
            </div>
          </div>

          <div>
            <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Description</label>
            <textarea
              v-model="createRoleForm.description"
              rows="3"
              class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-1 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
              placeholder="Short description of this role"
            />
            <div v-if="createRoleForm.errors.description" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ createRoleForm.errors.description }}
            </div>
          </div>

          <label class="flex items-center gap-2">
            <input v-model="createRoleForm.is_active" type="checkbox" class="rounded border-gray-300 text-brand-500 focus:ring-brand-500" />
            <span class="text-sm text-gray-700 dark:text-gray-300">Active</span>
          </label>

          <div class="flex items-center justify-end gap-2 pt-2">
            <button
              type="button"
              @click="closeCreateRoleModal"
              class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700"
            >
              Cancel
            </button>
            <button
              type="submit"
              :disabled="createRoleForm.processing"
              class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 disabled:opacity-50"
            >
              <span v-if="createRoleForm.processing">Saving...</span>
              <span v-else>Create Role</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { Head, Link, router, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'
import { useDebounceFn } from '@vueuse/core'
import { useAdminPermission } from '@/composables/useAdminPermission'
import { EyeIcon, EditIcon } from '@/icons'

const { route } = useRoute()
const { can } = useAdminPermission()

interface Permission {
  id: number
  name: string
}

interface PermissionModule {
  key: string
  label: string
  permissions: Permission[]
}

interface Role {
  id: number
  name: string
  description: string | null
  is_active: boolean
  permissions?: Permission[]
}

interface Props {
  roles: {
    data: Role[]
    links: Array<{ label: string; url: string | null; active: boolean }>
    from: number
    to: number
    total: number
  }
  filters: {
    search?: string
  }
  permissionModules: PermissionModule[]
}

const props = defineProps<Props>()

const search = ref(props.filters.search || '')
const showCreateRoleModal = ref(false)
const createRoleForm = useForm({
  name: '',
  description: '',
  is_active: true,
  permission_ids: [] as number[],
})

const handleSearch = useDebounceFn(() => {
  router.get(route('admin.users.roles'), { search: search.value }, {
    preserveState: true,
    preserveScroll: true,
  })
}, 300)

const closeCreateRoleModal = () => {
  showCreateRoleModal.value = false
  createRoleForm.reset()
  createRoleForm.clearErrors()
}

const submitCreateRole = () => {
  createRoleForm.post(route('admin.users.roles.store'), {
    preserveScroll: true,
    onSuccess: () => {
      closeCreateRoleModal()
    },
  })
}
</script>
