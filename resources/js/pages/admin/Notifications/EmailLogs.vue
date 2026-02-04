<template>
  <AdminLayout>
    <Head title="Email Logs" />

    <div class="space-y-6">
      <!-- Breadcrumb -->
      <nav class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.notifications.index')" class="hover:text-gray-700 dark:hover:text-gray-300">
          Notifications
        </Link>
        <span>/</span>
        <span class="text-gray-700 dark:text-gray-300">Email Logs</span>
      </nav>

      <!-- Header -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Email Logs</h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Log of sent notification emails
          </p>
        </div>
        <Link
          :href="route('admin.notifications.create')"
          class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600"
        >
          Send Notification
        </Link>
      </div>

      <!-- Filters -->
      <div class="flex items-center gap-4">
        <select
          v-model="statusFilter"
          @change="handleFilter"
          class="h-9 rounded-lg border border-gray-300 bg-white px-4 py-1 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
        >
          <option value="">All Status</option>
          <option value="sent">Sent</option>
          <option value="failed">Failed</option>
        </select>
      </div>

      <!-- Logs Table -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-800/50">
              <tr>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Notification</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Recipient</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Sent At</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Error</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
              <tr v-for="log in logs.data" :key="log.id" class="hover:bg-gray-50 dark:hover:bg-white/5">
                <td class="px-4 py-3">
                  <div v-if="log.notification" class="text-sm font-medium text-gray-800 dark:text-white/90">{{ log.notification.title }}</div>
                  <span v-else class="text-sm text-gray-400">—</span>
                </td>
                <td class="px-4 py-3">
                  <div class="text-sm text-gray-800 dark:text-white/90">{{ log.email }}</div>
                  <div v-if="log.user" class="text-xs text-gray-500 dark:text-gray-400">{{ log.user.name }}</div>
                </td>
                <td class="px-4 py-3 whitespace-nowrap">
                  <span
                    :class="
                      log.status === 'sent'
                        ? 'bg-success-100 text-success-700 dark:bg-success-500/20 dark:text-success-400'
                        : 'bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-400'
                    "
                    class="px-2 py-1 text-xs font-medium rounded-full"
                  >
                    {{ log.status }}
                  </span>
                </td>
                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                  {{ formatDate(log.sent_at || log.created_at) }}
                </td>
                <td class="px-4 py-3">
                  <span v-if="log.error_message" class="text-sm text-red-600 dark:text-red-400">{{ log.error_message }}</span>
                  <span v-else class="text-gray-400">—</span>
                </td>
              </tr>
              <tr v-if="logs.data.length === 0">
                <td colspan="5" class="px-4 py-12 text-center text-gray-500 dark:text-gray-400">
                  No email logs found
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div v-if="logs.links && logs.links.length > 3" class="px-4 py-3 border-t border-gray-200 dark:border-gray-800">
          <div class="flex justify-between items-center">
            <div class="text-sm text-gray-500 dark:text-gray-400">
              Showing {{ logs.from }} to {{ logs.to }} of {{ logs.total }} logs
            </div>
            <div class="flex gap-2">
              <Link
                v-for="link in logs.links"
                :key="link.label"
                :href="link.url || '#'"
                :class="[
                  'px-3 py-2 text-sm rounded-lg',
                  link.active ? 'bg-brand-500 text-white' : 'bg-white text-gray-700 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700',
                  !link.url && 'opacity-50 cursor-not-allowed',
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

const { route } = useRoute()

interface Log {
  id: number
  email: string
  channel: string
  status: string
  error_message?: string
  sent_at?: string
  created_at: string
  notification?: { id: number; title: string }
  user?: { id: number; name: string; email: string }
}

interface Props {
  logs: {
    data: Log[]
    links: Array<{ label: string; url: string | null; active: boolean }>
    from: number
    to: number
    total: number
  }
  filters: { status?: string }
}

const props = defineProps<Props>()

const statusFilter = ref(props.filters.status || '')

function handleFilter() {
  router.get(route('admin.notifications.email-logs'), { status: statusFilter.value }, { preserveState: true })
}

function formatDate(date: string) {
  if (!date) return ''
  const d = new Date(date)
  return d.toLocaleString('en-US', {
    month: 'short',
    day: 'numeric',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  })
}
</script>
