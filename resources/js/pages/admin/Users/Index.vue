<template>
  <AdminLayout>
    <Head title="Admin Users" />

    <div class="space-y-6">
      <!-- Header -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xlarge font-semibold text-black-dark dark:text-white/90">Admin Users</h1>
          <p class=" text-small text-black-light dark:text-gray-400">
            Manage admin panel users
          </p>
        </div>
        <Link :href="route('admin.users.create')" class="px-4 py-2 text-small font-medium text-white bg-brand-500 rounded-md hover:bg-brand-600">
          Add Admin
        </Link>
      </div>

      <!-- Search -->
      <div class="flex items-center gap-4">
        <div class="flex-1">
          <input
            v-model="search"
            type="text"
            placeholder="Search admins by name or email..."
            class="w-full h-10 rounded-md border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
            @input="handleSearch"
          />
        </div>
      </div>

      <!-- Admins Table -->
      <div class="rounded-lg border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-gray-50 border-b dark:bg-gray-800/50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Name</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Email</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Roles</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Created</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
              <tr v-for="admin in admins.data" :key="admin.id" class="hover:bg-gray-50 dark:hover:bg-white/[0.03]">
                <td class="px-6 py-3 whitespace-nowrap">
                  <div class="flex items-center">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gray-100 dark:bg-gray-800">
                      <span class="text-sm font-medium text-gray-600 dark:text-gray-300">{{ getInitials(admin.name) }}</span>
                    </div>
                    <div class="ml-4">
                      <div class="text-sm font-medium text-gray-800 dark:text-white/90">{{ admin.name }}</div>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-3 whitespace-nowrap">
                  <div class="text-sm text-gray-500 dark:text-gray-400">{{ admin.email }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex flex-wrap gap-1">
                    <span
                      v-for="role in admin.roles"
                      :key="role.id"
                      class="px-2 py-1 text-xs font-medium rounded-full bg-purple-100 text-purple-700 dark:bg-purple-500/20 dark:text-purple-400"
                    >
                      {{ role.name }}
                    </span>
                    <span v-if="!admin.roles || admin.roles.length === 0" class="text-sm text-gray-400">No roles</span>
                  </div>
                </td>
                <td class="px-6 py-3 whitespace-nowrap">
                  <span :class="admin.is_active ? 'text-success-600 dark:text-success-400' : 'text-gray-400'" class="text-sm font-medium">
                    {{ admin.is_active ? 'Active' : 'Inactive' }}
                  </span>
                </td>
                <td class="px-6 py-3 whitespace-nowrap">
                  <div class="text-sm text-gray-500 dark:text-gray-400">{{ formatDate(admin.created_at) }}</div>
                </td>
                <td class="px-6 py-3 whitespace-nowrap text-right">
                  <div class="flex items-center justify-end gap-2">
                    <Link
                      :href="route('admin.users.show', { admin: admin.id })"
                      class="p-2 text-brand-500 hover:text-brand-600 hover:bg-brand-50 dark:text-brand-400 dark:hover:bg-brand-500/10 rounded-lg transition-colors"
                      title="View"
                    >
                      <EyeIcon class="w-5 h-5" />
                    </Link>
                    <Link
                      :href="route('admin.users.edit', { admin: admin.id })"
                      class="p-2 text-gray-500 hover:text-gray-600 hover:bg-gray-50 dark:hover:text-gray-300 dark:hover:bg-gray-500/10 rounded-lg transition-colors"
                      title="Edit"
                    >
                      <EditIcon class="w-5 h-5" />
                    </Link>
                    <button
                      @click="deleteAdmin(admin)"
                      class="p-2 text-red-500 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-500/10 rounded-lg transition-colors"
                      title="Delete"
                    >
                      <TrashIcon class="w-5 h-5" />
                    </button>
                  </div>
                </td>
              </tr>
              <tr v-if="admins.data.length === 0">
                <td colspan="6" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                  No admin users found
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div v-if="admins.links && admins.links.length > 3" class="px-6 py-4 border-t border-gray-200 dark:border-gray-800">
          <div class="flex items-center justify-between">
            <div class="text-sm text-gray-500 dark:text-gray-400">
              Showing {{ admins.from }} to {{ admins.to }} of {{ admins.total }} admins
            </div>
            <div class="flex gap-2">
              <Link
                v-for="link in admins.links"
                :key="link.label"
                :href="link.url || '#'"
                :class="[
                  'px-3 py-2 text-sm rounded-lg',
                  link.active
                    ? 'bg-brand-500 text-white'
                    : 'bg-white text-gray-700 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700',
                  !link.url && 'opacity-50 cursor-not-allowed'
                ]"
                v-html="link.label"
              />
            </div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'
import { useDebounceFn } from '@vueuse/core'
import { EyeIcon, EditIcon, TrashIcon } from '@/icons'

const { route } = useRoute()

interface Role {
  id: number
  name: string
}

interface Admin {
  id: number
  name: string
  email: string
  is_active: boolean
  created_at: string
  roles?: Role[]
}

interface Props {
  admins: {
    data: Admin[]
    links: Array<{ label: string; url: string | null; active: boolean }>
    from: number
    to: number
    total: number
  }
  filters: {
    search?: string
  }
}

const props = defineProps<Props>()

const search = ref(props.filters.search || '')

const handleSearch = useDebounceFn(() => {
  router.get(route('admin.users.index'), { search: search.value }, {
    preserveState: true,
    preserveScroll: true,
  })
}, 300)

const getInitials = (name: string) => {
  if (!name) return 'A'
  const parts = name.split(' ')
  if (parts.length >= 2) {
    return (parts[0][0] + parts[1][0]).toUpperCase()
  }
  return name.substring(0, 2).toUpperCase()
}

const formatDate = (date: string) => {
  if (!date) return ''
  const d = new Date(date)
  return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
}

const deleteAdmin = (admin: Admin) => {
  if (confirm(`Are you sure you want to delete "${admin.name}"? This action cannot be undone.`)) {
    router.delete(route('admin.users.destroy', { admin: admin.id }), {
      preserveScroll: true,
      onSuccess: () => {
        router.reload()
      },
    })
  }
}
</script>

