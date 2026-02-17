<template>
  <AdminLayout>
    <Head :title="`${page.title} - Pages`" />
    
    <div class="space-y-6">
      <!-- Breadcrumb -->
      <nav class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.pages.index')" class="hover:text-gray-700 dark:hover:text-gray-300">
          Pages
        </Link>
        <span>/</span>
        <span class="text-gray-700 dark:text-gray-300">{{ page.title }}</span>
      </nav>

      <!-- Header -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">{{ page.title }}</h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Page details
          </p>
        </div>
        <div class="flex gap-3">
          <Link
            :href="route('admin.pages.edit', { page: page.id })"
            class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 dark:bg-brand-600 dark:hover:bg-brand-700"
          >
            Edit Page
          </Link>
        </div>
      </div>

      <!-- Page Details -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
          <!-- Basic Information -->
          <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Page Information</h2>
            <div class="space-y-4">
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Title</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ page.title }}</p>
              </div>
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Slug</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ page.slug }}</p>
              </div>
              <div v-if="page.excerpt">
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Excerpt</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ page.excerpt }}</p>
              </div>
              <div v-if="page.content">
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase mb-2 block">Content</label>
                <div class="mt-1 p-4 bg-gray-50 dark:bg-gray-800 rounded-lg prose prose-sm max-w-none dark:prose-invert" v-html="page.content"></div>
              </div>
            </div>
          </div>

          <!-- SEO Information -->
          <div v-if="page.meta_title || page.meta_description || page.meta_keywords" class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">SEO Settings</h2>
            <div class="space-y-4">
              <div v-if="page.meta_title">
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Meta Title</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ page.meta_title }}</p>
              </div>
              <div v-if="page.meta_description">
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Meta Description</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ page.meta_description }}</p>
              </div>
              <div v-if="page.meta_keywords">
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Meta Keywords</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ page.meta_keywords }}</p>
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
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Default</label>
                <p class="mt-1">
                  <span :class="page.is_default ? 'text-emerald-600 dark:text-emerald-400' : 'text-gray-500 dark:text-gray-400'" class="text-sm font-medium">
                    {{ page.is_default ? 'Yes' : 'No' }}
                  </span>
                </p>
              </div>
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Active</label>
                <p class="mt-1">
                  <span :class="page.is_active ? 'text-success-600 dark:text-success-400' : 'text-gray-400'" class="text-sm font-medium">
                    {{ page.is_active ? 'Yes' : 'No' }}
                  </span>
                </p>
              </div>
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Published</label>
                <p class="mt-1">
                  <span :class="page.is_published ? 'text-success-600 dark:text-success-400' : 'text-gray-400'" class="text-sm font-medium">
                    {{ page.is_published ? 'Yes' : 'No' }}
                  </span>
                </p>
              </div>
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Sort Order</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ page.sort_order }}</p>
              </div>
            </div>
          </div>

          <!-- Page Info -->
          <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Page Info</h3>
            <div class="space-y-4">
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Created</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ formatDate(page.created_at) }}</p>
              </div>
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Last Updated</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ formatDate(page.updated_at) }}</p>
              </div>
              <div v-if="page.published_at">
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Published At</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ formatDate(page.published_at) }}</p>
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

interface Page {
  id: number
  title: string
  slug: string
  content: string | null
  excerpt: string | null
  meta_title: string | null
  meta_description: string | null
  meta_keywords: string | null
  is_active: boolean
  is_published: boolean
  is_default: boolean
  sort_order: number
  published_at: string | null
  created_at: string
  updated_at: string
}

interface Props {
  page: Page
}

const props = defineProps<Props>()

const formatDate = (date: string) => {
  if (!date) return ''
  const d = new Date(date)
  return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric', hour: '2-digit', minute: '2-digit' })
}
</script>

