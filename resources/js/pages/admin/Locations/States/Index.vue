<template>
  <AdminLayout>
    <Head title="States" />

    <div class="space-y-6 w-full min-w-0">
      <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.locations.countries.index')" class="hover:text-brand-500">Countries</Link>
        <span>/</span>
        <span class="text-gray-800 dark:text-white/90">{{ country.name }}</span>
      </div>

      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">States</h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Manage states for {{ country.name }}</p>
        </div>
        <Link
          :href="route('admin.locations.states.create', { country: country.id })"
          class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600"
        >
          Add State
        </Link>
      </div>

      <div class="flex items-center gap-4">
        <div class="flex-1">
          <input
            v-model="search"
            type="text"
            placeholder="Search states..."
            class="w-full h-9 rounded-lg border border-gray-300 bg-transparent px-4 py-1 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-1 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
            @input="handleSearch"
          />
        </div>
      </div>

      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 overflow-hidden w-full min-w-0">
        <div class="overflow-x-auto w-full">
          <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-800/50">
              <tr>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Name</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">ISO Code</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Slug</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Is Top</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Sort Order</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Created</th>
                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
              <tr v-for="state in states.data" :key="state.id" class="hover:bg-gray-50 dark:hover:bg-white/5">
                <td class="px-4 py-1 whitespace-nowrap">
                  <Link
                    :href="route('admin.locations.cities.index', { country: country.id, state: state.id })"
                    class="text-sm font-medium text-gray-800 dark:text-white/90 hover:text-brand-500 hover:underline"
                  >
                    {{ state.name }}
                  </Link>
                </td>
                <td class="px-4 py-1 whitespace-nowrap">
                  <div class="text-sm text-gray-500 dark:text-gray-400">{{ state.iso_code || '—' }}</div>
                </td>
                <td class="px-4 py-1 whitespace-nowrap">
                  <div class="text-sm text-gray-500 dark:text-gray-400">{{ state.slug }}</div>
                </td>
                <td class="px-4 py-1 whitespace-nowrap">
                  <button
                    type="button"
                    role="switch"
                    :aria-checked="state.is_top"
                    :class="[
                      'relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2',
                      state.is_top ? 'bg-success-500' : 'bg-gray-200 dark:bg-gray-700'
                    ]"
                    @click="toggleStateTop(state)"
                  >
                    <span
                      :class="[
                        'pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition',
                        state.is_top ? 'translate-x-5' : 'translate-x-1'
                      ]"
                      aria-hidden="true"
                    />
                  </button>
                </td>
                <td class="px-4 py-1 whitespace-nowrap">
                  <div class="text-sm text-gray-500 dark:text-gray-400">{{ state.sort_order }}</div>
                </td>
                <td class="px-4 py-1 whitespace-nowrap">
                  <div class="text-sm text-gray-500 dark:text-gray-400">{{ formatDate(state.created_at) }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right">
                  <div class="flex items-center justify-end gap-2">
                    <Link
                      :href="route('admin.locations.cities.index', { country: country.id, state: state.id })"
                      class="p-2 text-brand-500 hover:text-brand-600 hover:bg-brand-50 dark:text-brand-400 dark:hover:bg-brand-500/10 rounded-lg transition-colors"
                      title="View Cities"
                    >
                      <ViewListIcon class="w-5 h-5" />
                    </Link>
                    <Link
                      :href="route('admin.locations.states.edit', { country: country.id, state: state.id })"
                      class="p-2 text-blue-500 hover:text-blue-600 hover:bg-blue-50 dark:text-blue-400 dark:hover:bg-blue-500/10 rounded-lg transition-colors"
                      title="Edit"
                    >
                      <EditIcon class="w-5 h-5" />
                    </Link>
                    <button
                      @click="deleteState(state)"
                      class="p-2 text-red-500 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-500/10 rounded-lg transition-colors"
                      title="Delete"
                    >
                      <TrashIcon class="w-5 h-5" />
                    </button>
                  </div>
                </td>
              </tr>
              <tr v-if="states.data.length === 0">
                <td colspan="7" class="px-4 py-1 text-center text-gray-500 dark:text-gray-400">No states found</td>
              </tr>
            </tbody>
          </table>
        </div>

        <div v-if="states.links && states.links.length > 3" class="px-4 py-1 border-t border-gray-200 dark:border-gray-800">
          <div class="flex items-center justify-between">
            <div class="text-sm text-gray-500 dark:text-gray-400">
              Showing {{ states.from }} to {{ states.to }} of {{ states.total }} states
            </div>
            <div class="flex gap-2">
              <Link
                v-for="link in states.links"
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
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'
import { useDebounceFn } from '@vueuse/core'
import { useSweetAlert } from '@/composables/useSweetAlert'
import { ViewListIcon, EditIcon, TrashIcon } from '@/icons'

const { route } = useRoute()
const { toast } = useSweetAlert()

interface State {
  id: number
  name: string
  iso_code: string | null
  slug: string
  is_top: boolean
  sort_order: number
  created_at: string
}

const props = defineProps<{
  country: { id: number; name: string }
  states: { data: State[]; links: Array<{ label: string; url: string | null; active: boolean }>; from: number; to: number; total: number }
  filters: { search?: string }
}>()

const search = ref(props.filters.search || '')

const handleSearch = useDebounceFn(() => {
  router.get(route('admin.locations.states.index', { country: props.country.id }), { search: search.value }, { preserveState: true, preserveScroll: true })
}, 300)

const toggleStateTop = (state: State) => {
  const newValue = !state.is_top
  router.put(route('admin.locations.states.toggle-top', { country: props.country.id, state: state.id }), { is_top: newValue }, {
    preserveScroll: true,
    onSuccess: () => toast(newValue ? 'State set as top.' : 'State unset from top.', 'success'),
    onError: () => toast('Failed to update.', 'error'),
  })
}

const deleteState = (state: State) => {
  if (confirm(`Are you sure you want to delete ${state.name}?`)) {
    router.delete(route('admin.locations.states.destroy', { country: props.country.id, state: state.id }), { preserveScroll: true })
  }
}

const formatDate = (date: string) => {
  if (!date) return ''
  return new Date(date).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
}
</script>
