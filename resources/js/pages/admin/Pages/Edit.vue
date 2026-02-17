<template>
  <AdminLayout>
    <Head :title="`Edit ${page.title} - Pages`" />
    
    <div class="space-y-6">
      <!-- Breadcrumb -->
      <nav class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.pages.index')" class="hover:text-gray-700 dark:hover:text-gray-300">
          Pages
        </Link>
        <span>/</span>
        <Link :href="route('admin.pages.show', { page: page.id })" class="hover:text-gray-700 dark:hover:text-gray-300">
          {{ page.title }}
        </Link>
        <span>/</span>
        <span class="text-gray-700 dark:text-gray-300">Edit</span>
      </nav>

      <!-- Header -->
      <div>
        <div class="flex items-center gap-3 flex-wrap">
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Edit Page</h1>
          <span v-if="page.is_default && page.usage_label" class="inline-flex items-center rounded-md bg-amber-100 px-2.5 py-1 text-sm font-medium text-amber-800 dark:bg-amber-900/30 dark:text-amber-300">
            Used for: {{ page.usage_label }}
          </span>
        </div>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
          Update page information. Title and meta are used on the website for this page.
        </p>
      </div>

      <!-- Form -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
        <form @submit.prevent="submit" class="space-y-6">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Left: 8 columns - Main content -->
            <div class="lg:col-span-8 space-y-6">
              <div>
                <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                  Title *
                </label>
                <input
                  id="title"
                  v-model="form.title"
                  type="text"
                  required
                  class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                  placeholder="Enter page title"
                />
                <p v-if="form.errors.title" class="mt-1 text-sm text-red-600 dark:text-red-400">
                  {{ form.errors.title }}
                </p>
              </div>

              <div>
                <label for="slug" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                  Slug (leave blank to auto-generate)
                </label>
                <input
                  id="slug"
                  v-model="form.slug"
                  type="text"
                  class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                  placeholder="page-slug"
                />
                <p v-if="form.errors.slug" class="mt-1 text-sm text-red-600 dark:text-red-400">
                  {{ form.errors.slug }}
                </p>
              </div>

              <div>
                <label for="excerpt" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                  Excerpt
                </label>
                <textarea
                  id="excerpt"
                  v-model="form.excerpt"
                  rows="3"
                  maxlength="500"
                  class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                  placeholder="Short description (max 500 characters)"
                />
                <p v-if="form.errors.excerpt" class="mt-1 text-sm text-red-600 dark:text-red-400">
                  {{ form.errors.excerpt }}
                </p>
              </div>

              <div>
                <label for="content" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                  Content
                </label>
                <RichTextEditor
                  v-model="form.content"
                  placeholder="Enter page content..."
                />
                <p v-if="form.errors.content" class="mt-1 text-sm text-red-600 dark:text-red-400">
                  {{ form.errors.content }}
                </p>
              </div>
            </div>

            <!-- Right: 4 columns - SEO & Settings -->
            <div class="lg:col-span-4 space-y-6">
              <!-- SEO Settings -->
              <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/30 p-4">
                <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4">SEO Settings</h3>
                <div class="space-y-4">
                  <div>
                    <label for="meta_title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                      Meta Title
                    </label>
                    <input
                      id="meta_title"
                      v-model="form.meta_title"
                      type="text"
                      maxlength="255"
                      class="w-full h-10 rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                      placeholder="SEO title"
                    />
                  </div>
                  <div>
                    <label for="meta_description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                      Meta Description
                    </label>
                    <textarea
                      id="meta_description"
                      v-model="form.meta_description"
                      rows="3"
                      maxlength="500"
                      class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                      placeholder="SEO description (max 500 characters)"
                    />
                  </div>
                  <div>
                    <label for="meta_keywords" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                      Meta Keywords
                    </label>
                    <input
                      id="meta_keywords"
                      v-model="form.meta_keywords"
                      type="text"
                      maxlength="255"
                      class="w-full h-10 rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                      placeholder="keyword1, keyword2"
                    />
                  </div>
                </div>
              </div>

              <!-- Settings -->
              <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/30 p-4">
                <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4">Settings</h3>
                <div class="space-y-4">
                  <div class="flex items-center">
                    <input
                      id="is_default"
                      v-model="form.is_default"
                      type="checkbox"
                      class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700"
                    />
                    <label for="is_default" class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                      Default (system page)
                    </label>
                  </div>
                  <div class="flex items-center">
                    <input
                      id="is_active"
                      v-model="form.is_active"
                      type="checkbox"
                      class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700"
                    />
                    <label for="is_active" class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                      Active
                    </label>
                  </div>
                  <div class="flex items-center">
                    <input
                      id="is_published"
                      v-model="form.is_published"
                      type="checkbox"
                      class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700"
                    />
                    <label for="is_published" class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                      Published
                    </label>
                  </div>
                  <div>
                    <label for="sort_order" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                      Sort Order
                    </label>
                    <input
                      id="sort_order"
                      v-model.number="form.sort_order"
                      type="number"
                      min="0"
                      class="w-full h-10 rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                      placeholder="0"
                    />
                  </div>
                  <div>
                    <label for="published_at" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                      Published At
                    </label>
                    <input
                      id="published_at"
                      v-model="form.published_at"
                      type="datetime-local"
                      class="w-full h-10 rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
                    />
                  </div>
                </div>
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
              :href="route('admin.pages.show', { page: page.id })"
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
              <span v-else>Update Page</span>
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
import RichTextEditor from '@/components/admin/RichTextEditor.vue'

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
}

interface Props {
  page: Page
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
  title: props.page.title,
  slug: props.page.slug || '',
  content: props.page.content || '',
  excerpt: props.page.excerpt || '',
  meta_title: props.page.meta_title || '',
  meta_description: props.page.meta_description || '',
  meta_keywords: props.page.meta_keywords || '',
  is_active: props.page.is_active,
  is_published: props.page.is_published,
  is_default: props.page.is_default ?? false,
  sort_order: props.page.sort_order,
  published_at: formatDateTimeLocal(props.page.published_at),
})

const submit = () => {
  form.put(route('admin.pages.update', { page: props.page.id }))
}
</script>

