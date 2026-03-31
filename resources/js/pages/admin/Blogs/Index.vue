<template>
  <AdminLayout>
    <Head title="Blog" />

    <div class="space-y-6">
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Blog</h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Manage all blog posts
          </p>
        </div>
        <Link
          :href="route('admin.blogs.create')"
          class="px-2 py-2 text-xs text-white bg-brand-500 rounded-lg hover:bg-brand-600"
        >
          Create post
        </Link>
      </div>

      <div class="flex items-center gap-4">
        <div class="flex-1">
          <input
            v-model="search"
            type="text"
            placeholder="Search blog posts by title or description..."
            class="w-full h-9 rounded-lg border border-gray-300 bg-transparent px-2 py-1 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-1 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
            @input="handleSearch"
          />
        </div>
        <select
          v-model="statusFilter"
          class="h-9 rounded-lg border border-gray-300 bg-transparent px-2 py-1 text-sm text-gray-800 focus:border-brand-300 focus:outline-hidden focus:ring-1 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
          @change="handleFilter"
        >
          <option value="">All Status</option>
          <option value="published">Published</option>
          <option value="draft">Draft</option>
        </select>
        <select
          v-model.number="perPage"
          class="h-9 rounded-lg border border-gray-300 bg-transparent px-2 py-1 text-sm text-gray-800 focus:border-brand-300 focus:outline-hidden focus:ring-1 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
          @change="handlePerPage"
        >
          <option :value="10">10 / page</option>
          <option :value="15">15 / page</option>
          <option :value="25">25 / page</option>
          <option :value="50">50 / page</option>
        </select>
      </div>

      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-800/50">
              <tr>
                <th class="px-2 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider w-12">
                  <input type="checkbox" class="rounded border-gray-300 text-brand-500 focus:ring-brand-500" />
                </th>
                <th class="px-2 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                  Date
                </th>
                <th class="px-2 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                  Title
                </th>
                <th class="px-2 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                  Category
                </th>
                <th class="px-2 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                  Picture
                </th>
                <th class="px-2 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                  Live on site
                </th>
                <th class="px-2 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                  Actions
                </th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
              <tr v-for="post in posts.data" :key="post.id" class="hover:bg-gray-50 dark:hover:bg-white/5">
                <td class="px-2 py-3">
                  <input type="checkbox" class="rounded border-gray-300 text-brand-500 focus:ring-brand-500" />
                </td>
                <td class="px-2 py-3 whitespace-nowrap">
                  <div class="text-xs text-gray-500 dark:text-gray-400">
                    {{ formatDate(post.created_at) }}
                  </div>
                </td>
                <td class="px-2 py-3">
                  <div>
                    <Link
                      :href="route('admin.blogs.show', { blog_post: post.id })"
                      class="text-xs text-brand-500 hover:text-brand-600 dark:text-brand-400 dark:hover:text-brand-300"
                    >
                      {{ post.title }}
                    </Link>
                    <div class="mt-0.5 text-xs text-gray-400 dark:text-gray-500 font-mono">
                      /{{ post.slug }}
                    </div>
                  </div>
                </td>
                <td class="px-2 py-3 whitespace-nowrap">
                  <span class="text-xs text-gray-600 dark:text-gray-300">
                    {{ post.category?.name || '-' }}
                  </span>
                </td>
                <td class="px-2 py-3">
                  <div v-if="post.featured_image_url" class="h-16 w-16 overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-800">
                    <img
                      :src="post.featured_image_url"
                      :alt="post.title"
                      class="h-full w-full object-cover"
                    />
                  </div>
                  <div
                    v-else
                    class="flex h-16 w-16 items-center justify-center rounded-lg bg-gray-100 dark:bg-gray-800"
                  >
                    <span class="px-1 text-center text-xs text-gray-400">No image</span>
                  </div>
                </td>
                <td class="px-2 py-3 whitespace-nowrap">
                  <div class="flex items-center gap-2">
                    <button
                      type="button"
                      role="switch"
                      :aria-checked="post.is_published"
                      :aria-label="post.is_published ? 'Turn off live' : 'Turn on live'"
                      :disabled="togglingId === post.id"
                      class="relative h-6 w-11 shrink-0 rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-brand-500/40 disabled:opacity-50"
                      :class="post.is_published ? 'bg-brand-500' : 'bg-gray-200 dark:bg-gray-600'"
                      @click="togglePublished(post)"
                    >
                      <span
                        class="absolute top-0.5 left-0.5 block h-5 w-5 rounded-full bg-white shadow transition-transform duration-200"
                        :class="post.is_published ? 'translate-x-5' : 'translate-x-0'"
                      />
                    </button>
                    <span class="text-xs text-gray-500 dark:text-gray-400">
                      {{ post.is_published ? 'Live' : 'Draft' }}
                    </span>
                    <span
                      v-if="post.is_featured"
                      class="inline-flex items-center rounded-md border border-brand-200 bg-brand-50 px-2 py-0.5 text-[10px] font-medium text-brand-700 dark:border-brand-700/50 dark:bg-brand-900/30 dark:text-brand-300"
                    >
                      Featured
                    </span>
                  </div>
                </td>
                <td class="px-2 py-3 whitespace-nowrap text-right">
                  <div class="flex items-center justify-end gap-2">
                    <Link
                      :href="route('admin.blogs.show', { blog_post: post.id })"
                      class="flex items-center gap-1.5 rounded-lg bg-brand-500 px-3 py-1.5 text-xs text-white transition-colors hover:bg-brand-600"
                      title="View"
                    >
                      <EyeIcon class="h-4 w-4" />
                      View
                    </Link>
                    <Link
                      :href="route('admin.blogs.edit', { blog_post: post.id })"
                      class="flex items-center gap-1.5 rounded-lg bg-purple-500 px-3 py-1.5 text-xs text-white transition-colors hover:bg-purple-600"
                      title="Edit"
                    >
                      <EditIcon class="h-4 w-4" />
                      Edit
                    </Link>
                    <button
                      type="button"
                      class="flex items-center gap-1.5 rounded-lg bg-red-500 px-3 py-1.5 text-xs text-white transition-colors hover:bg-red-600"
                      title="Delete"
                      @click="deletePost(post)"
                    >
                      <TrashIcon class="h-4 w-4" />
                      Delete
                    </button>
                  </div>
                </td>
              </tr>
              <tr v-if="posts.data.length === 0">
                <td colspan="7" class="px-2 py-8 text-center text-gray-500 dark:text-gray-400">
                  No posts found
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <div
          v-if="posts.total > 0"
          class="border-t border-gray-200 px-2 py-3 dark:border-gray-800"
        >
          <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="text-sm text-gray-500 dark:text-gray-400">
              Showing {{ posts.from ?? 0 }} to {{ posts.to ?? 0 }} of {{ posts.total }} posts
              <span v-if="posts.last_page && posts.last_page > 1" class="text-gray-400 dark:text-gray-500">
                (page {{ posts.current_page ?? 1 }} of {{ posts.last_page }})
              </span>
            </div>
            <div
              v-if="posts.last_page && posts.last_page > 1 && posts.links?.length"
              class="flex flex-wrap gap-2"
            >
              <Link
                v-for="link in posts.links"
                :key="`${link.label}-${link.url || ''}`"
                :href="link.url || '#'"
                :class="[
                  'rounded-lg px-3 py-2 text-sm',
                  link.active
                    ? 'bg-brand-500 text-white'
                    : 'bg-white text-gray-700 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700',
                  !link.url && 'cursor-not-allowed opacity-50',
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
import { ref, watch } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'
import { useDebounceFn } from '@vueuse/core'
import { EyeIcon, EditIcon, TrashIcon } from '@/icons'

