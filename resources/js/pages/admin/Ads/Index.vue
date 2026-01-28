<template>
  <AdminLayout>
    <Head title="Ads" />
    
    <div class="space-y-6">
      <!-- Header -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Ads</h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Manage all advertisements
          </p>
        </div>
        <Link
          :href="route('admin.ads.create')"
          class="px-2 py-2 text-xs text-white bg-brand-500 rounded-lg hover:bg-brand-600"
        >
          Create Ad
        </Link>
      </div>

      <!-- Filters -->
      <div class="flex items-center gap-4">
        <div class="flex-1">
          <input
            v-model="search"
            type="text"
            placeholder="Search ads by title or description..."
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
          <option value="active">Active</option>
          <option value="pending">Pending</option>
          <option value="inactive">Inactive</option>
        </select>
      </div>

      <!-- Ads Table -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-800/50">
              <tr>
                <th class="px-2 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider w-12">
                  <input type="checkbox" class="rounded border-gray-300 text-brand-500 focus:ring-brand-500" />
                </th>
                <th class="px-2 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Date</th>
                <th class="px-2 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Title</th>
                <th class="px-2 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Picture</th>
                <th class="px-2 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">User Name</th>
                <th class="px-2 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">City</th>
                <th class="px-2 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Verified Email</th>
                <th class="px-2 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Reviewed</th>
                <th class="px-2 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
              <tr v-for="ad in ads.data" :key="ad.id" class="hover:bg-gray-50 dark:hover:bg-white/5">
                <td class="px-2 py-3">
                  <input type="checkbox" class="rounded border-gray-300 text-brand-500 focus:ring-brand-500" />
                </td>
                <td class="px-2 py-3 whitespace-nowrap">
                  <div class="text-xs text-gray-500 dark:text-gray-400">{{ formatDate(ad.created_at) }}</div>
                </td>
                <td class="px-2 py-3">
                  <div>
                    <Link 
                      :href="route('ad.details', { slug: ad.slug })" 
                      target="_blank"
                      class="text-xs text-brand-500 hover:text-brand-600 dark:text-brand-400 dark:hover:text-brand-300"
                    >
                      {{ ad.title }}
                    </Link>
                    <div class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">
                      {{ ad.images_count || 0 }} {{ (ad.images_count || 0) === 1 ? 'picture' : 'pictures' }}
                    </div>
                  </div>
                </td>
                <td class="px-2 py-3">
                  <div v-if="ad.images && ad.images.length > 0" class="w-16 h-16 rounded-lg overflow-hidden bg-gray-100 dark:bg-gray-800">
                    <img 
                      :src="ad.images[0].image_url" 
                      :alt="ad.images[0].alt_text || ad.title"
                      class="w-full h-full object-cover"
                    />
                  </div>
                  <div v-else class="w-16 h-16 rounded-lg bg-gray-100 dark:bg-gray-800 flex items-center justify-center">
                    <span class="text-xs text-gray-400">No image</span>
                  </div>
                </td>
                <td class="px-2 py-2 whitespace-nowrap">
                  <Link 
                    v-if="ad.user"
                    :href="route('admin.customers.show', { customer: ad.user.id })" 
                    class="text-sm text-brand-500 hover:text-brand-600 dark:text-brand-400 dark:hover:text-brand-300"
                  >
                    {{ ad.user.name }}
                  </Link>
                  <span v-else class="text-sm text-gray-500 dark:text-gray-400">-</span>
                </td>
                <td class="px-2 py-3 whitespace-nowrap">
                  <div class="text-sm text-gray-500 dark:text-gray-400">
                    <span v-if="ad.city">{{ ad.city }}</span>
                    <span v-else>-</span>
                  </div>
                </td>
                <td class="px-2 py-3 whitespace-nowrap">
                  <div class="relative inline-block w-11 h-6">
                    <div 
                      :class="[
                        'w-11 h-6 rounded-full transition-colors',
                        ad.user?.email_verified_at 
                          ? 'bg-brand-500' 
                          : 'bg-gray-200 dark:bg-gray-700'
                      ]"
                    >
                      <div 
                        :class="[
                          'absolute top-0.5 rounded-full h-5 w-5 bg-white transition-transform',
                          ad.user?.email_verified_at 
                            ? 'left-6' 
                            : 'left-0.5'
                        ]"
                      ></div>
                    </div>
                  </div>
                </td>
                <td class="px-2 py-3 whitespace-nowrap">
                  <div class="flex items-center">
                    <EyeIcon class="w-5 h-5 text-brand-500 dark:text-brand-400" />
                  </div>
                </td>
                <td class="px-2 py-3 whitespace-nowrap text-right">
                  <div class="flex items-center justify-end gap-2">
                    <Link 
                      :href="route('admin.ads.show', { ad: ad.id })" 
                      class="px-3 py-1.5 text-xs text-white bg-brand-500 hover:bg-brand-600 rounded-lg transition-colors flex items-center gap-1.5"
                      title="View"
                    >
                      <EyeIcon class="w-4 h-4" />
                      View
                    </Link>
                    <Link 
                      :href="route('admin.ads.edit', { ad: ad.id })" 
                      class="px-3 py-1.5 text-xs text-white bg-purple-500 hover:bg-purple-600 rounded-lg transition-colors flex items-center gap-1.5"
                      title="Edit"
                    >
                      <EditIcon class="w-4 h-4" />
                      Edit
                    </Link>
                    <button
                      @click="deleteAd(ad.id)"
                      class="px-3 py-1.5 text-xs text-white bg-red-500 hover:bg-red-600 rounded-lg transition-colors flex items-center gap-1.5"
                      title="Delete"
                    >
                      <TrashIcon class="w-4 h-4" />
                      Delete
                    </button>
                  </div>
                </td>
              </tr>
              <tr v-if="ads.data.length === 0">
                <td colspan="9" class="px-2 py-8 text-center text-gray-500 dark:text-gray-400">
                  No ads found
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div v-if="ads.links && ads.links.length > 3" class="px-2 py-1 border-t border-gray-200 dark:border-gray-800">
          <div class="flex items-center justify-between">
            <div class="text-sm text-gray-500 dark:text-gray-400">
              Showing {{ ads.from }} to {{ ads.to }} of {{ ads.total }} ads
            </div>
            <div class="flex gap-2">
              <Link
                v-for="link in ads.links"
                :key="link.label"
                :href="link.url || '#'"
                :class="[
                  'px-3 py-2 text-sm rounded-lg',
                  link.active
                    ? 'bg-brand-500 text-white'
                    : 'bg-white text-gray-700 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700',
                  !link.url && 'opacity-50 cursor-not-allowed'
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
import { useDebounceFn } from '@vueuse/core'
import { EyeIcon, EditIcon, TrashIcon } from '@/icons'

