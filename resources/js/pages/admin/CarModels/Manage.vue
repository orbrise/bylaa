<template>
  <AdminLayout>
    <Head title="Manage Car Models" />

    <div class="space-y-8 w-full min-w-0">
      <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.settings.index')" class="hover:text-brand-500">Settings</Link>
        <span>/</span>
        <span class="text-gray-800 dark:text-white/90">Car Models</span>
      </div>

      <div>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Manage Car Models</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
          Import models via CSV, add single models, or search a company to edit its models
        </p>
      </div>

      <!-- Import Errors -->
      <div v-if="importErrors.length" class="rounded-lg border border-amber-200 bg-amber-50 p-4 dark:border-amber-800 dark:bg-amber-900/20">
        <p class="text-sm font-medium text-amber-800 dark:text-amber-200">Import completed with errors:</p>
        <ul class="mt-2 list-inside list-disc text-sm text-amber-700 dark:text-amber-300">
          <li v-for="(err, i) in importErrors.slice(0, 5)" :key="i">{{ err }}</li>
        </ul>
        <p v-if="importErrors.length > 5" class="mt-1 text-sm text-amber-600">...and {{ importErrors.length - 5 }} more</p>
      </div>

      <!-- Section 1: Import Models from CSV -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
        <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Import Models from CSV</h2>
        <form @submit.prevent="submitImport" class="flex flex-wrap items-end gap-3">
          <div class="min-w-[180px] flex-1">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Select Company</label>
            <select
              v-model="importForm.car_company_id"
              required
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            >
              <option value="">Select a company</option>
              <option v-for="c in (companies || [])" :key="c.id" :value="c.id">{{ c.name }}</option>
            </select>
          </div>
          <div class="min-w-[140px] flex-1">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Choose File</label>
            <input
              ref="importFileInput"
              type="file"
              accept=".csv,.txt"
              class="w-full text-sm text-gray-500 file:mr-4 file:rounded-lg file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-brand-700 dark:file:bg-brand-900/30 dark:file:text-brand-300"
              @change="onImportFileSelect"
            />
          </div>
          <div class="flex items-center gap-2 shrink-0">
            <button
              type="submit"
              :disabled="!importForm.car_company_id || !importForm.file"
              class="px-4 py-2 h-11 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              Import CSV
            </button>
            <a
              :href="route('admin.car-models.sample-csv')"
              class="px-4 py-2 h-11 flex items-center text-sm text-brand-500 hover:text-brand-600 hover:underline shrink-0"
            >
              Download Sample
            </a>
          </div>
        </form>
      </div>

      <!-- Section 2: Add Single Model -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
        <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Add Single Model</h2>
        <form @submit.prevent="submitAddSingle" class="flex flex-wrap items-end gap-3">
          <div class="min-w-[180px] flex-1">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Select Company</label>
            <select
              v-model="addSingleForm.car_company_id"
              required
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            >
              <option value="">Select a company</option>
              <option v-for="c in (companies || [])" :key="c.id" :value="c.id">{{ c.name }}</option>
            </select>
          </div>
          <div class="min-w-[180px] flex-1">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Model Name</label>
            <input
              v-model="addSingleForm.name"
              type="text"
              required
              placeholder="Enter the model name"
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            />
          </div>
          <button
            type="submit"
            :disabled="addSingleForm.processing"
            class="px-4 py-2 h-11 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 disabled:opacity-50 shrink-0"
          >
            {{ addSingleForm.processing ? 'Adding...' : 'Add Now' }}
          </button>
        </form>
      </div>

      <!-- Section 3: Search Company to Edit Models -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
        <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Search Models for Edit</h2>
        <div class="flex flex-wrap items-end gap-4 mb-6">
          <div class="min-w-[200px]">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Select Company</label>
            <select
              v-model="searchCompanyId"
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            >
              <option value="">Select a company</option>
              <option v-for="c in (companies || [])" :key="c.id" :value="c.id">{{ c.name }}</option>
            </select>
          </div>
          <button
            type="button"
            :disabled="!searchCompanyId || searchLoading"
            @click="loadModels"
            class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            {{ searchLoading ? 'Loading...' : 'Search' }}
          </button>
        </div>

        <div v-if="editingModels.length > 0" class="space-y-4">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div
              v-for="model in editingModels"
              :key="model.id"
              class="flex items-center gap-3 rounded-lg border border-gray-200 dark:border-gray-700 p-3"
            >
              <input
                v-model="model._editName"
                type="text"
                class="flex-1 h-10 rounded-lg border border-gray-300 bg-white px-3 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
              />
              <div class="flex gap-2 shrink-0">
                <button
                  type="button"
                  @click="updateModel(model)"
                  :disabled="model._saving"
                  class="px-3 py-1.5 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 disabled:opacity-50"
                >
                  {{ model._saving ? '...' : 'Update' }}
                </button>
                <button
                  type="button"
                  @click="deleteModel(model)"
                  :disabled="model._deleting"
                  class="px-3 py-1.5 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 disabled:opacity-50"
                >
                  {{ model._deleting ? '...' : 'Delete' }}
                </button>
              </div>
            </div>
          </div>
        </div>
        <p v-else-if="searchDone && editingModels.length === 0" class="text-sm text-gray-500 dark:text-gray-400">
          No models found for this company.
        </p>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { Head, Link, router, usePage } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'
