<template>
  <AdminLayout>
    <Head :title="`${notification.title} - Notifications`" />
    
    <div class="space-y-6">
      <!-- Breadcrumb -->
      <nav class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.notifications.index')" class="hover:text-gray-700 dark:hover:text-gray-300">
          Notifications
        </Link>
        <span>/</span>
        <span class="text-gray-700 dark:text-gray-300">{{ notification.title }}</span>
      </nav>

      <!-- Header -->
      <div>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">{{ notification.title }}</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
          Notification details
        </p>
      </div>

      <!-- Notification Details -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
          <!-- Notification Information -->
          <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Notification Information</h2>
            <div class="space-y-4">
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Title</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ notification.title }}</p>
              </div>
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Message</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90 whitespace-pre-wrap">{{ notification.message }}</p>
              </div>
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Type</label>
                  <p class="mt-1">
                    <span :class="getTypeClass(notification.type)" class="px-2 py-1 text-xs font-medium rounded-full">
                      {{ notification.type }}
                    </span>
                  </p>
                </div>
                <div>
                  <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Target Audience</label>
                  <p class="mt-1">
                    <span class="px-2 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                      {{ notification.target_audience }}
                    </span>
                  </p>
                </div>
              </div>
              <div v-if="notification.target_audience === 'custom' && recipientUsers.length > 0" class="mt-4">
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Recipients ({{ recipientUsers.length }})</label>
                <div class="mt-2 rounded-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
                  <ul class="divide-y divide-gray-200 dark:divide-gray-700 max-h-60 overflow-y-auto">
                    <li
                      v-for="user in recipientUsers"
                      :key="user.id"
                      class="flex items-center justify-between px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-800/50"
                    >
                      <div>
                        <span class="text-sm font-medium text-gray-800 dark:text-white/90">{{ user.name }}</span>
                        <span v-if="user.email" class="ml-2 text-sm text-gray-500 dark:text-gray-400">{{ user.email }}</span>
                      </div>
                      <span class="text-xs text-gray-400 dark:text-gray-500">#{{ user.id }}</span>
                    </li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
          <!-- Status Info -->
          <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Status</h3>
            <div class="space-y-4">
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Published</label>
                <p class="mt-1">
                  <span :class="notification.is_published ? 'text-success-600 dark:text-success-400' : 'text-gray-400'" class="text-sm font-medium">
                    {{ notification.is_published ? 'Yes' : 'No' }}
                  </span>
                </p>
              </div>
              <div v-if="notification.scheduled_at">
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Scheduled At</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ formatDate(notification.scheduled_at) }}</p>
              </div>
              <div v-if="notification.published_at">
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Published At</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ formatDate(notification.published_at) }}</p>
              </div>
            </div>
          </div>

          <!-- Notification Info -->
          <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Notification Info</h3>
            <div class="space-y-4">
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Created</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ formatDate(notification.created_at) }}</p>
              </div>
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Last Updated</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ formatDate(notification.updated_at) }}</p>
              </div>
              <div v-if="notification.creator">
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Created By</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ notification.creator.name }}</p>
                <p v-if="notification.creator.email" class="text-xs text-gray-500 dark:text-gray-400">{{ notification.creator.email }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'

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
  published_at: string | null
  created_at: string
  updated_at: string
  creator?: Creator
}

interface RecipientUser {
  id: number
  name: string
  email?: string
}

interface Props {
  notification: Notification
  recipientUsers?: RecipientUser[]
}

const props = withDefaults(defineProps<Props>(), {
  recipientUsers: () => [],
})

const formatDate = (date: string) => {
  if (!date) return ''
  const d = new Date(date)
  return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric', hour: '2-digit', minute: '2-digit' })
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
</script>

