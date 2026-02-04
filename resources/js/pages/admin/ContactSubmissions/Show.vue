<template>
  <AdminLayout>
    <Head :title="`Contact from ${submission.name}`" />

    <div class="space-y-6">
      <!-- Breadcrumb -->
      <nav class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.contact-submissions.index')" class="hover:text-gray-700 dark:hover:text-gray-300">
          Contact Submissions
        </Link>
        <span>/</span>
        <span class="text-gray-700 dark:text-gray-300">{{ submission.name }}</span>
      </nav>

      <!-- Header -->
      <div>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Contact Submission</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
          Submitted {{ formatDate(submission.created_at) }}
        </p>
      </div>

      <!-- Submission Details -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
          <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Message</h2>
            <p class="text-sm text-gray-800 dark:text-white/90 whitespace-pre-wrap">{{ submission.message }}</p>
          </div>
        </div>
        <div class="space-y-6">
          <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Contact Details</h3>
            <div class="space-y-4">
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Name</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ submission.name }}</p>
              </div>
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Email</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">
                  <a :href="`mailto:${submission.email}`" class="text-brand-500 hover:underline">{{ submission.email }}</a>
                </p>
              </div>
              <div v-if="submission.phone">
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Phone</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">
                  <a :href="`tel:${submission.phone}`" class="text-brand-500 hover:underline">{{ submission.phone }}</a>
                </p>
              </div>
              <div v-if="submission.enquiry">
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Enquiry About</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ submission.enquiry }}</p>
              </div>
            </div>
          </div>
          <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
            <Link
              :href="route('admin.contact-submissions.index')"
              class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
              </svg>
              Back to list
            </Link>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'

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
  submission: Submission
}

defineProps<Props>()

const formatDate = (date: string) => {
  if (!date) return ''
  const d = new Date(date)
  return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric', hour: '2-digit', minute: '2-digit' })
}
</script>
