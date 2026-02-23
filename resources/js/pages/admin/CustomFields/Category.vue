<template>
  <AdminLayout>
    <Head :title="`${category.name} - Custom Fields`" />
    
    <div class="space-y-6">
      <!-- Breadcrumb -->
      <nav class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.categories.index')" class="hover:text-gray-700 dark:hover:text-gray-300">
          Categories
        </Link>
        <span>/</span>
        <Link :href="route('admin.categories.show', { category: category.id })" class="hover:text-gray-700 dark:hover:text-gray-300">
          {{ category.name }}
        </Link>
        <span>/</span>
        <span class="text-gray-700 dark:text-gray-300">Custom Fields</span>
      </nav>

      <!-- Header -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Custom Fields</h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Manage custom fields for {{ category.name }}
          </p>
        </div>
        <Link 
          :href="route('admin.categories.custom-fields.create', { category: category.id })"
          class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 dark:bg-brand-600 dark:hover:bg-brand-700"
        >
          Add Custom Field
        </Link>
      </div>

      <!-- Custom Fields Table -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-800/50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider w-12">Icon</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Name</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Type</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Required</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Searchable</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Filterable</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Highlighted</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
              <tr v-for="customField in customFields" :key="customField.id" class="hover:bg-gray-50 dark:hover:bg-white/3">
                <td class="px-6 py-4 whitespace-nowrap">
                  <div v-if="customField.icon" class="w-8 h-8 flex items-center justify-center [&>svg]:w-4 [&>svg]:h-4 [&>svg]:text-gray-500 dark:[&>svg]:text-gray-400" v-html="customField.icon" />
                  <span v-else class="text-gray-300 dark:text-gray-600">—</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm font-medium text-gray-800 dark:text-white/90">{{ customField.name }}</div>
                  <div class="text-xs text-gray-500 dark:text-gray-400">{{ customField.slug }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">
                    {{ customField.type }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span v-if="customField.is_required" class="text-success-600 dark:text-success-400">Yes</span>
                  <span v-else class="text-gray-400">No</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span v-if="customField.is_searchable" class="text-success-600 dark:text-success-400">Yes</span>
                  <span v-else class="text-gray-400">No</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span v-if="customField.is_filterable" class="text-success-600 dark:text-success-400">Yes</span>
                  <span v-else class="text-gray-400">No</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <button
                    type="button"
                    role="switch"
                    :aria-checked="customField.is_highlighted"
                    :disabled="togglingId === customField.id"
                    :title="customField.is_highlighted ? 'Remove from highlights' : 'Show in highlights'"
                    class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                    :class="customField.is_highlighted ? 'bg-amber-500 dark:bg-amber-600' : 'bg-gray-200 dark:bg-gray-600'"
                    @click="toggleHighlighted(customField)"
                  >
                    <span
                      class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200"
                      :class="customField.is_highlighted ? 'translate-x-5' : 'translate-x-0.5'"
                    />
                  </button>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span :class="customField.is_active ? 'text-success-600 dark:text-success-400' : 'text-gray-400'" class="text-sm font-medium">
                    {{ customField.is_active ? 'Active' : 'Inactive' }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right">
                  <div class="flex items-center justify-end gap-2">
                    <Link 
                      :href="route('admin.categories.custom-fields.edit', { category: category.id, customField: customField.id })"
                      class="p-2 text-blue-500 hover:text-blue-600 hover:bg-blue-50 dark:text-blue-400 dark:hover:bg-blue-500/10 rounded-lg transition-colors"
                      title="Edit"
                    >
                      <EditIcon class="w-5 h-5" />
                    </Link>
                    <button 
                      @click="deleteCustomField(customField)"
                      class="p-2 text-red-500 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-500/10 rounded-lg transition-colors"
                      title="Delete"
                    >
                      <TrashIcon class="w-5 h-5" />
                    </button>
                  </div>
                </td>
              </tr>
              <tr v-if="!customFields || customFields.length === 0">
                <td colspan="9" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                  No custom fields found. Click "Add Custom Field" to create one.
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { Head, Link, router, usePage } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'
import { useSweetAlert } from '@/composables/useSweetAlert'
import { EditIcon, TrashIcon } from '@/icons'
import axios from 'axios'

const { route } = useRoute()
const { confirm, success, error, handleFlashMessages } = useSweetAlert()
const page = usePage()
const togglingId = ref<number | null>(null)

interface CustomField {
  id: number
  name: string
  slug: string
  icon?: string | null
  type: string
  options?: string[]
  help_text?: string
  is_required: boolean
  is_searchable: boolean
  is_filterable: boolean
  is_highlighted?: boolean
  is_active: boolean
  sort_order: number
}

interface Category {
  id: number
  name: string
  slug: string
}

interface Props {
  category: Category
  customFields?: CustomField[]
}

const props = withDefaults(defineProps<Props>(), {
  customFields: () => [],
})

// Handle flash messages on mount
onMounted(() => {
  if (page.props.flash) {
    handleFlashMessages(page.props.flash as any)
  }
})

async function toggleHighlighted(customField: CustomField) {
  togglingId.value = customField.id
  try {
    const { data } = await axios.patch<{ success: boolean; is_highlighted: boolean }>(
      route('admin.categories.custom-fields.toggle-highlighted', {
        category: props.category.id,
        customField: customField.id,
      })
    )
    if (data.success) {
      customField.is_highlighted = data.is_highlighted
      success(data.is_highlighted ? 'Field will appear in Highlights on ad details.' : 'Field removed from Highlights.')
    }
  } catch {
    error('Failed to update highlighted status.')
  } finally {
    togglingId.value = null
  }
}

const deleteCustomField = async (customField: CustomField) => {
  const result = await confirm(
    `Are you sure you want to delete "${customField.name}"? This action cannot be undone.`,
    'Delete Custom Field?'
  )

  if (result.isConfirmed) {
    router.delete(route('admin.categories.custom-fields.destroy', { 
      category: props.category.id, 
      customField: customField.id 
    }), {
      preserveScroll: true,
      onSuccess: () => {
        success('Custom field deleted successfully!')
        router.reload()
      },
      onError: () => {
        error('Failed to delete custom field. Please try again.')
      },
    })
  }
}
</script>
