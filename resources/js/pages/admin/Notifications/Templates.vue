<template>
  <AdminLayout>
    <Head title="Notification Templates" />

    <div class="space-y-6">
      <!-- Breadcrumb -->
      <nav class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.notifications.index')" class="hover:text-gray-700 dark:hover:text-gray-300">
          Notifications
        </Link>
        <span>/</span>
        <span class="text-gray-700 dark:text-gray-300">Templates</span>
      </nav>

      <!-- Header -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Notification Templates</h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Save and reuse notification messages as templates
          </p>
        </div>
        <Link
          :href="route('admin.notifications.create')"
          class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600"
        >
          Send Notification
        </Link>
      </div>

      <!-- Templates Table -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-800/50">
              <tr>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Name</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Title</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Preview</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Created</th>
                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
              <tr v-for="template in templates.data" :key="template.id" class="hover:bg-gray-50 dark:hover:bg-white/5">
                <td class="px-4 py-3">
                  <div class="text-sm font-medium text-gray-800 dark:text-white/90">{{ template.name }}</div>
                </td>
                <td class="px-4 py-3">
                  <div class="text-sm text-gray-800 dark:text-white/90">{{ template.title }}</div>
                </td>
                <td class="px-4 py-3">
                  <div class="text-sm text-gray-500 dark:text-gray-400 line-clamp-2">{{ stripHtml(template.message) }}</div>
                </td>
                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                  {{ formatDate(template.created_at) }}
                </td>
                <td class="px-4 py-3 whitespace-nowrap text-right">
                  <Link
                    :href="route('admin.notifications.create') + '?template=' + template.id"
                    class="p-2 text-brand-500 hover:text-brand-600 hover:bg-brand-50 dark:text-brand-400 dark:hover:bg-brand-500/10 rounded-lg transition-colors"
                    title="Use template"
                  >
                    Use
                  </Link>
                  <button
                    @click="deleteTemplate(template)"
                    class="p-2 text-red-500 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-500/10 rounded-lg transition-colors"
                    title="Delete"
                  >
                    Delete
                  </button>
                </td>
              </tr>
              <tr v-if="templates.data.length === 0">
                <td colspan="5" class="px-4 py-12 text-center text-gray-500 dark:text-gray-400">
                  No templates found. Save a message as template from the Send Notification page.
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div v-if="templates.links && templates.links.length > 3" class="px-4 py-3 border-t border-gray-200 dark:border-gray-800">
          <div class="flex justify-between items-center">
            <div class="text-sm text-gray-500 dark:text-gray-400">
              Showing {{ templates.from }} to {{ templates.to }} of {{ templates.total }} templates
            </div>
            <div class="flex gap-2">
              <Link
                v-for="link in templates.links"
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

interface Template {
  id: number
  name: string
  title: string
  message: string
  created_at: string
}

interface Props {
  templates: {
    data: Template[]
    links: Array<{ label: string; url: string | null; active: boolean }>
    from: number
    to: number
    total: number
  }
}

defineProps<Props>()

function stripHtml(html: string) {
  if (!html) return ''
  const tmp = document.createElement('div')
  tmp.innerHTML = html
  return tmp.textContent || tmp.innerText || ''
}

function formatDate(date: string) {
  if (!date) return ''
  const d = new Date(date)
  return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
}

function deleteTemplate(template: Template) {
  if (confirm(`Delete template "${template.name}"?`)) {
    router.delete(route('admin.notifications.templates.destroy', { template: template.id }), {
      preserveScroll: true,
      onSuccess: () => router.reload(),
    })
  }
}
</script>
