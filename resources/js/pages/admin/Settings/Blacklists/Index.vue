<template>
  <AdminLayout>
    <Head :title="pageTitle" />

    <div class="space-y-6 w-full min-w-0">
      <!-- Breadcrumb -->
      <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.settings.index')" class="hover:text-brand-500">Settings</Link>
        <span>/</span>
        <span class="text-gray-800 dark:text-white/90">Blacklists</span>
        <span>/</span>
        <span class="text-gray-800 dark:text-white/90">List</span>
      </div>

      <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Blacklists</h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Showing {{ blacklists.from ?? 0 }} to {{ blacklists.to ?? 0 }} of {{ blacklists.total ?? 0 }} entries
          </p>
        </div>
        <Link
          :href="route('admin.settings.blacklists.create')"
          class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          Add blacklist
        </Link>
      </div>

      <!-- Filters -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-4">
        <form @submit.prevent="applyFilters" class="flex flex-wrap items-end gap-4">
          <div>
            <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Type</label>
            <select
              v-model="filterType"
              class="h-10 rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            >
              <option value="">All</option>
              <option v-for="(label, value) in types" :key="value" :value="value">{{ label }}</option>
            </select>
          </div>
          <div>
            <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Entry</label>
            <input
              v-model="filterEntry"
              type="text"
              placeholder="Search entry..."
              class="h-10 min-w-[180px] rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 placeholder:text-gray-400 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-500"
            />
          </div>
          <div class="flex gap-2">
            <button
              type="submit"
              class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600"
            >
              Filter
            </button>
            <Link
              :href="route('admin.settings.blacklists.index')"
              class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600"
            >
              Reset
            </Link>
          </div>
        </form>
      </div>

      <!-- Bulk actions + per page -->
      <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-2">
          <button
            v-if="selectedIds.length > 0"
            type="button"
            @click="bulkDelete"
            :disabled="bulkDeleting"
            class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 disabled:opacity-50"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
            {{ bulkDeleting ? 'Deleting...' : 'Delete' }} ({{ selectedIds.length }})
          </button>
        </div>
        <select
          v-model="perPage"
          @change="applyPerPage"
          class="h-9 rounded-lg border border-gray-300 bg-white px-3 py-1 text-sm text-gray-800 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
        >
          <option :value="10">10 per page</option>
          <option :value="15">15 per page</option>
          <option :value="25">25 per page</option>
          <option :value="50">50 per page</option>
          <option :value="100">100 per page</option>
        </select>
      </div>

      <!-- Table -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-800/50">
              <tr>
                <th class="w-10 px-4 py-3">
                  <input
                    type="checkbox"
                    :checked="selectedIds.length === blacklists.data.length && blacklists.data.length > 0"
                    :indeterminate="selectedIds.length > 0 && selectedIds.length < blacklists.data.length"
                    @change="toggleSelectAll"
                    class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700"
                  />
                </th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Type</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Entry</th>
                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
              <tr v-for="item in blacklists.data" :key="item.id" class="hover:bg-gray-50 dark:hover:bg-white/5">
                <td class="px-4 py-3">
                  <input
                    type="checkbox"
                    :value="item.id"
                    v-model="selectedIds"
                    class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700"
                  />
                </td>
                <td class="px-4 py-3 text-sm text-gray-800 dark:text-white/90">{{ types[item.type] ?? item.type }}</td>
                <td class="px-4 py-3 text-sm text-gray-800 dark:text-white/90">{{ item.entry }}</td>
                <td class="px-4 py-3 text-right whitespace-nowrap">
                  <Link
                    :href="route('admin.settings.blacklists.edit', { blacklist: item.id })"
                    class="inline-flex items-center gap-1 px-3 py-1.5 text-sm font-medium text-brand-600 bg-brand-50 rounded-lg hover:bg-brand-100 dark:bg-brand-900/20 dark:hover:bg-brand-900/30"
                  >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                    </svg>
                    Edit
                  </Link>
                  <button
                    type="button"
                    @click="deleteOne(item)"
                    :disabled="deletingId === item.id"
                    class="inline-flex items-center gap-1 ml-2 px-3 py-1.5 text-sm font-medium text-red-600 bg-red-50 rounded-lg hover:bg-red-100 disabled:opacity-50 dark:bg-red-900/20 dark:hover:bg-red-900/30"
                  >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    {{ deletingId === item.id ? '...' : 'Delete' }}
                  </button>
                </td>
              </tr>
              <tr v-if="blacklists.data.length === 0">
                <td colspan="4" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">No blacklist entries yet. Add one above.</td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div v-if="blacklists.links && blacklists.links.length > 3" class="px-4 py-3 border-t border-gray-200 dark:border-gray-800 flex flex-wrap items-center justify-between gap-2">
          <p class="text-sm text-gray-500 dark:text-gray-400">
            Showing {{ blacklists.from ?? 0 }} to {{ blacklists.to ?? 0 }} of {{ blacklists.total ?? 0 }} entries
          </p>
          <div class="flex gap-2">
            <Link
              v-for="link in blacklists.links"
              :key="link.label"
              :href="link.url || '#'"
              :class="[
                'px-3 py-2 text-sm rounded-lg',
                link.active ? 'bg-brand-500 text-white' : 'bg-white text-gray-700 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700',
                !link.url && 'opacity-50 cursor-not-allowed'
              ]"
              v-html="link.label"
            />
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { ref, computed, watch } from 'vue'
import { Head, Link, router, usePage } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'
import { useSweetAlert } from '@/composables/useSweetAlert'

