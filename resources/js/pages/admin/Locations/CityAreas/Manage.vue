<template>
    <AdminLayout>

        <Head title="Manage City Areas" />

        <div class="space-y-8 w-full min-w-0">
            <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                <Link :href="route('admin.locations.countries.index')" class="hover:text-brand-500">Locations</Link>
                <span>/</span>
                <span class="text-gray-800 dark:text-white/90">City Areas</span>
            </div>

            <div>
                <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Manage City Areas</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Import areas via CSV, add single areas, or search a city to edit its areas
                </p>
            </div>

            <!-- Import Errors -->
            <div v-if="importErrors.length"
                class="rounded-lg border border-amber-200 bg-amber-50 p-4 dark:border-amber-800 dark:bg-amber-900/20">
                <p class="text-sm font-medium text-amber-800 dark:text-amber-200">Import completed with errors:</p>
                <ul class="mt-2 list-inside list-disc text-sm text-amber-700 dark:text-amber-300">
                    <li v-for="(err, i) in importErrors.slice(0, 5)" :key="i">{{ err }}</li>
                </ul>
                <p v-if="importErrors.length > 5" class="mt-1 text-sm text-amber-600">...and {{ importErrors.length - 5
                    }} more</p>
            </div>

            <!-- Section 1: Import Areas from CSV -->
            <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
                <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Import Areas from CSV</h2>
                <form @submit.prevent="submitImport" class="flex flex-wrap items-end gap-3">
                    <div class="min-w-[180px] flex-1">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Select
                            City</label>
                        <SearchableSelect v-model="importForm.city_id" :options="cityOptions"
                            placeholder="Select a city" />
                    </div>
                    <div class="min-w-[140px] flex-1">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Choose
                            File</label>
                        <input ref="importFileInput" type="file" accept=".csv,.txt"
                            class="w-full text-sm text-gray-500 file:mr-4 file:rounded-lg file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-brand-700 dark:file:bg-brand-900/30 dark:file:text-brand-300"
                            @change="onImportFileSelect" />
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <button type="submit" :disabled="!importForm.city_id || !importForm.file"
                            class="px-4 py-2 h-11 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 disabled:opacity-50 disabled:cursor-not-allowed">
                            Import CSV
                        </button>
                        <a :href="route('admin.locations.city-areas.sample-csv')"
                            class="px-4 py-2 h-11 flex items-center text-sm text-brand-500 hover:text-brand-600 hover:underline shrink-0">
                            Download Sample
                        </a>
                    </div>
                </form>
            </div>

            <!-- Section 2: Add Single Area -->
            <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
                <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Add Single Area</h2>
                <form @submit.prevent="submitAddSingle" class="flex flex-wrap items-end gap-3">
                    <div class="min-w-[180px] flex-1">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Select
                            City</label>
                        <SearchableSelect v-model="addSingleForm.city_id" :options="cityOptions"
                            placeholder="Select a city" />
                    </div>
                    <div class="min-w-[180px] flex-1">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Area Name</label>
                        <input v-model="addSingleForm.name" type="text" required placeholder="Enter the name"
                            class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                    </div>
                    <button type="submit" :disabled="addSingleForm.processing"
                        class="px-4 py-2 h-11 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 disabled:opacity-50 shrink-0">
                        {{ addSingleForm.processing ? 'Adding...' : 'Add Now' }}
                    </button>
                </form>
            </div>

            <!-- Section 3: Search City to Edit Areas -->
            <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
                <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Search Area for Edit</h2>
                <div class="flex flex-wrap items-end gap-4 mb-6">
                    <div class="min-w-[200px]">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Select
                            City</label>
                        <SearchableSelect v-model="searchCityId" :options="cityOptions" placeholder="Select a city" />
                    </div>
                    <button type="button" :disabled="!searchCityId || searchLoading" @click="loadAreas"
                        class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 disabled:opacity-50 disabled:cursor-not-allowed">
                        {{ searchLoading ? 'Loading...' : 'Search' }}
                    </button>
                </div>

                <div v-if="editingAreas.length > 0" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div v-for="area in editingAreas" :key="area.id"
                            class="flex flex-wrap items-center gap-3 rounded-lg border border-gray-200 dark:border-gray-700 p-3">
                            <input v-model="area._editName" type="text"
                                class="flex-1 min-w-0 h-10 rounded-lg border border-gray-300 bg-white px-3 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                            <label class="flex items-center gap-2 shrink-0 cursor-pointer">
                                <input v-model="area._editIsPopular" type="checkbox"
                                    class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700" />
                                <span class="text-sm text-gray-700 dark:text-gray-300">Is Top</span>
                            </label>
                            <button type="button"
                                @click="area._editIsPopular = !area._editIsPopular"
                                :class="[
                                    'shrink-0 rounded-lg px-3 py-1.5 text-sm font-medium transition-colors',
                                    area._editIsPopular
                                        ? 'bg-brand-500 text-white hover:bg-brand-600'
                                        : 'bg-gray-200 text-gray-700 hover:bg-gray-300 dark:bg-gray-600 dark:text-gray-200 dark:hover:bg-gray-500'
                                ]">
                                {{ area._editIsPopular ? 'Top' : 'Set as Top' }}
                            </button>
                            <div class="flex gap-2 shrink-0">
                                <button type="button" @click="updateArea(area)" :disabled="area._saving"
                                    class="px-3 py-1.5 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 disabled:opacity-50">
                                    {{ area._saving ? '...' : 'Update' }}
                                </button>
                                <button type="button" @click="deleteArea(area)" :disabled="area._deleting"
                                    class="px-3 py-1.5 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 disabled:opacity-50">
                                    {{ area._deleting ? '...' : 'Delete' }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <p v-else-if="searchDone && editingAreas.length === 0" class="text-sm text-gray-500 dark:text-gray-400">
                    No areas found for this city.
                </p>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { Head, Link, router, usePage } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import SearchableSelect from '@/components/admin/forms/FormElements/SearchableSelect.vue'
import { useRoute } from '@/composables/useRoute'
import { useSweetAlert } from '@/composables/useSweetAlert'
import axios from 'axios'

const { route } = useRoute()
const { toast, confirm } = useSweetAlert()
const page = usePage()

const importFileInput = ref<HTMLInputElement | null>(null)

const props = defineProps<{
    defaultCountry: { id: number; name: string } | null
    cities: Array<{ id: number; name: string }>
}>()

const cityOptions = computed(() =>
    (props.cities || []).map((c) => ({ value: c.id, label: c.name }))
)

const importErrors = computed(() => (page.props.flash as { import_errors?: string[] })?.import_errors || [])

onMounted(() => {
    const flash = page.props.flash as { success?: string } | undefined
    if (flash?.success) toast(flash.success, 'success')
})

const importForm = ref({
    city_id: '' as string | number,
    file: null as File | null,
})

const addSingleForm = ref({
    city_id: '' as string | number,
    name: '',
    processing: false,
})

const searchCityId = ref('' as string | number)
const editingAreas = ref<Array<{
    id: number
    name: string
    slug: string
    is_popular: boolean
    _editName: string
    _editIsPopular: boolean
    _saving?: boolean
    _deleting?: boolean
}>>([])
const searchLoading = ref(false)
const searchDone = ref(false)

const onImportFileSelect = (e: Event) => {
    const target = e.target as HTMLInputElement
    importForm.value.file = target.files?.[0] || null
}

const submitImport = async () => {
    if (!importForm.value.city_id || !importForm.value.file) return
    const formData = new FormData()
    formData.append('city_id', String(importForm.value.city_id))
    formData.append('file', importForm.value.file)
    formData.append('_method', 'POST')
    router.post(route('admin.locations.city-areas.import'), formData, {
        forceFormData: true,
        onSuccess: () => {
            importForm.value.file = null
            if (importFileInput.value) importFileInput.value.value = ''
            if (searchCityId.value === importForm.value.city_id) {
                loadAreas()
            }
        },
        onError: (errors) => {
            toast(Object.values(errors).flat().join(' '), 'error')
        },
    })
}

const submitAddSingle = async () => {
    if (!addSingleForm.value.city_id || !addSingleForm.value.name.trim()) return
    addSingleForm.value.processing = true
    router.post(route('admin.locations.city-areas.store-single'), {
        city_id: addSingleForm.value.city_id,
        name: addSingleForm.value.name.trim(),
    }, {
        onSuccess: () => {
            toast('Area saved successfully', 'success')
            addSingleForm.value.name = ''
            if (searchCityId.value === addSingleForm.value.city_id) {
                loadAreas()
            }
        },
        onError: (errors) => {
            toast(Object.values(errors).flat().join(' '), 'error')
        },
        onFinish: () => {
            addSingleForm.value.processing = false
        },
    })
}

const loadAreas = async () => {
    if (!searchCityId.value) return
    searchLoading.value = true
    searchDone.value = false
    try {
        const { data } = await axios.get(route('admin.locations.city-areas.search'), {
            params: { city_id: searchCityId.value },
        })
        editingAreas.value = (data.areas || []).map((a: { id: number; name: string; slug: string; is_popular?: boolean }) => ({
            ...a,
            is_popular: !!a.is_popular,
            _editName: a.name,
            _editIsPopular: !!a.is_popular,
            _saving: false,
            _deleting: false,
        }))
        searchDone.value = true
    } catch (e: any) {
        toast(e?.response?.data?.message || 'Failed to load areas', 'error')
    } finally {
        searchLoading.value = false
    }
}

const updateArea = async (area: { id: number; name?: string; is_popular?: boolean; _editName: string; _editIsPopular: boolean; _saving?: boolean }) => {
    if (!area._editName.trim()) return
    area._saving = true
    try {
        const { data } = await axios.put(route('admin.locations.city-areas.update-manage', { cityArea: area.id }), {
            name: area._editName.trim(),
            is_popular: area._editIsPopular,
        })
        if (data?.success) {
            toast(area._editIsPopular ? 'Area set as top.' : 'Area unset from top.', 'success')
            area.name = area._editName.trim()
            area.is_popular = area._editIsPopular
        }
    } catch (e: any) {
        const msg = e?.response?.data?.errors?.name?.[0] || e?.response?.data?.message || 'Failed to update'
        toast(msg, 'error')
    } finally {
        area._saving = false
    }
}

const deleteArea = async (area: { id: number; name: string; _deleting?: boolean }) => {
    const { isConfirmed } = await confirm(`Delete "${area.name}"?`)
    if (!isConfirmed) return
    area._deleting = true
    try {
        await axios.delete(route('admin.locations.city-areas.destroy-manage', { cityArea: area.id }))
        toast('Area deleted successfully', 'success')
        editingAreas.value = editingAreas.value.filter((a) => a.id !== area.id)
    } catch (e: any) {
        toast(e?.response?.data?.message || 'Failed to delete', 'error')
    } finally {
        area._deleting = false
    }
}
</script>
