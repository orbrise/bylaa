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
            <SearchableSelect
              v-model="searchCategoryId"
              :options="categoryOptions"
              placeholder="Select"
            />
          </div>
          <div>
            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Sub Category</label>
            <SearchableSelect
              v-model="searchSubcategoryId"
              :options="subcategoryOptions"
              placeholder="Select"
            />
          </div>
          <div>
            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Country</label>
            <SearchableSelect
              v-model="searchCountryId"
              :options="countryOptions"
              placeholder="Select"
            />
          </div>
          <div>
            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">State</label>
            <SearchableSelect
              v-model="searchStateId"
              :options="stateOptions"
              placeholder="Select"
            />
          </div>
          <div>
            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">City</label>
            <SearchableSelect
              v-model="searchCityId"
              :options="cityOptions"
              placeholder="Select"
            />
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
            <p v-if="hasSearchFilters" class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
              <strong>Specific to this page only</strong> (checked): content is used only for this exact page. <strong>Unchecked</strong>: content is dynamic and used for this page and its sub-pages (e.g. subcategories, cities).
            </p>
            <p v-else class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
              No selection: you are editing the <strong>global default</strong> content (used for all pages when no category/location matches).
            </p>
          </div>
          <div class="flex items-center gap-3 shrink-0 flex-wrap">
            <span
              v-if="hasSearchFilters"
              :class="contentIsSpecificToPage ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-300' : 'bg-brand-100 text-brand-800 dark:bg-brand-900/30 dark:text-brand-300'"
              class="rounded-md px-2.5 py-1 text-xs font-medium"
            >
              {{ contentIsSpecificToPage ? 'Specific to this page only' : 'Dynamic (this page + sub-pages)' }}
            </span>
            <span
              v-else
              :class="contentIsDefault ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-300' : 'bg-brand-100 text-brand-800 dark:bg-brand-900/30 dark:text-brand-300'"
              class="rounded-md px-2.5 py-1 text-xs font-medium"
            >
              {{ contentIsDefault ? 'Default content' : 'Content for this selection' }}
            </span>
            <label class="flex items-center gap-2 cursor-pointer">
              <input
                v-if="hasSearchFilters"
                v-model="isSpecificToPage"
                type="checkbox"
                class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-500 dark:bg-gray-700"
              />
              <input
                v-else
                v-model="editAsDefault"
                type="checkbox"
                class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-500 dark:bg-gray-700"
                @change="syncFormToSource"
              />
              <span class="text-sm font-medium text-gray-700 dark:text-gray-300">
                {{ hasSearchFilters ? 'Specific to this page only' : 'Default' }}
              </span>
            </label>
          </div>
        </div>
        <p v-if="hasSearchFilters" class="mt-2 text-sm text-gray-600 dark:text-gray-400">
          Content for this selection is shown below. Use <strong>Update</strong> to save (creates specific content if none exists yet).
        </p>
        <p v-if="showAddForSelection" class="mt-1 text-xs text-gray-500 dark:text-gray-400">
          No specific content for this selection yet — the form shows the default. Click Update to create content for this selection.
        </p>
        <form @submit.prevent="submit" class="space-y-6 mt-4">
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
              {{ form.processing ? 'Updating...' : (hasSearchFilters ? 'Update content for this selection' : 'Update default content') }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { ref, watch, onMounted, computed } from 'vue'
import { Head, Link, useForm, router, usePage } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'
import { useSweetAlert } from '@/composables/useSweetAlert'
import RichTextEditor from '@/components/admin/RichTextEditor.vue'
import SearchableSelect from '@/components/admin/forms/FormElements/SearchableSelect.vue'
import axios from 'axios'

const { route } = useRoute()
const { success, error: showError } = useSweetAlert()
const page = usePage()

interface ContentRow {
  id: number
  title: string | null
  description: string | null
  keywords: string | null
  content: string | null
  tags: string | null
  is_default: boolean
  is_specific_to_page?: boolean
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

// Sync Default checkbox with loaded content: checked when we're viewing the default content row
const hasScopeFromFilters = () => !!(
  props.searchFilters?.category_id || props.searchFilters?.subcategory_id || props.searchFilters?.country_id ||
  props.searchFilters?.state_id || props.searchFilters?.city_id
)
const editAsDefault = ref(props.content?.is_default ?? !hasScopeFromFilters())
// When saving scope content: checked = specific to this page only, unchecked = dynamic (used for this and sub-pages)
const isSpecificToPage = ref(props.content?.is_specific_to_page ?? false)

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

// Reflect loaded content: default vs scope-specific (for the badge and checkbox sync)
const contentIsDefault = computed(() => !!props.content?.is_default)
// For scope content: true = specific to this page only, false = dynamic (used for this and sub-pages)
const contentIsSpecificToPage = computed(() => !!props.content?.is_specific_to_page)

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

const emptyOption = { value: '' as string | number, label: 'Select' }
const categoryOptions = computed(() => [
  emptyOption,
  ...props.categories.map((c) => ({ value: c.id as string | number, label: c.name })),
])
const subcategoryOptions = computed(() => [
  emptyOption,
  ...subcategories.value.map((s) => ({ value: s.id as string | number, label: s.name })),
])
const countryOptions = computed(() => [
  emptyOption,
  ...props.countries.map((c) => ({ value: c.id as string | number, label: c.name })),
])
const stateOptions = computed(() => [
  emptyOption,
  ...states.value.map((s) => ({ value: s.id as string | number, label: s.name })),
])
const cityOptions = computed(() => [
  emptyOption,
  ...cities.value.map((c) => ({ value: c.id as string | number, label: c.name })),
])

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

// Whenever content or search filters change (e.g. after search), always load content for this condition and keep option to update
watch(
  () => [props.content, props.searchFilters],
  () => {
    editAsDefault.value = props.content?.is_default ?? false
    isSpecificToPage.value = props.content?.is_specific_to_page ?? false
    syncFormToSource()
  },
  { deep: true }
)

onMounted(() => {
  setSearchFromFilters()
  // Sync Default checkbox with loaded content (checked when default content is shown)
  editAsDefault.value = props.content?.is_default ?? !hasSearchFilters.value
  isSpecificToPage.value = props.content?.is_specific_to_page ?? false
  syncFormToSource()
  // Load state options when Country is set; then re-apply state/city from URL (watchers clear them when country/state are set)
  loadStates().then(() => {
    const f = props.searchFilters
    if (f.state_id) searchStateId.value = f.state_id
    return loadCities()
  }).then(() => {
    const f = props.searchFilters
    if (f.city_id) searchCityId.value = f.city_id
  })
  // Show Sweet Alert when content was just updated/created (redirect with flash)
  const flash = page.props.flash as { success?: string; error?: string } | undefined
  if (flash?.success) success(flash.success)
  if (flash?.error) showError(flash.error)
})

watch(searchCategoryId, (newVal) => {
  if (newVal) {
    loadSubcategories(Number(newVal))
  } else {
    subcategories.value = []
    searchSubcategoryId.value = ''
  }
})
watch(searchCountryId, () => {
  searchStateId.value = ''
  searchCityId.value = ''
  states.value = []
  cities.value = []
  loadStates()
})
watch(searchStateId, () => {
  searchCityId.value = ''
  cities.value = []
  loadCities()
})
watch([searchCountryId, searchStateId], () => loadCities())

const submit = () => {
  const onSuccess = () => {
    success('Content saved successfully.')
  }
  const onError = (errors: Record<string, string>) => {
    const msg = Object.values(errors).flat().join(' ')
    if (msg) showError(msg)
  }
  // When a specific selection is chosen (category/city/etc.), always save to that scope
  // so the content is stored for this page. When no filters are set, update the global default.
  if (hasSearchFilters.value) {
    form.transform((data) => ({
      ...data,
      category_id: searchCategoryId.value ? Number(searchCategoryId.value) : null,
      subcategory_id: searchSubcategoryId.value ? Number(searchSubcategoryId.value) : null,
      city_id: searchCityId.value ? Number(searchCityId.value) : null,
      state_id: searchStateId.value ? Number(searchStateId.value) : null,
      country_id: searchCountryId.value ? Number(searchCountryId.value) : null,
      is_specific_to_page: isSpecificToPage.value,
    })).put(CONTENT_SCOPE_URL, { onSuccess, onError })
  } else {
    form.put(route('admin.content.default.update'), { onSuccess, onError })
  }
}
</script>
