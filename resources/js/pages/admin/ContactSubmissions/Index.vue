<template>
  <AdminLayout>
    <Head title="Contact Submissions" />

    <div class="space-y-6">
      <!-- Header -->
      <div>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Contact Submissions</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
          View contact form submissions from the website
        </p>
      </div>

      <!-- Search -->
      <div class="flex items-center gap-4">
        <div class="flex-1">
          <input
            v-model="search"
            type="text"
            placeholder="Search by name, email, enquiry..."
            class="w-full h-9 rounded-lg border border-gray-300 bg-transparent px-4 py-1 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-1 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
            @input="handleSearch"
          />
        </div>
      </div>

      <!-- Submissions Table -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-800/50">
              <tr>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Name</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Email</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Enquiry</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Message</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Date</th>
                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
              <tr v-for="submission in submissions.data" :key="submission.id" class="hover:bg-gray-50 dark:hover:bg-white/5">
                <td class="px-4 py-1">
                  <div class="text-sm font-medium text-gray-800 dark:text-white/90">{{ submission.name }}</div>
                  <div v-if="submission.phone" class="text-xs text-gray-500 dark:text-gray-400">{{ submission.phone }}</div>
                </td>
                <td class="px-4 py-1">
                  <div class="text-sm text-gray-700 dark:text-gray-300">{{ submission.email }}</div>
                </td>
                <td class="px-4 py-1">
                  <div class="text-sm text-gray-600 dark:text-gray-400">{{ submission.enquiry || '—' }}</div>
                </td>
                <td class="px-4 py-1 max-w-xs">
                  <div class="text-sm text-gray-600 dark:text-gray-400 truncate" :title="submission.message">
                    {{ truncate(submission.message, 50) }}
                  </div>
                </td>
                <td class="px-4 py-1 whitespace-nowrap">
                  <div class="text-sm text-gray-500 dark:text-gray-400">{{ formatDate(submission.created_at) }}</div>
                </td>
                <td class="px-4 py-1 whitespace-nowrap text-right">
                  <Link
                    :href="route('admin.contact-submissions.show', { contactSubmission: submission.id })"
                    class="p-2 text-brand-500 hover:text-brand-600 hover:bg-brand-50 dark:text-brand-400 dark:hover:bg-brand-500/10 rounded-lg transition-colors"
                    title="View"
                  >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                  </Link>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        <div v-if="submissions.data.length === 0" class="px-4 py-12 text-center text-gray-500 dark:text-gray-400">
          No contact submissions found.
        </div>
        <div v-if="submissions.data.length > 0" class="border-t border-gray-200 dark:border-gray-800 px-4 py-2 flex items-center justify-between">
          <div class="text-sm text-gray-500 dark:text-gray-400">
            Showing {{ submissions.from }} to {{ submissions.to }} of {{ submissions.total }} results
          </div>
          <div class="flex gap-2">
            <Link
              v-for="link in submissions.links"
              :key="link.label"
              :href="link.url || '#'"
              :class="[
                'px-3 py-1 text-sm rounded',
                link.active
                  ? 'bg-brand-500 text-white'
                  : 'bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700',
                !link.url ? 'opacity-50 cursor-not-allowed' : ''
              ]"
            >
              <span v-html="link.label" />
            </Link>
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

const { route } = useRoute()

interface Submission {
  id: number
  name: string
  enquiry: string | null
  email: string
  phone: string | null
  message: string
  created_at: string
}

interface Props {
  submissions: {
    data: Submission[]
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
  router.get(route('admin.contact-submissions.index'), { search: search.value }, {
    preserveState: true,
    preserveScroll: true,
  })
}, 300)

const truncate = (str: string, len: number) => {
  if (!str) return ''
  return str.length <= len ? str : str.slice(0, len) + '...'
}

const formatDate = (date: string) => {
  if (!date) return ''
  const d = new Date(date)
  return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric', hour: '2-digit', minute: '2-digit' })
}
</script>
