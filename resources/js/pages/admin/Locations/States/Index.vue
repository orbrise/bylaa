<template>
  <AdminLayout>
    <Head title="States" />
    
    <div class="space-y-6 w-full min-w-0">
      <!-- Breadcrumb -->
      <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.locations.countries.index')" class="hover:text-brand-500">Countries</Link>
        <span>/</span>
        <span class="text-gray-800 dark:text-white/90">{{ country.name }}</span>
      </div>

      <!-- Header -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">States</h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Manage states for {{ country.name }}
          </p>
        </div>
        <button 
          @click="showCreateModal = true"
          class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600"
        >
          Add State
        </button>
      </div>

      <!-- Search -->
      <div class="flex items-center gap-4">
        <div class="flex-1">
          <input
            v-model="search"
            type="text"
            placeholder="Search states..."
            class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
            @input="handleSearch"
          />
        </div>
      </div>

      <!-- States Table -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] overflow-hidden w-full min-w-0">
        <div class="overflow-x-auto w-full">
          <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-800/50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Name</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">ISO Code</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Slug</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Is Top</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Sort Order</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Created</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
              <tr v-for="state in states.data" :key="state.id" class="hover:bg-gray-50 dark:hover:bg-white/[0.03]">
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm font-medium text-gray-800 dark:text-white/90">{{ state.name }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-500 dark:text-gray-400">{{ state.iso_code || '—' }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-500 dark:text-gray-400">{{ state.slug }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span 
                    :class="state.is_top ? 'text-success-600 dark:text-success-400' : 'text-gray-400'" 
                    class="text-sm font-medium"
                  >
                    {{ state.is_top ? 'Yes' : 'No' }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-500 dark:text-gray-400">{{ state.sort_order }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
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
                    <button 
                      @click="editState(state)"
                      class="p-2 text-blue-500 hover:text-blue-600 hover:bg-blue-50 dark:text-blue-400 dark:hover:bg-blue-500/10 rounded-lg transition-colors"
                      title="Edit"
                    >
                      <EditIcon class="w-5 h-5" />
                    </button>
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
                <td colspan="7" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                  No states found
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div v-if="states.links && states.links.length > 3" class="px-6 py-4 border-t border-gray-200 dark:border-gray-800">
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

    <!-- Create/Edit Modal -->
    <div v-if="showCreateModal || editingState" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50" @click.self="closeModal">
      <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 w-full max-w-md mx-4">
        <h2 class="text-xl font-bold text-gray-800 dark:text-white/90 mb-4">
          {{ editingState ? 'Edit State' : 'Add State' }}
        </h2>
        
        <form @submit.prevent="saveState">
          <div class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                Name *
              </label>
              <input
                v-model="form.name"
                type="text"
                required
                class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
              />
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                ISO Code
              </label>
              <input
                v-model="form.iso_code"
                type="text"
                maxlength="10"
                class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
              />
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                Slug *
              </label>
              <input
                v-model="form.slug"
                type="text"
                required
                class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
              />
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                Sort Order
              </label>
              <input
                v-model.number="form.sort_order"
                type="number"
                min="0"
                class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
              />
            </div>

            <div class="flex items-center">
              <input
                v-model="form.is_top"
                type="checkbox"
                id="is_top"
                class="w-4 h-4 text-brand-500 border-gray-300 rounded focus:ring-brand-500"
              />
              <label for="is_top" class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                Is Top State
              </label>
            </div>
          </div>

          <div class="flex gap-3 mt-6">
            <button
              type="submit"
              class="flex-1 px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600"
            >
              {{ editingState ? 'Update' : 'Create' }}
            </button>
            <button
              type="button"
              @click="closeModal"
              class="flex-1 px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600"
            >
              Cancel
            </button>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { ref, reactive } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'
import { useDebounceFn } from '@vueuse/core'
import { ViewListIcon, EditIcon, TrashIcon } from '@/icons'

const { route } = useRoute()

interface State {
  id: number
  name: string
  iso_code: string | null
  slug: string
  is_top: boolean
  sort_order: number
  created_at: string
}

interface Country {
  id: number
  name: string
}

interface Props {
  country: Country
  states: {
    data: State[]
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
const showCreateModal = ref(false)
const editingState = ref<State | null>(null)

const form = reactive({
  name: '',
  iso_code: '',
  slug: '',
  is_top: false,
  sort_order: 0,
})

const handleSearch = useDebounceFn(() => {
  router.get(route('admin.locations.states.index', { country: props.country.id }), { search: search.value }, {
    preserveState: true,
    preserveScroll: true,
  })
}, 300)

const editState = (state: State) => {
  editingState.value = state
  form.name = state.name
  form.iso_code = state.iso_code || ''
  form.slug = state.slug
  form.is_top = state.is_top
  form.sort_order = state.sort_order
}

const deleteState = (state: State) => {
  if (confirm(`Are you sure you want to delete ${state.name}?`)) {
    router.delete(route('admin.locations.states.destroy', { country: props.country.id, state: state.id }), {
      preserveScroll: true,
    })
  }
}

const saveState = () => {
  if (editingState.value) {
    router.put(route('admin.locations.states.update', { country: props.country.id, state: editingState.value.id }), form, {
      preserveScroll: true,
      onSuccess: () => {
        closeModal()
      },
    })
  } else {
    router.post(route('admin.locations.states.store', { country: props.country.id }), form, {
      preserveScroll: true,
      onSuccess: () => {
        closeModal()
      },
    })
  }
}

const closeModal = () => {
  showCreateModal.value = false
  editingState.value = null
  form.name = ''
  form.iso_code = ''
  form.slug = ''
  form.is_top = false
  form.sort_order = 0
}

const formatDate = (date: string) => {
  if (!date) return ''
  const d = new Date(date)
  return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
}
</script>

