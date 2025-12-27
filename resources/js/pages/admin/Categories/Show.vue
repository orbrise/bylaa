<template>
  <AdminLayout>
    <Head :title="`${category.name} - Categories`" />
    
    <div class="space-y-6">
      <!-- Breadcrumb -->
      <nav class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.categories.index')" class="hover:text-gray-700 dark:hover:text-gray-300">
          Categories
        </Link>
        <span>/</span>
        <span class="text-gray-700 dark:text-gray-300">{{ category.name }}</span>
      </nav>

      <!-- Header -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">{{ category.name }}</h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Manage subcategories for this category
          </p>
        </div>
        <button 
          @click="showAddModal = true"
          class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 dark:bg-brand-600 dark:hover:bg-brand-700"
        >
          Add Subcategory
        </button>
      </div>

      <!-- Category Info Card -->
      <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <div>
            <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Slug</label>
            <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ category.slug }}</p>
          </div>
          <div>
            <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Status</label>
            <p class="mt-1">
              <span :class="category.is_active ? 'text-success-600 dark:text-success-400' : 'text-gray-400'" class="text-sm font-medium">
                {{ category.is_active ? 'Active' : 'Inactive' }}
              </span>
            </p>
          </div>
          <div>
            <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Subcategories</label>
            <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ subcategories.length }}</p>
          </div>
        </div>
        <div v-if="category.description" class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-800">
          <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Description</label>
          <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ category.description }}</p>
        </div>
      </div>

      <!-- Subcategories Table -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-800">
          <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90">Subcategories</h2>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-800/50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Name</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Slug</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Sort Order</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Created</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
              <tr v-for="subcategory in subcategories" :key="subcategory.id" class="hover:bg-gray-50 dark:hover:bg-white/[0.03]">
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm font-medium text-gray-800 dark:text-white/90">{{ subcategory.name }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-500 dark:text-gray-400">{{ subcategory.slug }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span :class="subcategory.is_active ? 'text-success-600 dark:text-success-400' : 'text-gray-400'" class="text-sm font-medium">
                    {{ subcategory.is_active ? 'Active' : 'Inactive' }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-500 dark:text-gray-400">{{ subcategory.sort_order || 0 }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-500 dark:text-gray-400">{{ formatDate(subcategory.created_at) }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                  <button 
                    @click="editSubcategory(subcategory)"
                    class="text-brand-500 hover:text-brand-600 dark:text-brand-400 mr-4"
                  >
                    Edit
                  </button>
                  <button 
                    @click="deleteSubcategory(subcategory)"
                    class="text-red-500 hover:text-red-600"
                  >
                    Delete
                  </button>
                </td>
              </tr>
              <tr v-if="subcategories.length === 0">
                <td colspan="6" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                  No subcategories found. Click "Add Subcategory" to create one.
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Add/Edit Subcategory Modal -->
    <div 
      v-if="showAddModal"
      class="fixed inset-0 z-50 flex items-center justify-center p-4"
      @click.self="closeModal"
    >
      <!-- Backdrop -->
      <div class="absolute inset-0 bg-black/50 dark:bg-black/70" @click="closeModal"></div>
      
      <!-- Modal Content -->
      <div class="relative w-full max-w-md bg-white rounded-2xl shadow-xl dark:bg-gray-800">
        <!-- Header -->
        <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
          <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">
            {{ editingSubcategory ? 'Edit Subcategory' : 'Add Subcategory' }}
          </h3>
          <button 
            @click="closeModal" 
            class="text-gray-400 hover:text-gray-500 dark:hover:text-gray-300 transition-colors"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
        
        <!-- Form -->
        <div class="p-6">

          <form @submit.prevent="saveSubcategory" class="space-y-4">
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
                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                placeholder="Enter subcategory name"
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
                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                placeholder="subcategory-slug"
              />
              <p v-if="form.errors.slug" class="mt-1 text-sm text-red-600 dark:text-red-400">
                {{ form.errors.slug }}
              </p>
            </div>

            <!-- Description -->
            <div>
              <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                Description
              </label>
              <textarea
                id="description"
                v-model="form.description"
                rows="3"
                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                placeholder="Optional description"
              />
            </div>

            <!-- Sort Order & Active -->
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label for="sort_order" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                  Sort Order
                </label>
                <input
                  id="sort_order"
                  v-model.number="form.sort_order"
                  type="number"
                  min="0"
                  class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
                  placeholder="0"
                />
              </div>
              <div class="flex items-end">
                <label class="flex items-center cursor-pointer">
                  <input
                    id="is_active"
                    v-model="form.is_active"
                    type="checkbox"
                    class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700"
                  />
                  <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Active</span>
                </label>
              </div>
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
                  {{ editingSubcategory ? 'Updating...' : 'Creating...' }}
                </span>
                <span v-else>{{ editingSubcategory ? 'Update' : 'Create' }}</span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { ref, reactive } from 'vue'
import { Head, Link, router, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'

const { route } = useRoute()

interface Subcategory {
  id: number
  name: string
  slug: string
  is_active: boolean
  sort_order: number
  created_at: string
}

interface Category {
  id: number
  name: string
  slug: string
  description?: string
  is_active: boolean
}

interface Props {
  category: Category
  subcategories: Subcategory[]
}

const props = defineProps<Props>()

const showAddModal = ref(false)
const editingSubcategory = ref<Subcategory | null>(null)

const form = useForm({
  name: '',
  slug: '',
  description: '',
  sort_order: 0,
  is_active: true,
})

// Generate slug from name
const generateSlug = () => {
  if (!editingSubcategory.value && form.name) {
    form.slug = form.name
      .toLowerCase()
      .trim()
      .replace(/[^\w\s-]/g, '') // Remove special characters
      .replace(/[\s_-]+/g, '-') // Replace spaces and underscores with hyphens
      .replace(/^-+|-+$/g, '') // Remove leading/trailing hyphens
  }
}

const formatDate = (date: string) => {
  if (!date) return ''
  const d = new Date(date)
  return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
}

const editSubcategory = (subcategory: Subcategory) => {
  editingSubcategory.value = subcategory
  form.name = subcategory.name
  form.slug = subcategory.slug
  form.description = (subcategory as any).description || ''
  form.sort_order = subcategory.sort_order || 0
  form.is_active = subcategory.is_active
  showAddModal.value = true
}

const deleteSubcategory = (subcategory: Subcategory) => {
  if (confirm('Are you sure you want to delete this subcategory?')) {
    router.delete(route('admin.categories.subcategories.destroy', { 
      category: props.category.id, 
      subcategory: subcategory.id 
    }), {
      preserveScroll: true,
      onSuccess: () => {
        // Reload the page to refresh subcategories list
        router.reload()
      },
    })
  }
}

const saveSubcategory = () => {
  if (editingSubcategory.value) {
    // Update existing subcategory
    form.put(route('admin.categories.subcategories.update', { 
      category: props.category.id, 
      subcategory: editingSubcategory.value.id 
    }), {
      preserveScroll: true,
      onSuccess: () => {
        closeModal()
        router.reload()
      },
    })
  } else {
    // Create new subcategory
    form.post(route('admin.categories.subcategories.store', { category: props.category.id }), {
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
  editingSubcategory.value = null
  form.reset()
  form.clearErrors()
}
</script>