const { route } = useRoute()
const page = usePage()
const { toast, confirm, loading: showLoading, close: closeLoading } = useSweetAlert()

const pageTitle = 'Blacklists'

interface BlacklistItem {
  id: number
  type: string
  entry: string
  _deleting?: boolean
}

interface Paginated {
  data: BlacklistItem[]
  links: Array<{ label: string; url: string | null; active: boolean }>
  from: number | null
  to: number | null
  total: number
}

const props = defineProps<{
  blacklists: Paginated
  filters: { type?: string; entry?: string; per_page?: number }
  types: Record<string, string>
}>()

const filterType = ref(props.filters.type ?? '')
const filterEntry = ref(props.filters.entry ?? '')
const perPage = ref(props.filters.per_page ?? 25)
const selectedIds = ref<number[]>([])
const bulkDeleting = ref(false)

const blacklists = computed(() => props.blacklists)
const deletingId = ref<number | null>(null)

watch(() => props.blacklists, () => {
  selectedIds.value = []
  deletingId.value = null
}, { deep: true })

watch(() => page.props.flash as { success?: string; error?: string }, (flash) => {
  if (flash?.success) toast(flash.success, 'success')
  if (flash?.error) toast(flash.error, 'error')
}, { immediate: true })

function applyFilters() {
  router.get(route('admin.settings.blacklists.index'), {
    type: filterType.value || undefined,
    entry: filterEntry.value || undefined,
    per_page: perPage.value,
  }, { preserveState: false })
}

function applyPerPage() {
  router.get(route('admin.settings.blacklists.index'), {
    type: filterType.value || undefined,
    entry: filterEntry.value || undefined,
    per_page: perPage.value,
  }, { preserveState: false })
}

function toggleSelectAll(e: Event) {
  const target = e.target as HTMLInputElement
  if (target.checked) {
    selectedIds.value = blacklists.value.data.map((i: BlacklistItem) => i.id)
  } else {
    selectedIds.value = []
  }
}

async function deleteOne(item: BlacklistItem) {
  const { isConfirmed } = await confirm(`Delete blacklist entry "${item.entry}"?`)
  if (!isConfirmed) return
  deletingId.value = item.id
  showLoading('Deleting...')
  router.delete(route('admin.settings.blacklists.destroy', { blacklist: item.id }), {
    preserveScroll: true,
    onSuccess: () => toast('Entry deleted successfully.', 'success'),
    onError: () => toast('Failed to delete entry.', 'error'),
    onFinish: () => {
      deletingId.value = null
      closeLoading()
    },
  })
}

async function bulkDelete() {
  if (selectedIds.value.length === 0) return
  const { isConfirmed } = await confirm(`Delete ${selectedIds.value.length} selected entry(ies)?`)
  if (!isConfirmed) return
  bulkDeleting.value = true
  showLoading('Deleting...')
  router.post(route('admin.settings.blacklists.bulk-destroy'), { ids: selectedIds.value }, {
    preserveScroll: true,
    onSuccess: () => {
      toast('Selected entries deleted successfully.', 'success')
      selectedIds.value = []
    },
    onError: () => toast('Failed to delete entries.', 'error'),
    onFinish: () => {
      bulkDeleting.value = false
      closeLoading()
    },
  })
}
</script>