import { useSweetAlert } from '@/composables/useSweetAlert'
import axios from 'axios'

const { route } = useRoute()
const { toast, confirm } = useSweetAlert()
const page = usePage()

const importFileInput = ref<HTMLInputElement | null>(null)

const props = defineProps<{
  companies: Array<{ id: number; name: string }>
}>()

const importErrors = computed(() => (page.props.flash as { import_errors?: string[] })?.import_errors || [])

onMounted(() => {
  const flash = page.props.flash as { success?: string } | undefined
  if (flash?.success) toast(flash.success, 'success')
})

const importForm = ref({
  car_company_id: '' as string | number,
  file: null as File | null,
})

const addSingleForm = ref({
  car_company_id: '' as string | number,
  name: '',
  processing: false,
})

const searchCompanyId = ref('' as string | number)
const editingModels = ref<Array<{
  id: number
  name: string
  slug: string
  _editName: string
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
  if (!importForm.value.car_company_id || !importForm.value.file) return
  const formData = new FormData()
  formData.append('car_company_id', String(importForm.value.car_company_id))
  formData.append('file', importForm.value.file)
  formData.append('_method', 'POST')
  router.post(route('admin.car-models.import'), formData, {
    forceFormData: true,
    onSuccess: () => {
      importForm.value.file = null
      if (importFileInput.value) importFileInput.value.value = ''
      if (searchCompanyId.value === importForm.value.car_company_id) {
        loadModels()
      }
    },
    onError: (errors) => {
      toast(Object.values(errors).flat().join(' '), 'error')
    },
  })
}

const submitAddSingle = async () => {
  if (!addSingleForm.value.car_company_id || !addSingleForm.value.name.trim()) return
  addSingleForm.value.processing = true
  router.post(route('admin.car-models.store'), {
    car_company_id: addSingleForm.value.car_company_id,
    name: addSingleForm.value.name.trim(),
  }, {
    onSuccess: () => {
      toast('Model saved successfully', 'success')
      addSingleForm.value.name = ''
      if (searchCompanyId.value === addSingleForm.value.car_company_id) {
        loadModels()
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

const loadModels = async () => {
  if (!searchCompanyId.value) return
  searchLoading.value = true
  searchDone.value = false
  try {
    const { data } = await axios.get(route('admin.car-models.search'), {
      params: { car_company_id: searchCompanyId.value },
    })
    editingModels.value = (data.models || []).map((m: { id: number; name: string; slug: string }) => ({
      ...m,
      _editName: m.name,
      _saving: false,
      _deleting: false,
    }))
    searchDone.value = true
  } catch (e: any) {
    toast(e?.response?.data?.message || 'Failed to load models', 'error')
  } finally {
    searchLoading.value = false
  }
}

const updateModel = async (model: { id: number; _editName: string; _saving?: boolean }) => {
  if (!model._editName.trim()) return
  model._saving = true
  try {
    const { data } = await axios.put(route('admin.car-models.update', { carModel: model.id }), {
      name: model._editName.trim(),
    })
    if (data?.success) {
      toast('Model updated successfully', 'success')
      model.name = model._editName.trim()
    }
  } catch (e: any) {
    const msg = e?.response?.data?.errors?.name?.[0] || e?.response?.data?.message || 'Failed to update'
    toast(msg, 'error')
  } finally {
    model._saving = false
  }
}

const deleteModel = async (model: { id: number; name: string; _deleting?: boolean }) => {
  const { isConfirmed } = await confirm(`Delete "${model.name}"?`)
  if (!isConfirmed) return
  model._deleting = true
  try {
    await axios.delete(route('admin.car-models.destroy', { carModel: model.id }))
    toast('Model deleted successfully', 'success')
    editingModels.value = editingModels.value.filter((m) => m.id !== model.id)
  } catch (e: any) {
    toast(e?.response?.data?.message || 'Failed to delete', 'error')
  } finally {
    model._deleting = false
  }
}
</script>
