<template>
  <AdminLayout>
    <Head :title="`Edit ${post.title} - Blog`" />

    <div class="space-y-6">
      <nav class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.blogs.index')" class="hover:text-gray-700 dark:hover:text-gray-300">
          Blog
        </Link>
        <span>/</span>
        <Link :href="route('admin.blogs.show', { blog_post: post.id })" class="hover:text-gray-700 dark:hover:text-gray-300">
          {{ post.title }}
        </Link>
        <span>/</span>
        <span class="text-gray-700 dark:text-gray-300">Edit</span>
      </nav>

      <div>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Edit blog post</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
          Update content, SEO, or replace the featured image.
        </p>
      </div>

      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
        <form @submit.prevent="submit" class="space-y-6">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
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
                  placeholder="Post title"
                />
                <p v-if="form.errors.title" class="mt-1 text-sm text-red-600 dark:text-red-400">
                  {{ form.errors.title }}
                </p>
              </div>

              <div>
                <label for="slug" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                  Slug (optional — auto from title)
                </label>
                <input
                  id="slug"
                  v-model="form.slug"
                  type="text"
                  class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                  placeholder="post-slug"
                />
                <p v-if="form.errors.slug" class="mt-1 text-sm text-red-600 dark:text-red-400">
                  {{ form.errors.slug }}
                </p>
              </div>

              <div>
                <label for="blog_category_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                  Category
                </label>
                <select
                  id="blog_category_id"
                  v-model="form.blog_category_id"
                  class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
                >
                  <option value="">No category</option>
                  <option v-for="category in categories" :key="category.id" :value="category.id">
                    {{ category.name }}
                  </option>
                </select>
                <p v-if="form.errors.blog_category_id" class="mt-1 text-sm text-red-600 dark:text-red-400">
                  {{ form.errors.blog_category_id }}
                </p>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                  Tags
                </label>
                <div class="space-y-3">
                  <TagInput
                    v-model="form.tags"
                    :options="tagOptions.map((tag) => tag.name)"
                    placeholder="Select existing tags or type new tag"
                  />
                  <p class="text-xs text-gray-500 dark:text-gray-400">
                    Press Enter to add typed tags.
                  </p>
                  <p v-if="form.errors.tags" class="text-sm text-red-600 dark:text-red-400">
                    {{ form.errors.tags }}
                  </p>
                </div>
              </div>

              <div>
                <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                  Description
                </label>
                <textarea
                  id="description"
                  v-model="form.description"
                  rows="4"
                  class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                  placeholder="Short summary"
                />
                <p v-if="form.errors.description" class="mt-1 text-sm text-red-600 dark:text-red-400">
                  {{ form.errors.description }}
                </p>
              </div>

              <div>
                <label for="author_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                  Author name <span class="font-normal text-gray-400">(optional)</span>
                </label>
                <input
                  id="author_name"
                  v-model="form.author_name"
                  type="text"
                  maxlength="255"
                  class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                  placeholder="Shown on featured cards"
                />
                <p v-if="form.errors.author_name" class="mt-1 text-sm text-red-600 dark:text-red-400">
                  {{ form.errors.author_name }}
                </p>
              </div>

              <div>
                <label for="body" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                  Body
                </label>
                <RichTextEditor v-model="form.body" placeholder="Article content..." />
                <p v-if="form.errors.body" class="mt-1 text-sm text-red-600 dark:text-red-400">
                  {{ form.errors.body }}
                </p>
              </div>
            </div>

            <div class="lg:col-span-4 space-y-6">
              <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/30 p-4">
                <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4">Featured image</h3>
                <div v-if="post.featured_image_url" class="mb-3">
                  <img
                    :src="post.featured_image_url"
                    alt=""
                    class="w-full rounded-lg border border-gray-200 dark:border-gray-600 object-cover max-h-48"
                  />
                  <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Current image. Choose a file below to replace.</p>
                </div>
                <input
                  id="featured_image"
                  type="file"
                  accept="image/jpeg,image/png,image/webp,image/gif"
                  class="block w-full text-sm text-gray-600 dark:text-gray-300 file:mr-4 file:rounded-lg file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-brand-700 hover:file:bg-brand-100 dark:file:bg-brand-500/20 dark:file:text-brand-200"
                  @change="onFile"
                />
                <p v-if="limitsHint" class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ limitsHint }}</p>
                <p v-if="form.errors.featured_image" class="mt-1 text-sm text-red-600 dark:text-red-400">
                  {{ form.errors.featured_image }}
                </p>
              </div>

              <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/30 p-4">
                <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4">SEO</h3>
                <div class="space-y-4">
                  <div>
                    <label for="meta_title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                      Meta title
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
                      Meta description
                    </label>
                    <textarea
                      id="meta_description"
                      v-model="form.meta_description"
                      rows="3"
                      maxlength="500"
                      class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                      placeholder="SEO description"
                    />
                  </div>
                </div>
              </div>

              <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/30 p-4">
                <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-1">Visibility</h3>
                <p class="text-xs text-gray-500 dark:text-gray-400 mb-3">
                  Draft = hidden on the public blog. Live = visible where posts are listed.
                </p>
                <div
                  class="flex items-center justify-between gap-3 rounded-lg border border-gray-200 bg-white/80 p-3 dark:border-gray-600 dark:bg-gray-900/40"
                >
                  <span class="text-sm font-medium text-gray-800 dark:text-white/90">Live on site</span>
                  <button
                    type="button"
                    role="switch"
                    :aria-checked="form.is_published"
                    class="relative h-6 w-11 shrink-0 rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-brand-500/40"
                    :class="form.is_published ? 'bg-brand-500' : 'bg-gray-300 dark:bg-gray-600'"
                    @click="form.is_published = !form.is_published"
                  >
                    <span
                      class="absolute top-0.5 left-0.5 block h-5 w-5 rounded-full bg-white shadow transition-transform duration-200"
                      :class="form.is_published ? 'translate-x-5' : 'translate-x-0'"
                    />
                  </button>
                </div>
                <div class="mt-3">
                  <label for="published_at" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Go-live date <span class="font-normal text-gray-400">(optional)</span>
                  </label>
                  <input
                    id="published_at"
                    v-model="form.published_at"
                    type="datetime-local"
                    class="w-full h-10 rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
                  />
                </div>
                <div
                  class="mt-3 flex items-center justify-between gap-3 rounded-lg border border-gray-200 bg-white/80 p-3 dark:border-gray-600 dark:bg-gray-900/40"
                >
                  <span class="text-sm font-medium text-gray-800 dark:text-white/90">Featured post</span>
                  <button
                    type="button"
                    role="switch"
                    :aria-checked="form.is_featured"
                    class="relative h-6 w-11 shrink-0 rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-brand-500/40"
                    :class="form.is_featured ? 'bg-brand-500' : 'bg-gray-300 dark:bg-gray-600'"
                    @click="form.is_featured = !form.is_featured"
                  >
                    <span
                      class="absolute top-0.5 left-0.5 block h-5 w-5 rounded-full bg-white shadow transition-transform duration-200"
                      :class="form.is_featured ? 'translate-x-5' : 'translate-x-0'"
                    />
                  </button>
                </div>
              </div>
            </div>
          </div>

          <div v-if="Object.keys(form.errors).length > 0" class="rounded-lg bg-red-50 border border-red-200 p-4 dark:bg-red-900/20 dark:border-red-800">
            <p class="text-sm text-red-800 dark:text-red-200 font-medium mb-2">Please fix the errors:</p>
            <ul class="text-sm text-red-700 dark:text-red-300 list-disc list-inside">
              <li v-for="(error, field) in form.errors" :key="field">{{ error }}</li>
            </ul>
          </div>

          <div class="flex justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
            <Link
              :href="route('admin.blogs.show', { blog_post: post.id })"
              class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-600"
            >
              Cancel
            </Link>
            <button
              type="submit"
              :disabled="form.processing"
              class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 disabled:opacity-50 dark:bg-brand-600 dark:hover:bg-brand-700"
            >
              {{ form.processing ? 'Saving…' : 'Update post' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { Head, Link, useForm, usePage } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'
import RichTextEditor from '@/components/admin/RichTextEditor.vue'
import TagInput from '@/components/admin/forms/FormElements/TagInput.vue'

const { route } = useRoute()
const page = usePage()

interface BlogPost {
  id: number
  title: string
  slug: string
  blog_category_id: number | ''
  category?: { id: number; name: string } | null
  description: string | null
  author_name?: string | null
  body: string | null
  meta_title: string | null
  meta_description: string | null
  is_published: boolean
  is_featured: boolean
  tags?: Array<{ id: number; name: string }>
  published_at: string | null
  featured_image_url: string | null
}

interface CategoryOption {
  id: number
  name: string
}

interface TagOption {
  id: number
  name: string
}

interface Props {
  post: BlogPost
  categories: CategoryOption[]
  tagOptions: TagOption[]
  selectedTags: string[]
}

const props = defineProps<Props>()

const limitsHint = computed(() => {
  const g = (page.props as { mediaLimits?: { general?: { max_size_mb?: number } } }).mediaLimits?.general
  if (!g?.max_size_mb) return ''
  return `Max ${g.max_size_mb} MB. New uploads are optimized.`
})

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

const form = useForm<{
  title: string
  slug: string
  blog_category_id: number | ''
  description: string
  author_name: string
  body: string
  tags: string[]
  meta_title: string
  meta_description: string
  is_published: boolean
  is_featured: boolean
  published_at: string
  featured_image: File | null
}>({
  title: props.post.title,
  slug: props.post.slug || '',
  blog_category_id: props.post.blog_category_id ?? '',
  description: props.post.description || '',
  author_name: props.post.author_name || '',
  body: props.post.body || '',
  tags: props.selectedTags || [],
  meta_title: props.post.meta_title || '',
  meta_description: props.post.meta_description || '',
  is_published: props.post.is_published,
  is_featured: props.post.is_featured,
  published_at: formatDateTimeLocal(props.post.published_at),
  featured_image: null,
})

const onFile = (e: Event) => {
  const input = e.target as HTMLInputElement
  form.featured_image = input.files?.[0] ?? null
}

const submit = () => {
  const opts = form.featured_image ? { forceFormData: true } : {}
  form.put(route('admin.blogs.update', { blog_post: props.post.id }), opts)
}
</script>
