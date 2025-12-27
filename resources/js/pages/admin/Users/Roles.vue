<template>
  <AdminLayout>
    <Head title="Roles" />
    
    <div class="space-y-6">
      <!-- Header -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Roles</h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Manage admin roles and permissions
          </p>
        </div>
        <button class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600">
          Add Role
        </button>
      </div>

      <!-- Search -->
      <div class="flex items-center gap-4">
        <div class="flex-1">
          <input
            v-model="search"
            type="text"
            placeholder="Search roles..."
            class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
            @input="handleSearch"
          />
        </div>
      </div>

      <!-- Roles Grid -->
      <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
        <div
          v-for="role in roles.data"
          :key="role.id"
          class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]"
        >
          <div class="flex items-start justify-between">
            <div class="flex-1">
              <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">{{ role.name }}</h3>
              <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ role.description || 'No description' }}</p>
              <div class="mt-4">
                <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                  <span>{{ role.permissions?.length || 0 }} permissions</span>
                  <span>•</span>
                  <span :class="role.is_active ? 'text-success-600 dark:text-success-400' : 'text-gray-400'">
                    {{ role.is_active ? 'Active' : 'Inactive' }}
                  </span>
                </div>
              </div>
            </div>
            <button class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" />
              </svg>
            </button>
          </div>
        </div>
        <div v-if="roles.data.length === 0" class="col-span-full text-center py-12 text-gray-500 dark:text-gray-400">
          No roles found
        </div>
      </div>

      <!-- Pagination -->
      <div v-if="roles.links && roles.links.length > 3" class="flex items-center justify-between">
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
              !link.url && 'opacity-50 cursor-not-allowed'
            ]"
            v-html="link.label"
          />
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

const { route } = useRoute()

interface Permission {
  id: number
  name: string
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
}

const props = defineProps<Props>()

const search = ref(props.filters.search || '')

const handleSearch = useDebounceFn(() => {
  router.get(route('admin.users.roles'), { search: search.value }, {
    preserveState: true,
    preserveScroll: true,
  })
}, 300)
</script>