const { route } = useRoute()

interface User {
  id: number
  name: string
}

interface Category {
  id: number
  name: string
}

interface AdImage {
  id: number
  image_url: string
  alt_text?: string
  is_primary: boolean
}

interface Ad {
  id: number
  title: string
  slug: string
  price: string | number
  status: string
  views: number
  city?: string
  created_at: string
  images?: AdImage[]
  images_count?: number
  user?: User & {
    email_verified_at?: string | null
  }
  category?: Category
}

interface Props {
  ads: {
    data: Ad[]
    links: Array<{ label: string; url: string | null; active: boolean }>
    from: number
    to: number
    total: number
  }
  filters: {
    search?: string
    status?: string
    category_id?: number
  }
}

const props = defineProps<Props>()

const search = ref(props.filters.search || '')
const statusFilter = ref(props.filters.status || '')

const handleSearch = useDebounceFn(() => {
  router.get(route('admin.ads.index'), { search: search.value, status: statusFilter.value }, {
    preserveState: true,
    preserveScroll: true,
  })
}, 300)

const handleFilter = () => {
  router.get(route('admin.ads.index'), { search: search.value, status: statusFilter.value }, {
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

const deleteAd = (adId: number) => {
  if (confirm('Are you sure you want to delete this ad?')) {
    router.delete(route('admin.ads.destroy', { ad: adId }), {
      preserveScroll: true,
      onSuccess: () => {
        // Success handled by Inertia
      },
    })
  }
}

const getStatusClass = (status: string) => {
  const classes = {
    active: 'bg-success-100 text-success-700 dark:bg-success-500/20 dark:text-success-400',
    pending: 'bg-yellow-100 text-yellow-700 dark:bg-yellow-500/20 dark:text-yellow-400',
    inactive: 'bg-gray-100 text-gray-700 dark:bg-gray-500/20 dark:text-gray-400',
  }
  return classes[status as keyof typeof classes] || classes.pending
}
</script>

