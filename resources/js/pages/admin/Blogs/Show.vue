<template>
  <AdminLayout>
    <Head :title="`${post.title} - Blog`" />

    <div class="space-y-4">
      <nav class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.blogs.index')" class="hover:text-gray-700 dark:hover:text-gray-300">
          Blog
        </Link>
        <span class="text-gray-300 dark:text-gray-600">/</span>
        <span class="text-gray-700 dark:text-gray-300 truncate max-w-[min(100%,12rem)] sm:max-w-md" :title="post.title">
          {{ post.title }}
        </span>
      </nav>

      <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div class="min-w-0 space-y-1">
          <div class="flex flex-wrap items-center gap-2">
            <h1 class="text-xl font-bold text-gray-800 dark:text-white/90 truncate">
              {{ post.title }}
            </h1>
            <span
              class="shrink-0 inline-flex items-center rounded-md border border-gray-200 bg-gray-50 px-2 py-0.5 text-xs font-medium text-gray-600 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300"
            >
              #{{ post.id }}
            </span>
            <span
              :class="
                post.is_published
                  ? 'bg-emerald-50 text-emerald-800 border-emerald-200 dark:bg-emerald-900/25 dark:text-emerald-300 dark:border-emerald-800/50'
                  : 'bg-amber-50 text-amber-900 border-amber-200 dark:bg-amber-900/20 dark:text-amber-200 dark:border-amber-800/40'
              "
              class="shrink-0 inline-flex items-center rounded-md border px-2 py-0.5 text-xs font-medium"
            >
              {{ post.is_published ? 'Published' : 'Draft' }}
            </span>
            <span
              v-if="post.is_featured"
              class="shrink-0 inline-flex items-center rounded-md border border-brand-200 bg-brand-50 px-2 py-0.5 text-xs font-medium text-brand-700 dark:border-brand-700/50 dark:bg-brand-900/30 dark:text-brand-300"
            >
              Featured
            </span>
          </div>
          <p class="text-xs text-gray-500 dark:text-gray-400">
            Slug: <span class="font-mono text-gray-700 dark:text-gray-300">{{ post.slug }}</span>
          </p>
        </div>
        <div class="flex flex-wrap items-center gap-2 shrink-0">
          <Link
            :href="route('admin.blogs.index')"
            class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
          >
            Back to list
          </Link>
          <Link
            :href="route('admin.blogs.edit', { blog_post: post.id })"
            class="rounded-lg bg-brand-500 px-3 py-2 text-xs font-medium text-white hover:bg-brand-600 dark:bg-brand-600 dark:hover:bg-brand-700"
          >
            Edit post
          </Link>
        </div>
      </div>

      <!-- items-start: avoid grid stretch so the short left column does not leave a dead zone under content -->
      <div class="grid grid-cols-1 gap-4 lg:grid-cols-3 lg:items-start">
        <div class="lg:col-span-2">
          <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-4 shadow-sm">
            <div class="mb-3 flex items-center justify-between gap-2">
              <h2 class="text-sm font-semibold text-gray-800 dark:text-white/90">Content</h2>
            </div>
            <div class="grid grid-cols-1 gap-3 text-xs sm:grid-cols-2 sm:gap-x-6">
              <div class="sm:col-span-2">
                <span class="text-gray-500 dark:text-gray-400">Description</span>
                <p class="mt-1 font-medium text-gray-800 dark:text-white/90 whitespace-pre-wrap leading-relaxed">
                  {{ post.description || '—' }}
                </p>
              </div>
              <div v-if="post.body" class="sm:col-span-2">
                <span class="text-gray-500 dark:text-gray-400">Body</span>
                <div
                  class="mt-2 rounded-lg border border-gray-100 bg-gray-50/80 p-4 dark:border-gray-700 dark:bg-gray-900/40 prose prose-sm max-w-none dark:prose-invert prose-headings:text-gray-800 dark:prose-headings:text-white/90"
                  v-html="post.body"
                />
              </div>
              <div v-else class="sm:col-span-2">
                <span class="text-gray-500 dark:text-gray-400">Body</span>
                <p class="mt-1 text-gray-400 dark:text-gray-500 italic">No body content yet.</p>
              </div>
            </div>

            <!-- SEO as a foot inside the same card: no second short box, no wasted vertical space -->
            <div class="mt-4 border-t border-gray-100 pt-4 dark:border-gray-800">
              <h3 class="mb-2 text-xs font-semibold uppercase tracking-wide text-gray-400 dark:text-gray-500">
                SEO
              </h3>
              <dl class="grid grid-cols-1 gap-x-6 gap-y-2 text-xs sm:grid-cols-2">
                <div>
                  <dt class="text-gray-500 dark:text-gray-400">Meta title</dt>
                  <dd class="mt-0.5 font-medium text-gray-800 dark:text-white/90">
                    {{ post.meta_title || '—' }}
                  </dd>
                </div>
                <div class="sm:col-span-2">
                  <dt class="text-gray-500 dark:text-gray-400">Meta description</dt>
                  <dd class="mt-0.5 font-medium leading-relaxed text-gray-800 dark:text-white/90">
                    {{ post.meta_description || '—' }}
                  </dd>
                </div>
              </dl>
            </div>

            <div class="mt-4 border-t border-gray-100 pt-4 dark:border-gray-800">
              <h3 class="mb-2 text-xs font-semibold uppercase tracking-wide text-gray-400 dark:text-gray-500">
                Tags
              </h3>
              <div v-if="post.tags?.length" class="flex flex-wrap gap-2">
                <span
                  v-for="tag in post.tags"
                  :key="tag.id"
                  class="inline-flex items-center rounded-md border border-brand-200 bg-brand-50 px-2 py-0.5 text-xs font-medium text-brand-700 dark:border-brand-700/50 dark:bg-brand-900/30 dark:text-brand-300"
                >
                  {{ tag.name }}
                </span>
              </div>
              <p v-else class="text-xs text-gray-400 dark:text-gray-500 italic">No tags</p>
            </div>
          </div>
        </div>

        <div class="space-y-4">
          <div
            v-if="post.featured_image_url"
            class="rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-4 shadow-sm overflow-hidden"
          >
            <h2 class="text-sm font-semibold text-gray-800 dark:text-white/90 mb-3">Featured image</h2>
            <div class="relative aspect-video w-full overflow-hidden rounded-lg bg-gray-100 ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700">
              <img
                :src="post.featured_image_url"
                alt=""
                class="h-full w-full object-cover"
              />
            </div>
          </div>

          <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-4 shadow-sm">
            <h2 class="text-sm font-semibold text-gray-800 dark:text-white/90 mb-3">Publishing</h2>
            <div class="space-y-3 text-xs">
              <div>
                <span class="text-gray-500 dark:text-gray-400">Status</span>
                <p class="mt-1">
                  <span
                    :class="
                      post.is_published
                        ? 'bg-emerald-50 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-300'
                        : 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400'
                    "
                    class="inline-flex rounded-md px-2 py-0.5 text-xs font-medium"
                  >
                    {{ post.is_published ? 'Live' : 'Draft' }}
                  </span>
                </p>
              </div>
              <div>
                <span class="text-gray-500 dark:text-gray-400">Category</span>
                <p class="mt-1 font-medium text-gray-800 dark:text-white/90">
                  {{ post.category?.name || '—' }}
                </p>
              </div>
              <div>
                <span class="text-gray-500 dark:text-gray-400">Published at</span>
                <p class="mt-1 font-medium text-gray-800 dark:text-white/90">
                  {{ post.published_at ? formatDate(post.published_at) : '—' }}
                </p>
              </div>
            </div>
          </div>

          <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-4 shadow-sm">
            <h2 class="text-sm font-semibold text-gray-800 dark:text-white/90 mb-3">Record</h2>
            <div class="space-y-3 text-xs">
              <div>
                <span class="text-gray-500 dark:text-gray-400">Created</span>
                <p class="mt-1 font-medium text-gray-800 dark:text-white/90">{{ formatDate(post.created_at) }}</p>
              </div>
              <div>
                <span class="text-gray-500 dark:text-gray-400">Last updated</span>
                <p class="mt-1 font-medium text-gray-800 dark:text-white/90">{{ formatDate(post.updated_at) }}</p>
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

interface BlogPost {
  id: number
  title: string
  slug: string
  blog_category_id: number | null
  category?: { id: number; name: string } | null
  tags?: Array<{ id: number; name: string }>
  description: string | null
  body: string | null
  meta_title: string | null
  meta_description: string | null
  is_published: boolean
  is_featured: boolean
  published_at: string | null
  featured_image_url: string | null
  created_at: string
  updated_at: string
}

interface Props {
  post: BlogPost
}

defineProps<Props>()

const formatDate = (date: string) => {
  if (!date) return ''
  const d = new Date(date)
  return d.toLocaleDateString('en-US', {
    month: 'short',
    day: 'numeric',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  })
}
</script>
