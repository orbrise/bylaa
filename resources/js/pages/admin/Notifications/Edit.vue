<template>
  <AdminLayout>
    <Head :title="`Edit ${notification.title} - Notifications`" />
    
    <div class="space-y-6">
      <!-- Breadcrumb -->
      <nav class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.notifications.index')" class="hover:text-gray-700 dark:hover:text-gray-300">
          Notifications
        </Link>
        <span>/</span>
        <Link :href="route('admin.notifications.show', { notification: notification.id })" class="hover:text-gray-700 dark:hover:text-gray-300">
          {{ notification.title }}
        </Link>
        <span>/</span>
        <span class="text-gray-700 dark:text-gray-300">Edit</span>
      </nav>

      <!-- Header -->
      <div>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Edit Notification</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
          Update notification information
        </p>
      </div>

      <!-- Form -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] p-6">
        <form @submit.prevent="submit" class="space-y-6">
          <!-- Title -->
          <div>
            <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Title *
            </label>
            <input
              id="title"
              v-model="form.title"
              type="text"
              required
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
              placeholder="Enter notification title"
            />
            <p v-if="form.errors.title" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ form.errors.title }}
            </p>
          </div>

          <!-- Message -->
          <div>
            <label for="message" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Message *
            </label>
            <textarea
              id="message"
              v-model="form.message"
              rows="6"
              required
              class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
              placeholder="Enter notification message"
            />
            <p v-if="form.errors.message" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ form.errors.message }}
            </p>
          </div>

          <!-- Type & Target Audience -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label for="type" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Type *
              </label>
              <select
                id="type"
                v-model="form.type"
                required
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
              >
                <option value="info">Info</option>
                <option value="success">Success</option>
                <option value="warning">Warning</option>
                <option value="error">Error</option>
                <option value="announcement">Announcement</option>
              </select>
              <p v-if="form.errors.type" class="mt-1 text-sm text-red-600 dark:text-red-400">
                {{ form.errors.type }}
              </p>
            </div>
            <div>
              <label for="target_audience" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Target Audience *
              </label>
              <select
                id="target_audience"
                v-model="form.target_audience"
                required
                @change="handleAudienceChange"
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
              >
                <option value="all">All Users</option>
                <option value="users">Website Users</option>
                <option value="admins">Admin Users</option>
                <option value="custom">Custom (Select Users)</option>
              </select>
              <p v-if="form.errors.target_audience" class="mt-1 text-sm text-red-600 dark:text-red-400">
                {{ form.errors.target_audience }}
              </p>
            </div>
          </div>

          <!-- Custom User Selection (if custom audience) -->
          <div v-if="form.target_audience === 'custom'">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Select Users
            </label>
            <div class="rounded-lg border border-gray-300 bg-white dark:border-gray-600 dark:bg-gray-700 p-4 max-h-60 overflow-y-auto">
              <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">
                Note: User selection will be implemented with a user picker component
              </p>
              <p class="text-xs text-gray-400 dark:text-gray-500">
                For now, you can manually enter user IDs in the format: [1, 2, 3]
              </p>
            </div>
          </div>

          <!-- Publishing Options -->
          <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Publishing Options</h3>
            
            <div class="space-y-4">
              <div class="flex items-center">
                <input
                  id="is_published"
                  v-model="form.is_published"
                  type="checkbox"
                  class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700"
                />
                <label for="is_published" class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                  Publish immediately
                </label>
              </div>

              <div v-if="form.is_published">
                <label for="scheduled_at" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                  Schedule for (optional)
                </label>
                <input
                  id="scheduled_at"
                  v-model="form.scheduled_at"
                  type="datetime-local"
                  class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
                />
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                  Leave empty to publish immediately, or set a future date to schedule
                </p>
              </div>
            </div>
          </div>

          <!-- Error Messages -->
          <div v-if="Object.keys(form.errors).length > 0" class="rounded-lg bg-red-50 border border-red-200 p-4 dark:bg-red-900/20 dark:border-red-800">
            <p class="text-sm text-red-800 dark:text-red-200 font-medium mb-2">Please fix the errors:</p>
            <ul class="text-sm text-red-700 dark:text-red-300 list-disc list-inside">
              <li v-for="(error, field) in form.errors" :key="field">{{ error }}</li>
            </ul>
          </div>

          <!-- Actions -->
          <div class="flex justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
            <Link
              :href="route('admin.notifications.show', { notification: notification.id })"
              class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-600"
            >
              Cancel
            </Link>
            <button
              type="submit"
              :disabled="form.processing"
              class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 disabled:opacity-50 dark:bg-brand-600 dark:hover:bg-brand-700"
            >
              <span v-if="form.processing" class="flex items-center">
                <svg class="animate-spin -ml-1 mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Updating...
              </span>
              <span v-else>Update Notification</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'

const { route } = useRoute()

interface Notification {
  id: number
  title: string
  message: string
  type: string
  target_audience: string
  target_user_ids: number[] | null
  is_published: boolean
  scheduled_at: string | null
}

interface Props {
  notification: Notification
}

const props = defineProps<Props>()

const formatDateTimeLocal = (dateString: string | null) => {
  if (!dateString) return ''
  const date = new Date(dateString)
  const year = date.getFullYear()
  const month = String(date.getMonth() + 1).padStart(2, '0')
  const day = String(date.getDate()).padStart(2, '0')
  const hours = String(date.getHours()).padStart(2, '0')
  const minutes = String(date.getMinutes()).padStart(2, '0')
  return `${year}-${month}-${day}T${hours}:${minutes}`
}

const form = useForm({
  title: props.notification.title,
  message: props.notification.message,
  type: props.notification.type,
  target_audience: props.notification.target_audience,
  target_user_ids: props.notification.target_user_ids || [],
  is_published: props.notification.is_published,
  scheduled_at: formatDateTimeLocal(props.notification.scheduled_at),
})

const handleAudienceChange = () => {
  if (form.target_audience !== 'custom') {
    form.target_user_ids = []
  }
}

const submit = () => {
  form.put(route('admin.notifications.update', { notification: props.notification.id }))
}
</script>

