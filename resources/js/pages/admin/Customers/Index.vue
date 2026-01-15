<template>
  <AdminLayout>
    <Head title="Customers" />

    <div class="space-y-6">
      <!-- Header -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xlarge font-semibold text-black-dark dark:text-white/90">Customers</h1>
          <p class=" text-sm text-black-light dark:text-gray-400">
            Manage website customers (users)
          </p>
        </div>
      </div>

      <!-- Search and Filters -->
      <div class="flex items-center gap-4">
        <div class="flex-1">
          <input
            v-model="search"
            type="text"
            placeholder="Search customers by name or email..."
            class="w-full h-9 rounded-lg border border-gray-300 bg-transparent px-4 py-1 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
            @input="handleSearch"
          />
        </div>
      </div>

      <!-- Customers Table -->
      <div class="rounded-lg border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-gray-50 border-b dark:bg-gray-800/50">
              <tr>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Name</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Email</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Ads Count</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Joined</th>
                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
              <tr v-for="customer in customers?.data || []" :key="customer.id" class="hover:bg-gray-50 dark:hover:bg-white/[0.03]">
                <td class="px-4 py-1 whitespace-nowrap">
                  <div class="flex items-center">
                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-gray-100 dark:bg-gray-800">
                      <span class="text-small font-medium text-black-light dark:text-gray-300">{{ getInitials(customer.name) }}</span>
                    </div>
                    <div class="ml-2">
                      <div class="text-small font-medium text-black-dark dark:text-white/90">{{ customer.name }}</div>
                    </div>
                  </div>
                </td>
                <td class="px-4 py-1 whitespace-nowrap">
                  <div class="text-sm text-black-light dark:text-gray-400">{{ customer.email }}</div>
                </td>
                <td class="px-4 py-1 whitespace-nowrap">
                  <span class="text-sm text-black-light dark:text-white/90">{{ customer.ads_count || 0 }}</span>
                </td>
                <td class="px-4 py-1 whitespace-nowrap">
                  <div class="text-sm text-black-light dark:text-gray-400">{{ formatDate(customer.created_at) }}</div>
                </td>
                <td class="px-4 py-1 whitespace-nowrap text-right">
                  <div class="flex items-center justify-end gap-2">
                    <Link
                      :href="route('admin.customers.show', { customer: customer.id })"
                      class="p-2 text-brand-500 hover:text-brand-600 hover:bg-brand-50 dark:text-brand-400 dark:hover:bg-brand-500/10 rounded-lg transition-colors"
                      title="View"
                    >
                      <EyeIcon class="w-5 h-5" />
                    </Link>
                  </div>
                </td>
              </tr>
              <tr v-if="!customers?.data || customers.data.length === 0">
                <td colspan="5" class="px-4 py-1 text-center text-gray-500 dark:text-gray-400">
                  No customers found
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div v-if="customers?.links && customers.links.length > 3" class="px-4 py-1 border-t border-gray-200 dark:border-gray-800">
          <div class="flex items-center justify-between">
            <div class="text-sm text-gray-500 dark:text-gray-400">
              Showing {{ customers?.from || 0 }} to {{ customers?.to || 0 }} of {{ customers?.total || 0 }} customers
            </div>
            <div class="flex gap-2">
              <Link
                v-for="link in customers?.links || []"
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
import { EyeIcon } from '@/icons'

const { route } = useRoute()

interface Customer {
  id: number
  name: string
  email: string
  created_at: string
  ads_count?: number
}

interface Props {
  customers?: {
    data: Customer[]
    links: Array<{ label: string; url: string | null; active: boolean }>
    from: number
    to: number
    total: number
  }
  filters?: {
    search?: string
  }
}

const props = withDefaults(defineProps<Props>(), {
  customers: () => ({
    data: [],
    links: [],
    from: 0,
    to: 0,
    total: 0,
  }),
  filters: () => ({}),
})

const search = ref(props.filters.search || '')

const handleSearch = useDebounceFn(() => {
  router.get(route('admin.customers.index'), { search: search.value }, {
    preserveState: true,
    preserveScroll: true,
  })
}, 300)

const getInitials = (name: string) => {
  if (!name) return 'C'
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
</script>