const { route } = useRoute()

interface BlogPostRow {
  id: number
  title: string
  slug: string
  is_published: boolean
  is_featured: boolean
  created_at: string
  featured_image_url?: string | null
  category?: { id: number; name: string } | null
}

interface Props {
  posts: {
    data: BlogPostRow[]
    links: Array<{ label: string; url: string | null; active: boolean }>
    from: number | null
    to: number | null
    total: number
    current_page?: number
    last_page?: number
    per_page?: number
  }
  filters: {
    search?: string
    status?: string
    per_page?: number | string
  }
}

const props = defineProps<Props>()

const search = ref(props.filters.search || '')
const statusFilter = ref(props.filters.status || '')
const perPage = ref(Number(props.filters.per_page) || Number(props.posts.per_page) || 10)
const togglingId = ref<number | null>(null)

watch(
  () => props.posts.per_page,
  (v) => {
    const n = Number(v)
    if (!Number.isNaN(n) && n > 0) {
      perPage.value = n
    }
  },
)

const indexQuery = () => ({
  search: search.value,
  status: statusFilter.value,
  per_page: perPage.value,
})

const handleSearch = useDebounceFn(() => {
  router.get(route('admin.blogs.index'), { ...indexQuery(), page: 1 }, {
    preserveState: true,
    preserveScroll: true,
  })
}, 300)

const handleFilter = () => {
  router.get(route('admin.blogs.index'), { ...indexQuery(), page: 1 }, {
    preserveState: true,
    preserveScroll: true,
  })
}

const handlePerPage = () => {
  router.get(route('admin.blogs.index'), { ...indexQuery(), page: 1 }, {
    preserveState: true,
    preserveScroll: true,
  })
}

const formatDate = (dateString: string) => {
  if (!dateString) return '-'
  const date = new Date(dateString)
  const year = date.getFullYear()
  const month = String(date.getMonth() + 1).padStart(2, '0')
  const day = String(date.getDate()).padStart(2, '0')
  const hours = String(date.getHours()).padStart(2, '0')
  const minutes = String(date.getMinutes()).padStart(2, '0')
  return `${year}-${month}-${day} ${hours}:${minutes}`
}

const deletePost = (post: BlogPostRow) => {
  if (confirm(`Are you sure you want to delete "${post.title}"?`)) {
    router.delete(route('admin.blogs.destroy', { blog_post: post.id }), {
      preserveScroll: true,
    })
  }
}

const togglePublished = (post: BlogPostRow) => {
  if (togglingId.value !== null) {
    return
  }
  togglingId.value = post.id
  router.patch(
    route('admin.blogs.publish-status', { blog_post: post.id }),
    { is_published: !post.is_published },
    {
      preserveScroll: true,
      onFinish: () => {
        togglingId.value = null
      },
    },
  )
}
</script>
