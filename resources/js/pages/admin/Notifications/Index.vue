<template>
  <AdminLayout>
    <Head title="Notifications" />
    
    <div class="space-y-6">
      <!-- Header -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Notifications</h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Manage system notifications
          </p>
        </div>
        <div class="flex items-center gap-2">
          <Link
            :href="route('admin.notifications.email-logs')"
            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
          >
            Email Logs
          </Link>
          <Link
            :href="route('admin.notifications.templates')"
            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
          >
            Templates
          </Link>
          <Link :href="route('admin.notifications.create')" class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600">
            Send Notification
          </Link>
        </div>
      </div>

      <!-- Filters -->
      <div class="flex items-center gap-4">
        <div class="flex-1">
          <input
            v-model="search"
            type="text"
            placeholder="Search notifications..."
            class="w-full h-9 rounded-lg border border-gray-300 bg-transparent px-4 py-1 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-1 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
            @input="handleSearch"
          />
        </div>
        <select
          v-model="typeFilter"
          @change="handleFilter"
          class="h-9 rounded-lg border border-gray-300 bg-white px-4 py-1 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
        >
          <option value="">All Types</option>
          <option value="info">Info</option>
          <option value="success">Success</option>
          <option value="warning">Warning</option>
          <option value="error">Error</option>
          <option value="announcement">Announcement</option>
        </select>
        <select
          v-model="statusFilter"
          @change="handleFilter"
          class="h-9 rounded-lg border border-gray-300 bg-white px-4 py-1 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
        >
          <option value="">All Status</option>
          <option value="published">Published</option>
          <option value="draft">Draft</option>
          <option value="scheduled">Scheduled</option>
        </select>
      </div>

      <!-- Notifications Table -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-800/50">
              <tr>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Title</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Type</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Audience</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Created</th>
                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
              <tr v-for="notification in notifications.data" :key="notification.id" class="hover:bg-gray-50 dark:hover:bg-white/5">
                <td class="px-4 py-1">
                  <div class="text-sm font-medium text-gray-800 dark:text-white/90">{{ notification.title }}</div>
                  <div class="text-sm text-gray-500 dark:text-gray-400 line-clamp-1">{{ truncate(notification.message, 60) }}</div>
                </td>
                <td class="px-4 py-1 whitespace-nowrap">
                  <span :class="getTypeClass(notification.type)" class="px-2 py-1 text-xs font-medium rounded-full">
                    {{ notification.type }}
                  </span>
                </td>
                <td class="px-4 py-1 whitespace-nowrap">
                  <span class="px-2 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    {{ notification.target_audience }}
                  </span>
                </td>
                <td class="px-4 py-1 whitespace-nowrap">
                  <div class="flex flex-col gap-1">
                    <span :class="notification.is_published ? 'text-success-600 dark:text-success-400' : 'text-gray-400'" class="text-sm font-medium">
                      {{ notification.is_published ? 'Published' : 'Draft' }}
                    </span>
                    <span v-if="notification.scheduled_at" class="text-xs text-gray-500 dark:text-gray-400">
                      Scheduled: {{ formatDate(notification.scheduled_at) }}
                    </span>
                  </div>
                </td>
                <td class="px-4 py-1 whitespace-nowrap">
                  <div class="text-sm text-gray-500 dark:text-gray-400">{{ formatDate(notification.created_at) }}</div>
                  <div v-if="notification.creator" class="text-xs text-gray-400 dark:text-gray-500">
                    by {{ notification.creator.name }}
                  </div>
                </td>
                <td class="px-4 py-1 whitespace-nowrap text-right">
                  <div class="flex items-center justify-end gap-2">
                    <Link 
                      :href="route('admin.notifications.show', { notification: notification.id })" 
                      class="p-2 text-brand-500 hover:text-brand-600 hover:bg-brand-50 dark:text-brand-400 dark:hover:bg-brand-500/10 rounded-lg transition-colors"
                      title="View"
                    >
                      <EyeIcon class="w-5 h-5" />
                    </Link>
                    <button 
                      @click="deleteNotification(notification)"
                      class="p-2 text-red-500 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-500/10 rounded-lg transition-colors"
                      title="Delete"
                    >
                      <TrashIcon class="w-5 h-5" />
                    </button>
                  </div>
                </td>
              </tr>
              <tr v-if="notifications.data.length === 0">
                <td colspan="6" class="px-4 py-1 text-center text-gray-500 dark:text-gray-400">
                  No notifications found
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div v-if="notifications.links && notifications.links.length > 3" class="px-4 py-1 border-t border-gray-200 dark:border-gray-800">
          <div class="flex items-center justify-between">
            <div class="text-sm text-gray-500 dark:text-gray-400">
              Showing {{ notifications.from }} to {{ notifications.to }} of {{ notifications.total }} notifications
            </div>
            <div class="flex gap-2">
              <Link
                v-for="link in notifications.links"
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
import { EyeIcon, TrashIcon } from '@/icons'

const { route } = useRoute()

interface Creator {
  id: number
  name: string
  email?: string
}

interface Notification {
  id: number
  title: string
  message: string
  type: string
  target_audience: string
  is_published: boolean
  scheduled_at: string | null
  created_at: string
  creator?: Creator
}

interface Props {
  notifications: {
    data: Notification[]
    links: Array<{ label: string; url: string | null; active: boolean }>
    from: number
    to: number
    total: number
  }
  filters: {
    search?: string
    type?: string
    status?: string
  }
}

const props = defineProps<Props>()

const search = ref(props.filters.search || '')
const typeFilter = ref(props.filters.type || '')
const statusFilter = ref(props.filters.status || '')

const handleSearch = useDebounceFn(() => {
  router.get(route('admin.notifications.index'), {
    search: search.value,
    type: typeFilter.value,
    status: statusFilter.value,
  }, {
    preserveState: true,
    preserveScroll: true,
  })
}, 300)

const handleFilter = () => {
  router.get(route('admin.notifications.index'), {
    search: search.value,
    type: typeFilter.value,
    status: statusFilter.value,
  }, {
    preserveState: true,
    preserveScroll: true,
  })
}

const formatDate = (date: string) => {
  if (!date) return ''
  const d = new Date(date)
  return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
}

const truncate = (text: string, length: number) => {
  if (!text) return ''
  if (text.length <= length) return text
  return text.substring(0, length) + '...'
}

const getTypeClass = (type: string) => {
  const classes: Record<string, string> = {
    info: 'bg-blue-100 text-blue-700 dark:bg-blue-500/20 dark:text-blue-400',
    success: 'bg-success-100 text-success-700 dark:bg-success-500/20 dark:text-success-400',
    warning: 'bg-yellow-100 text-yellow-700 dark:bg-yellow-500/20 dark:text-yellow-400',
    error: 'bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-400',
    announcement: 'bg-purple-100 text-purple-700 dark:bg-purple-500/20 dark:text-purple-400',
  }
  return classes[type] || 'bg-gray-100 text-gray-700 dark:bg-gray-500/20 dark:text-gray-400'
}

const deleteNotification = (notification: Notification) => {
  if (confirm(`Are you sure you want to delete "${notification.title}"? This action cannot be undone.`)) {
    router.delete(route('admin.notifications.destroy', { notification: notification.id }), {
      preserveScroll: true,
      onSuccess: () => {
        router.reload()
      },
    })
  }
}
</script>

