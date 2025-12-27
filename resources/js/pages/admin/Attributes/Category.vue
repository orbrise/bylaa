<template>
  <AdminLayout>
    <Head :title="`${category.name} - Attributes`" />
    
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
        <span class="text-gray-700 dark:text-gray-300">Attributes</span>
      </nav>

      <!-- Header -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Category Attributes</h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Manage attributes for {{ category.name }}
          </p>
        </div>
        <button 
          @click="showAddModal = true"
          class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 dark:bg-brand-600 dark:hover:bg-brand-700"
        >
          Add Attribute
        </button>
      </div>

      <!-- Attributes Table -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-800/50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Name</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Type</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Required</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Searchable</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Filterable</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
              <tr v-for="attribute in attributes" :key="attribute.id" class="hover:bg-gray-50 dark:hover:bg-white/3">
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm font-medium text-gray-800 dark:text-white/90">{{ attribute.name }}</div>
                  <div class="text-xs text-gray-500 dark:text-gray-400">{{ attribute.slug }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">
                    {{ attribute.type }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span v-if="attribute.is_required" class="text-success-600 dark:text-success-400">Yes</span>
                  <span v-else class="text-gray-400">No</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span v-if="attribute.is_searchable" class="text-success-600 dark:text-success-400">Yes</span>
                  <span v-else class="text-gray-400">No</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span v-if="attribute.is_filterable" class="text-success-600 dark:text-success-400">Yes</span>
                  <span v-else class="text-gray-400">No</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span :class="attribute.is_active ? 'text-success-600 dark:text-success-400' : 'text-gray-400'" class="text-sm font-medium">
                    {{ attribute.is_active ? 'Active' : 'Inactive' }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                  <button 
                    @click="editAttribute(attribute)"
                    class="text-brand-500 hover:text-brand-600 dark:text-brand-400 mr-4"
                  >
                    Edit
                  </button>
                  <button 
                    @click="deleteAttribute(attribute)"
                    class="text-red-500 hover:text-red-600"
                  >
                    Delete
                  </button>
                </td>
              </tr>
              <tr v-if="attributes.length === 0">
                <td colspan="7" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                  No attributes found. Click "Add Attribute" to create one.
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Add/Edit Attribute Modal -->
    <div 
      v-if="showAddModal"
      class="fixed inset-0 z-50 flex items-center justify-center p-4"
      @click.self="closeModal"
    >
      <div class="absolute inset-0 bg-black/50 dark:bg-black/70" @click="closeModal"></div>
      
      <div class="relative w-full max-w-2xl bg-white rounded-2xl shadow-xl dark:bg-gray-800 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700 sticky top-0 bg-white dark:bg-gray-800">
          <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">
            {{ editingAttribute ? 'Edit Attribute' : 'Add Attribute' }}
          </h3>
          <button @click="closeModal" class="text-gray-400 hover:text-gray-500 dark:hover:text-gray-300">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
        
        <div class="p-6">
          <form @submit.prevent="saveAttribute" class="space-y-4">
            <div class="grid grid-cols-2 gap-4">
              <!-- Name -->
              <div>
                <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                  Name *
                </label>
                <input
                  id="name"
                  v-model="form.name"
                  @input="generateSlug"
                  type="text"
                  required
                  class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                  placeholder="Attribute name"
                />
                <p v-if="form.errors.name" class="mt-1 text-sm text-red-600 dark:text-red-400">
                  {{ form.errors.name }}
                </p>
              </div>

              <!-- Slug -->
              <div>
                <label for="slug" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                  Slug *
                </label>
                <input
                  id="slug"
                  v-model="form.slug"
                  type="text"
                  required
                  class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                  placeholder="attribute-slug"
                />
                <p v-if="form.errors.slug" class="mt-1 text-sm text-red-600 dark:text-red-400">
                  {{ form.errors.slug }}
                </p>
              </div>
            </div>

            <!-- Type -->
            <div>
              <label for="type" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                Type *
              </label>
              <select
                id="type"
                v-model="form.type"
                required
                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
              >
                <option value="text">Text</option>
                <option value="textarea">Textarea</option>
                <option value="number">Number</option>
                <option value="select">Select</option>
                <option value="checkbox">Checkbox</option>
                <option value="radio">Radio</option>
                <option value="date">Date</option>
              </select>
            </div>

            <!-- Options (for select, radio, checkbox) -->
            <div v-if="['select', 'radio', 'checkbox'].includes(form.type)">
              <label for="options" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                Options (one per line)
              </label>
              <textarea
                id="options"
                v-model="optionsText"
                rows="4"
                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                placeholder="Option 1&#10;Option 2&#10;Option 3"
              />
            </div>

            <!-- Help Text -->
            <div>
              <label for="help_text" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                Help Text
              </label>
              <input
                id="help_text"
                v-model="form.help_text"
                type="text"
                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                placeholder="Optional help text"
              />
            </div>

            <!-- Checkboxes -->
            <div class="grid grid-cols-2 gap-4">
              <label class="flex items-center cursor-pointer">
                <input
                  v-model="form.is_required"
                  type="checkbox"
                  class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500"
                />
                <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Required</span>
              </label>
              <label class="flex items-center cursor-pointer">
                <input
                  v-model="form.is_searchable"
                  type="checkbox"
                  class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500"
                />
                <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Searchable</span>
              </label>
              <label class="flex items-center cursor-pointer">
                <input
                  v-model="form.is_filterable"
                  type="checkbox"
                  class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500"
                />
                <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Filterable</span>
              </label>
              <label class="flex items-center cursor-pointer">
                <input
                  v-model="form.is_active"
                  type="checkbox"
                  class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500"
                />
                <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Active</span>
              </label>
            </div>

            <!-- Sort Order -->
            <div>
              <label for="sort_order" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                Sort Order
              </label>
              <input
                id="sort_order"
                v-model.number="form.sort_order"
                type="number"
                min="0"
                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                placeholder="0"
              />
            </div>

            <!-- Error Messages -->
            <div v-if="Object.keys(form.errors).length > 0" class="rounded-lg bg-red-50 border border-red-200 p-3 dark:bg-red-900/20 dark:border-red-800">
              <p class="text-sm text-red-800 dark:text-red-200 font-medium mb-1">Please fix the errors:</p>
              <ul class="text-sm text-red-700 dark:text-red-300 list-disc list-inside">
                <li v-for="(error, field) in form.errors" :key="field">{{ error }}</li>
              </ul>
            </div>

            <!-- Actions -->
            <div class="flex justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
              <button
                type="button"
                @click="closeModal"
                :disabled="form.processing"
                class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 disabled:opacity-50 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-600"
              >
                Cancel
              </button>
              <button
                type="submit"
                :disabled="form.processing"
                class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 disabled:opacity-50 dark:bg-brand-600 dark:hover:bg-brand-700"
              >
                <span v-if="form.processing" class="flex items-center">
                  <svg class="animate-spin -ml-1 mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                  </svg>
                  {{ editingAttribute ? 'Updating...' : 'Creating...' }}
                </span>
                <span v-else>{{ editingAttribute ? 'Update' : 'Create' }}</span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { ref, computed, watch } from 'vue'
import { Head, Link, router, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'

const { route } = useRoute()

interface CategoryAttribute {
  id: number
  name: string
  slug: string
  type: string
  options?: string[]
  help_text?: string
  is_required: boolean
  is_searchable: boolean
  is_filterable: boolean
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
  attributes: CategoryAttribute[]
}

const props = defineProps<Props>()

const showAddModal = ref(false)
const editingAttribute = ref<CategoryAttribute | null>(null)

const form = useForm({
  name: '',
  slug: '',
  type: 'text',
  options: [] as string[],
  help_text: '',
  is_required: false,
  is_searchable: false,
  is_filterable: false,
  is_active: true,
  sort_order: 0,
})

const optionsText = computed({
  get: () => form.options?.join('\n') || '',
  set: (value: string) => {
    form.options = value.split('\n').filter(opt => opt.trim())
  }
})

const generateSlug = () => {
  if (!editingAttribute.value && form.name) {
    form.slug = form.name
      .toLowerCase()
      .trim()
      .replace(/[^\w\s-]/g, '')
      .replace(/[\s_-]+/g, '-')
      .replace(/^-+|-+$/g, '')
  }
}

const editAttribute = (attribute: CategoryAttribute) => {
  editingAttribute.value = attribute
  form.name = attribute.name
  form.slug = attribute.slug
  form.type = attribute.type
  form.options = attribute.options || []
  form.help_text = attribute.help_text || ''
  form.is_required = attribute.is_required
  form.is_searchable = attribute.is_searchable
  form.is_filterable = attribute.is_filterable
  form.is_active = attribute.is_active
  form.sort_order = attribute.sort_order || 0
  showAddModal.value = true
}

const deleteAttribute = (attribute: CategoryAttribute) => {
  if (confirm('Are you sure you want to delete this attribute?')) {
    router.delete(route('admin.categories.attributes.destroy', { 
      category: props.category.id, 
      attribute: attribute.id 
    }), {
      preserveScroll: true,
      onSuccess: () => {
        router.reload()
      },
    })
  }
}

const saveAttribute = () => {
  if (editingAttribute.value) {
    form.put(route('admin.categories.attributes.update', { 
      category: props.category.id, 
      attribute: editingAttribute.value.id 
    }), {
      preserveScroll: true,
      onSuccess: () => {
        closeModal()
        router.reload()
      },
    })
  } else {
    form.post(route('admin.categories.attributes.store', { category: props.category.id }), {
      preserveScroll: true,
      onSuccess: () => {
        closeModal()
        router.reload()
      },
    })
  }
}

const closeModal = () => {
  showAddModal.value = false
  editingAttribute.value = null
  form.reset()
  form.clearErrors()
}
</script>

