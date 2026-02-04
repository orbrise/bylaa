<template>
  <AdminLayout>
    <Head title="Categories content" />

    <div class="space-y-6">
      <!-- Breadcrumb -->
      <nav class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.dashboard')" class="hover:text-gray-700 dark:hover:text-gray-300">
          Dashboard
        </Link>
        <span>/</span>
        <span class="text-gray-700 dark:text-gray-300">Categories Content</span>
      </nav>

      <!-- Header -->
      <div>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Categories content</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
          Default content loads for all pages; wildcards like {city} {state} {country} {category} {sub_categories} are replaced at runtime. You can add unique content for a selected category, subcategory, city, state or country.
        </p>
      </div>

      <!-- Dynamic tags hint -->
      <div class="rounded-lg border border-brand-500/30 bg-brand-500/5 px-4 py-3 text-sm text-gray-700 dark:text-gray-300">
        <span class="font-medium text-brand-600 dark:text-brand-400">Dynamic tags: </span>
        <span class="font-mono">{{ wildcards.join(' ') }}</span>
      </div>

      <!-- Search Content -->
      <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800/50">
        <h2 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4">Search Content</h2>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-6">
          <div>
            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Category</label>
            <select
              v-model="searchCategoryId"
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400"
              @change="onSearchCategoryChange($event)"
            >
              <option value="">Select</option>
              <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
            </select>
          </div>
          <div>
            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Sub Category</label>
            <select
              v-model="searchSubcategoryId"
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400"
              :disabled="!searchCategoryId || subcategoriesLoading"
              @change="onSearchFiltersChange"
            >
              <option value="">Select</option>
              <option v-for="s in subcategories" :key="s.id" :value="s.id">{{ s.name }}</option>
            </select>
          </div>
          <div>
            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">City</label>
            <select
              v-model="searchCityId"
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400"
              @change="onSearchCityChange"
            >
              <option value="">Select</option>
              <option v-for="c in cities" :key="c.id" :value="c.id">{{ c.name }}</option>
            </select>
          </div>
          <div>
            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Country</label>
            <select
              v-model="searchCountryId"
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400"
              @change="onSearchCountryChange"
            >
              <option value="">Select</option>
              <option v-for="c in countries" :key="c.id" :value="c.id">{{ c.name }}</option>
            </select>
          </div>
          <div>
            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">State</label>
            <select
              v-model="searchStateId"
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400"
              @change="onSearchStateChange"
            >
              <option value="">Select</option>
              <option v-for="s in states" :key="s.id" :value="s.id">{{ s.name }}</option>
            </select>
          </div>
          <div class="flex items-end">
            <button
              type="button"
              @click="runSearch"
              :disabled="searching"
              class="inline-flex w-full sm:w-auto justify-center gap-2 rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2 disabled:opacity-50 dark:focus:ring-offset-gray-800"
            >
              <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
              {{ searching ? 'Searching...' : 'Search' }}
            </button>
          </div>
        </div>
      </div>

      <!-- Update Content -->
      <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800/50">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-gray-200 pb-4 dark:border-gray-700">
          <div>
            <h2 class="text-base font-semibold text-gray-800 dark:text-white/90">Update Content</h2>
            <p v-if="hasSearchFilters && !editAsDefault" class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
              Editing content for selected filters (category/location). Uncheck Default to edit scope-specific content.
            </p>
            <p v-else class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
              Check Default to edit the content that loads for all pages when no scope matches.
            </p>
          </div>
          <label class="flex items-center gap-2 cursor-pointer shrink-0">
            <input
              v-model="editAsDefault"
              type="checkbox"
              class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-500 dark:bg-gray-700"
              @change="syncFormToSource"
            />
            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Default</span>
          </label>
        </div>
        <p v-if="showAddForSelection" class="mt-4 text-sm text-gray-600 dark:text-gray-400">
          No specific content for this selection. Add unique content for the selected category/location, or click Update below to create it.
        </p>
        <button
          v-if="showAddForSelection"
          type="button"
          @click="createForSelection"
          :disabled="createForm.processing"
          class="mt-3 inline-flex rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2 disabled:opacity-50 dark:focus:ring-offset-gray-800"
        >
          {{ createForm.processing ? 'Creating...' : 'Add content for this selection' }}
        </button>
        <form @submit.prevent="submit" class="space-y-6">
          <!-- Title -->
          <div>
            <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Title
            </label>
            <input
              id="title"
              v-model="form.title"
              type="text"
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
              placeholder="e.g. Car for sale in {city} {state} {country}"
            />
            <p v-if="form.errors.title" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ form.errors.title }}
            </p>
          </div>

          <!-- Description -->
          <div>
            <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Description
            </label>
            <textarea
              id="description"
              v-model="form.description"
              rows="3"
              class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
              placeholder="Find thousands of ads in {category} and {sub_categories} in {city}, {state}, {country}."
            />
            <p v-if="form.errors.description" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ form.errors.description }}
            </p>
          </div>

          <!-- Keywords -->
          <div>
            <label for="keywords" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Keywords
            </label>
            <input
              id="keywords"
              v-model="form.keywords"
              type="text"
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
              placeholder="{category}, {sub_categories}, {city}, {state}, {country}"
            />
            <p v-if="form.errors.keywords" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ form.errors.keywords }}
            </p>
          </div>

          <!-- Content -->
          <div>
            <label for="content" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Content
            </label>
            <RichTextEditor
              v-model="form.content"
              placeholder="e.g. Car for sale in {city} {state} {country}. Find thousands of ads in {category} and {sub_categories}."
            />
            <p v-if="form.errors.content" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ form.errors.content }}
            </p>
          </div>

          <!-- Tags -->
          <div>
            <label for="tags" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Tags
            </label>
            <textarea
              id="tags"
              v-model="form.tags"
              rows="2"
              class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
              placeholder="{category}, {sub_categories}, {city}, {state}, {country}"
            />
            <p v-if="form.errors.tags" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ form.errors.tags }}
            </p>
          </div>

          <div class="flex justify-end gap-2 pt-4">
            <button
              type="submit"
              :disabled="form.processing"
              class="inline-flex items-center rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-500/20 disabled:opacity-50"
            >
              {{ form.processing ? 'Updating...' : 'Update' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { ref, watch, onMounted, computed } from 'vue'
import { Head, Link, useForm, router } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'
import RichTextEditor from '@/components/admin/RichTextEditor.vue'
import axios from 'axios'

const { route } = useRoute()

interface ContentRow {
  id: number
  title: string | null
  description: string | null
  keywords: string | null
  content: string | null
  tags: string | null
  is_default: boolean
}

interface OptionItem {
  id: number
  name: string
}

interface SearchFilters {
  category_id: number | null
  subcategory_id: number | null
  city_id: number | null
  state_id: number | null
  country_id: number | null
}

interface Props {
  content: ContentRow
  defaultContent: ContentRow
  wildcards: string[]
  categories: OptionItem[]
  countries: OptionItem[]
  searchFilters: SearchFilters
}

const props = withDefaults(defineProps<Props>(), {
  defaultContent: () => ({} as ContentRow),
  categories: () => [],
  countries: () => [],
  searchFilters: () => ({
    category_id: null,
    subcategory_id: null,
    city_id: null,
    state_id: null,
    country_id: null,
  }),
})

// When user has any filter selected we edit scope-specific content only (not default), so only one is "selected"
const hasScopeFromFilters = () => !!(
  props.searchFilters?.category_id || props.searchFilters?.subcategory_id || props.searchFilters?.country_id ||
  props.searchFilters?.state_id || props.searchFilters?.city_id
)
const editAsDefault = ref(!hasScopeFromFilters())

const form = useForm({
  title: props.content.title ?? '',
  description: props.content.description ?? '',
  keywords: props.content.keywords ?? '',
  content: props.content.content ?? '',
  tags: props.content.tags ?? '',
})

const createForm = useForm({
  title: '',
  description: '',
  keywords: '',
  content: '',
  tags: '',
  category_id: undefined as number | undefined,
  subcategory_id: undefined as number | undefined,
  city_id: undefined as number | undefined,
  state_id: undefined as number | undefined,
  country_id: undefined as number | undefined,
})

function syncFormToSource() {
  const source = editAsDefault.value ? (props.defaultContent || props.content) : props.content
  if (source && typeof source === 'object') {
    form.title = source.title ?? ''
    form.description = source.description ?? ''
    form.keywords = source.keywords ?? ''
    form.content = source.content ?? ''
    form.tags = source.tags ?? ''
  }
}

function hasAnySearchFilter() {
  return !!(
    searchCategoryId.value || searchSubcategoryId.value || searchCountryId.value ||
    searchStateId.value || searchCityId.value
  )
}
const hasSearchFilters = computed(() => hasAnySearchFilter())

const showAddForSelection = computed(() =>
  props.content.is_default && hasSearchFilters.value
)

function createForSelection() {
  createForm.transform(() => ({
    title: form.title,
    description: form.description,
    keywords: form.keywords,
    content: form.content,
    tags: form.tags,
    category_id: searchCategoryId.value ? Number(searchCategoryId.value) : null,
    subcategory_id: searchSubcategoryId.value ? Number(searchSubcategoryId.value) : null,
    country_id: searchCountryId.value ? Number(searchCountryId.value) : null,
    state_id: searchStateId.value ? Number(searchStateId.value) : null,
    city_id: searchCityId.value ? Number(searchCityId.value) : null,
  })).post(route('admin.content.store'))
}

const searchCategoryId = ref<string | number>('')
const searchSubcategoryId = ref<string | number>('')
const searchCountryId = ref<string | number>('')
const searchStateId = ref<string | number>('')
const searchCityId = ref<string | number>('')
const searching = ref(false)

const subcategories = ref<OptionItem[]>([])
const subcategoriesLoading = ref(false)
const states = ref<OptionItem[]>([])
const cities = ref<OptionItem[]>([])

function setSearchFromFilters() {
  const f = props.searchFilters
  if (f.category_id) searchCategoryId.value = f.category_id
  if (f.subcategory_id) searchSubcategoryId.value = f.subcategory_id
  if (f.country_id) searchCountryId.value = f.country_id
  if (f.state_id) searchStateId.value = f.state_id
  if (f.city_id) searchCityId.value = f.city_id
}

// Direct API URLs (not in shared routes)
const OPTIONS_BASE = '/admin/default-content/options'
const CONTENT_SCOPE_URL = '/admin/content/scope'

async function loadSubcategories(categoryId?: number) {
  const id = categoryId ?? (searchCategoryId.value ? Number(searchCategoryId.value) : 0)
  if (!id) {
    subcategories.value = []
    return
  }
  subcategoriesLoading.value = true
  subcategories.value = []
  try {
    const { data } = await axios.get(`${OPTIONS_BASE}/subcategories`, {
      params: { category_id: id },
    })
    subcategories.value = Array.isArray(data.items) ? data.items : []
  } catch {
    subcategories.value = []
  } finally {
    subcategoriesLoading.value = false
  }
}

async function loadStates() {
  const id = searchCountryId.value ? Number(searchCountryId.value) : 0
  if (!id) {
    states.value = []
    return
  }
  try {
    const { data } = await axios.get(`${OPTIONS_BASE}/states`, {
      params: { country_id: id },
    })
    states.value = Array.isArray(data.items) ? data.items : []
  } catch {
    states.value = []
  }
}

async function loadCities() {
  const countryId = searchCountryId.value ? Number(searchCountryId.value) : 0
  const stateId = searchStateId.value ? Number(searchStateId.value) : 0
  if (!countryId || !stateId) {
    cities.value = []
    return
  }
  try {
    const { data } = await axios.get(`${OPTIONS_BASE}/cities`, {
      params: { country_id: countryId, state_id: stateId },
    })
    cities.value = Array.isArray(data.items) ? data.items : []
  } catch {
    cities.value = []
  }
}

function onSearchCategoryChange(event: Event) {
  const select = event?.target as HTMLSelectElement
  const raw = select?.value
  const categoryId = raw ? Number(raw) : 0
  searchSubcategoryId.value = ''
  if (categoryId) {
    loadSubcategories(categoryId)
  } else {
    subcategories.value = []
    subcategoriesLoading.value = false
  }
  onSearchFiltersChange()
}

function onSearchCountryChange() {
  searchStateId.value = ''
  searchCityId.value = ''
  states.value = []
  cities.value = []
  loadStates()
  onSearchFiltersChange()
}

function onSearchStateChange() {
  searchCityId.value = ''
  cities.value = []
  loadCities()
  onSearchFiltersChange()
}

function onSearchCityChange() {
  onSearchFiltersChange()
}

function onSearchFiltersChange() {
  // Optional: debounce or run search on explicit Search click only
}

function runSearch() {
  searching.value = true
  const params: Record<string, string | number | boolean> = {}
  if (searchCategoryId.value) params.category_id = Number(searchCategoryId.value)
  if (searchSubcategoryId.value) params.subcategory_id = Number(searchSubcategoryId.value)
  if (searchCountryId.value) params.country_id = Number(searchCountryId.value)
  if (searchStateId.value) params.state_id = Number(searchStateId.value)
  if (searchCityId.value) params.city_id = Number(searchCityId.value)
  router.get(route('admin.content.default'), params, {
    preserveState: false,
    onFinish: () => {
      searching.value = false
    },
  })
}

watch(
  () => props.content,
  () => {
    // When scope is selected, always edit scope content (not default) so only one is selected
    editAsDefault.value = !hasSearchFilters.value
    syncFormToSource()
  },
  { deep: true }
)

onMounted(() => {
  setSearchFromFilters()
  // When user has filters selected, edit scope content only (uncheck Default)
  if (hasSearchFilters.value) editAsDefault.value = false
  loadStates()
  loadCities()
})

watch(searchCategoryId, (newVal) => {
  if (newVal) {
    loadSubcategories(Number(newVal))
  } else {
    subcategories.value = []
    searchSubcategoryId.value = ''
  }
})
watch(searchCountryId, () => loadStates())
watch([searchCountryId, searchStateId], () => loadCities())

const submit = () => {
  if (editAsDefault.value) {
    form.put(route('admin.content.default.update'))
  } else {
    // Update or create by scope: if a row exists for this category/subcategory/city/etc. → update it; else create new record
    form.transform((data) => ({
      ...data,
      category_id: searchCategoryId.value ? Number(searchCategoryId.value) : null,
      subcategory_id: searchSubcategoryId.value ? Number(searchSubcategoryId.value) : null,
      city_id: searchCityId.value ? Number(searchCityId.value) : null,
      state_id: searchStateId.value ? Number(searchStateId.value) : null,
      country_id: searchCountryId.value ? Number(searchCountryId.value) : null,
    })).put(CONTENT_SCOPE_URL)
  }
}
</script>
