<template>
  <AdminLayout>
    <Head title="Cities" />

    <div class="space-y-6 w-full min-w-0">
      <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.locations.countries.index')" class="hover:text-brand-500">Countries</Link>
        <span>/</span>
        <Link :href="route('admin.locations.states.index', { country: country.id })" class="hover:text-brand-500">{{ country.name }}</Link>
        <span>/</span>
        <span class="text-gray-800 dark:text-white/90">{{ state.name }}</span>
      </div>

      <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Cities</h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Manage cities for {{ state.name }}, {{ country.name }}
          </p>
        </div>
        <div class="flex flex-wrap gap-2">
          <Link
            :href="route('admin.locations.cities.create', { country: country.id, state: state.id })"
            class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600"
          >
            Add City
          </Link>
          <button
            type="button"
            @click="showImportModal = true"
            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600"
          >
            Import CSV
          </button>
        </div>
      </div>

      <div v-if="importErrors.length" class="rounded-lg border border-amber-200 bg-amber-50 p-4 dark:border-amber-800 dark:bg-amber-900/20">
        <p class="text-sm font-medium text-amber-800 dark:text-amber-200">Import completed with errors:</p>
        <ul class="mt-2 list-inside list-disc text-sm text-amber-700 dark:text-amber-300">
          <li v-for="(err, i) in importErrors.slice(0, 5)" :key="i">{{ err }}</li>
        </ul>
        <p v-if="importErrors.length > 5" class="mt-1 text-sm text-amber-600">...and {{ importErrors.length - 5 }} more</p>
      </div>

      <!-- Country & state selection above search (same as Hub) -->
      <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/3">
        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Country</label>
            <select
              :value="country.id"
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:focus:border-brand-500"
              @change="onCountryChange($event)"
            >
              <option v-for="c in countries" :key="c.id" :value="c.id">{{ c.name }}</option>
            </select>
          </div>
          <div>
            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">State</label>
            <select
              :value="state.id"
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:focus:border-brand-500"
              @change="onStateChange($event)"
            >
              <option value="">Select a state</option>
              <option v-for="s in states" :key="s.id" :value="s.id">{{ s.name }}</option>
            </select>
          </div>
        </div>
      </div>

      <div class="flex items-center gap-4">
        <div class="flex-1">
          <input
            v-model="search"
            type="text"
            placeholder="Search cities in this state..."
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
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Popular</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Sort Order</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Created</th>
                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
              <tr v-for="city in cities.data" :key="city.id" class="hover:bg-gray-50 dark:hover:bg-white/5">
                <td class="px-4 py-1 whitespace-nowrap">
                  <div class="text-sm font-medium text-gray-800 dark:text-white/90">{{ city.name }}</div>
                </td>
                <td class="px-4 py-1 whitespace-nowrap">
                  <div class="text-sm text-gray-500 dark:text-gray-400">{{ city.iso_code || '—' }}</div>
                </td>
                <td class="px-4 py-1 whitespace-nowrap">
                  <div class="text-sm text-gray-500 dark:text-gray-400">{{ city.slug }}</div>
                </td>
                <td class="px-4 py-1 whitespace-nowrap">
                  <button
                    type="button"
                    role="switch"
                    :aria-checked="city.is_top"
                    :class="[
                      'relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2',
                      city.is_top ? 'bg-success-500' : 'bg-gray-200 dark:bg-gray-700'
                    ]"
                    @click="toggleCityTop(city)"
                  >
                    <span
                      :class="[
                        'pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition',
                        city.is_top ? 'translate-x-5' : 'translate-x-1'
                      ]"
                      aria-hidden="true"
                    />
                  </button>
                </td>
                <td class="px-4 py-1 whitespace-nowrap">
                  <button
                    type="button"
                    role="switch"
                    :aria-checked="city.is_popular"
                    :class="[
                      'relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2',
                      city.is_popular ? 'bg-success-500' : 'bg-gray-200 dark:bg-gray-700'
                    ]"
                    @click="toggleCityPopular(city)"
                  >
                    <span
                      :class="[
                        'pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition',
                        city.is_popular ? 'translate-x-5' : 'translate-x-1'
                      ]"
                      aria-hidden="true"
                    />
                  </button>
                </td>
                <td class="px-4 py-1 whitespace-nowrap">
                  <div class="text-sm text-gray-500 dark:text-gray-400">{{ city.sort_order }}</div>
                </td>
                <td class="px-4 py-1 whitespace-nowrap">
                  <div class="text-sm text-gray-500 dark:text-gray-400">{{ formatDate(city.created_at) }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right">
                  <div class="flex items-center justify-end gap-2">
                    <Link
                      :href="route('admin.locations.city-areas.index', { country: country.id, state: state.id, city: city.id })"
                      class="p-2 text-brand-500 hover:text-brand-600 hover:bg-brand-50 dark:text-brand-400 dark:hover:bg-brand-500/10 rounded-lg transition-colors"
                      title="View Areas"
                    >
                      <ViewListIcon class="w-5 h-5" />
                    </Link>
                    <Link
                      :href="route('admin.locations.cities.edit', { country: country.id, state: state.id, city: city.id })"
                      class="p-2 text-blue-500 hover:text-blue-600 hover:bg-blue-50 dark:text-blue-400 dark:hover:bg-blue-500/10 rounded-lg transition-colors"
                      title="Edit"
                    >
                      <EditIcon class="w-5 h-5" />
                    </Link>
                    <button
                      @click="deleteCity(city)"
                      class="p-2 text-red-500 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-500/10 rounded-lg transition-colors"
                      title="Delete"
                    >
                      <TrashIcon class="w-5 h-5" />
                    </button>
                  </div>
                </td>
              </tr>
              <tr v-if="cities.data.length === 0">
                <td colspan="8" class="px-4 py-12 text-center">
                  <p class="text-sm font-medium text-gray-600 dark:text-gray-300">No cities in this state</p>
                  <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">The list is empty. Add a city or select a different country/state above.</p>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <div v-if="cities.links && cities.links.length > 3" class="px-4 py-1 border-t border-gray-200 dark:border-gray-800">
          <div class="flex items-center justify-between">
            <div class="text-sm text-gray-500 dark:text-gray-400">
              Showing {{ cities.from }} to {{ cities.to }} of {{ cities.total }} cities
            </div>
            <div class="flex gap-2">
              <Link
                v-for="link in cities.links"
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

    <!-- CSV Import Modal -->
    <div v-if="showImportModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50" @click.self="showImportModal = false">
      <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 w-full max-w-md mx-4">
        <h2 class="text-xl font-bold text-gray-800 dark:text-white/90 mb-4">Import Cities from CSV</h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
          Upload a CSV file with format: <code class="rounded bg-gray-100 px-1 dark:bg-gray-700">city_name,city_area</code>.
          You can use <code class="rounded bg-gray-100 px-1 dark:bg-gray-700">city_name</code> only for cities without areas.
        </p>
        <form @submit.prevent="submitImport" class="space-y-4">
          <div>
            <input
              ref="fileInput"
              type="file"
              accept=".csv,.txt"
              class="w-full text-sm text-gray-500 file:mr-4 file:rounded-lg file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-brand-700 hover:file:bg-brand-100 dark:file:bg-brand-900/30 dark:file:text-brand-300"
              @change="onFileSelect"
            />
          </div>
          <div class="flex gap-3">
            <button
              type="submit"
              :disabled="!selectedFile"
              class="flex-1 px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              Import
            </button>
            <button
              type="button"
              @click="showImportModal = false"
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
import { ref, computed, onMounted } from 'vue'
import { Head, Link, router, usePage } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'
import { useDebounceFn } from '@vueuse/core'
import { useSweetAlert } from '@/composables/useSweetAlert'
import { ViewListIcon, EditIcon, TrashIcon } from '@/icons'

const { route } = useRoute()
const { toast, confirm } = useSweetAlert()

interface City {
  id: number
  name: string
  iso_code: string | null
  slug: string
  is_top: boolean
  is_popular?: boolean
  sort_order: number
  created_at: string
}

const props = defineProps<{
  country: { id: number; name: string }
  state: { id: number; name: string }
  cities: { data: City[]; links: Array<{ label: string; url: string | null; active: boolean }>; from: number; to: number; total: number }
  countries: Array<{ id: number; name: string }>
  states: Array<{ id: number; name: string }>
  filters: { search?: string }
}>()

const search = ref(props.filters.search || '')
const showImportModal = ref(false)
const selectedFile = ref<File | null>(null)
const fileInput = ref<HTMLInputElement | null>(null)
const page = usePage()
const importErrors = computed(() => (page.props.flash as { import_errors?: string[] })?.import_errors || [])

const onFileSelect = (e: Event) => {
  const target = e.target as HTMLInputElement
  const file = target.files?.[0]
  if (file) {
    selectedFile.value = file
  }
}

const submitImport = () => {
  if (!selectedFile.value) return
  const formData = new FormData()
  formData.append('file', selectedFile.value)
  router.post(route('admin.locations.cities.import', { country: props.country.id, state: props.state.id }), formData, {
    forceFormData: true,
    onSuccess: () => {
      showImportModal.value = false
      selectedFile.value = null
      if (fileInput.value) fileInput.value.value = ''
    },
    onError: (errors) => {
      const msg = Object.values(errors).flat().join(' ')
      toast(msg || 'Import failed', 'error')
    },
  })
}

onMounted(() => {
  const flash = page.props.flash as { success?: string; import_errors?: string[] } | undefined
  if (flash?.success) toast(flash.success, 'success')
  if (flash?.import_errors?.length) toast(`Import completed with ${flash.import_errors.length} error(s)`, 'warning')
})

// Search is scoped to current country and state (route includes both so results stay under same state)
const handleSearch = useDebounceFn(() => {
  router.get(route('admin.locations.cities.index', { country: props.country.id, state: props.state.id }), { search: search.value || undefined }, { preserveState: true, preserveScroll: true })
}, 300)

const onCountryChange = (e: Event) => {
  const target = e.target as HTMLSelectElement
  const countryId = target.value ? Number(target.value) : null
  if (countryId && countryId !== props.country.id) {
    router.get(route('admin.locations.cities.hub'), { country_id: countryId })
  }
}

const onStateChange = (e: Event) => {
  const target = e.target as HTMLSelectElement
  const stateId = target.value ? Number(target.value) : null
  if (stateId && stateId !== props.state.id) {
    router.visit(route('admin.locations.cities.index', { country: props.country.id, state: stateId }))
  }
}

const toggleCityTop = (city: City) => {
  const newValue = !city.is_top
  router.put(route('admin.locations.cities.toggle-top', { country: props.country.id, state: props.state.id, city: city.id }), { is_top: newValue }, {
    preserveScroll: true,
    onSuccess: () => toast(newValue ? 'City set as top.' : 'City unset from top.', 'success'),
    onError: () => toast('Failed to update.', 'error'),
  })
}

const toggleCityPopular = (city: City) => {
  const newValue = !(city.is_popular ?? false)
  router.put(route('admin.locations.cities.toggle-popular', { country: props.country.id, state: props.state.id, city: city.id }), { is_popular: newValue }, {
    preserveScroll: true,
    onSuccess: () => toast(newValue ? 'City set as popular.' : 'City unset from popular.', 'success'),
    onError: () => toast('Failed to update.', 'error'),
  })
}

const deleteCity = async (city: City) => {
  const { isConfirmed } = await confirm(`Are you sure you want to delete ${city.name}?`)
  if (!isConfirmed) return
  router.delete(route('admin.locations.cities.destroy', { country: props.country.id, state: props.state.id, city: city.id }), {
    preserveScroll: true,
    onSuccess: () => toast('City deleted successfully', 'success'),
    onError: () => toast('Failed to delete city', 'error'),
  })
}

const formatDate = (date: string) => {
  if (!date) return ''
  return new Date(date).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
}
</script>
