<template>
  <AdminLayout>
    <Head :title="`Edit ${category.name} - Categories`" />
    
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
        <span class="text-gray-700 dark:text-gray-300">Edit</span>
      </nav>

      <!-- Header -->
      <div>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Edit Category</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
          Update category information
        </p>
      </div>

      <!-- Form -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] p-6">
        <form @submit.prevent="submit" class="space-y-6">
          <!-- Name -->
          <div>
            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Name *
            </label>
            <input
              id="name"
              v-model="form.name"
              type="text"
              required
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
              placeholder="Enter category name"
            />
            <p v-if="errors.name" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ errors.name }}
            </p>
          </div>

          <!-- Slug -->
          <div>
            <label for="slug" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Slug *
            </label>
            <input
              id="slug"
              v-model="form.slug"
              type="text"
              required
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
              placeholder="category-slug"
            />
            <p v-if="errors.slug" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ errors.slug }}
            </p>
          </div>

          <!-- Parent Category -->
          <div>
            <label for="parent_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Parent Category
            </label>
            <SearchableSelect
              id="parent_id"
              v-model="form.parent_id"
              :options="parentCategoryOptions"
              placeholder="None (Main Category)"
            />
            <p v-if="errors.parent_id" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ errors.parent_id }}
            </p>
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
              Select a parent category to make this a subcategory, or leave as "None" for a main category.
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
              rows="4"
              class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
              placeholder="Optional description"
            />
          </div>

          <!-- Icon -->
          <div>
            <label for="icon" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Icon (SVG code or SVG file)
            </label>
            <div class="mb-2">
              <input
                id="icon_file"
                type="file"
                accept=".svg,image/svg+xml"
                @change="handleIconFileChange"
                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
              />
              <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Or paste SVG code below:</p>
            </div>
            <textarea
              id="icon"
              v-model="form.icon"
              rows="4"
              class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400 font-mono text-xs"
              placeholder="Paste SVG code here"
            />
            <div v-if="form.icon" class="mt-2 p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
              <label class="text-xs text-gray-500 dark:text-gray-400 mb-1 block">Preview:</label>
              <div class="w-12 h-12 flex items-center justify-center border border-gray-200 dark:border-gray-600 rounded" v-html="form.icon"></div>
            </div>
            <div v-else-if="form.thumb_image_url" class="mt-2 p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
              <label class="text-xs text-gray-500 dark:text-gray-400 mb-1 block">Current Icon:</label>
              <div class="w-12 h-12 flex items-center justify-center border border-gray-200 dark:border-gray-600 rounded" v-html="category.icon"></div>
            </div>
          </div>

          <!-- Thumb Image -->
          <div>
            <label for="thumb_image" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Thumbnail Image
            </label>
            <input
              id="thumb_image"
              type="file"
              accept="image/*"
              @change="handleThumbImageChange"
              class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
            />
            <p v-if="form.thumb_image_preview" class="mt-2">
              <img :src="form.thumb_image_preview" alt="Preview" class="w-32 h-32 rounded-lg object-cover border border-gray-200 dark:border-gray-600" />
            </p>
            <p v-else-if="form.thumb_image_url" class="mt-2">
              <img :src="getImageUrl(form.thumb_image_url)" alt="Current" class="w-32 h-32 rounded-lg object-cover border border-gray-200 dark:border-gray-600" />
            </p>
          </div>

          <!-- Color -->
          <div>
            <label for="color" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Color
            </label>
            <div class="flex items-center space-x-3">
              <input
                id="color"
                v-model="form.color"
                type="color"
                class="h-11 w-20 rounded-lg border border-gray-300 bg-white cursor-pointer focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:focus:border-brand-400"
              />
              <input
                v-model="form.color"
                type="text"
                pattern="^#[0-9A-Fa-f]{6}$"
                placeholder="#000000"
                class="flex-1 h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
              />
            </div>
            <p v-if="errors.color" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ errors.color }}
            </p>
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
              Select a hex color code for the category (e.g., #FF5733)
            </p>
          </div>

          <!-- Sort Order & Active -->
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label for="sort_order" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Sort Order
              </label>
              <input
                id="sort_order"
                v-model.number="form.sort_order"
                type="number"
                min="0"
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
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
          <div v-if="Object.keys(errors).length > 0" class="rounded-lg bg-red-50 border border-red-200 p-4 dark:bg-red-900/20 dark:border-red-800">
            <p class="text-sm text-red-800 dark:text-red-200 font-medium mb-2">Please fix the errors:</p>
            <ul class="text-sm text-red-700 dark:text-red-300 list-disc list-inside">
              <li v-for="(error, field) in errors" :key="field">{{ error }}</li>
            </ul>
          </div>

          <!-- Actions -->
          <div class="flex justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
            <Link
              :href="route('admin.categories.show', { category: category.id })"
              class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-600"
            >
              Cancel
            </Link>
            <button
              type="submit"
              :disabled="processing"
              class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 disabled:opacity-50 dark:bg-brand-600 dark:hover:bg-brand-700"
            >
              <span v-if="processing" class="flex items-center">
                <svg class="animate-spin -ml-1 mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Updating...
              </span>
              <span v-else>Update Category</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'
import SearchableSelect from '@/components/admin/forms/FormElements/SearchableSelect.vue'
import { useSweetAlert } from '@/composables/useSweetAlert'
import axios from 'axios'

const { route } = useRoute()
const { success: showSuccess, error: showError } = useSweetAlert()

interface Category {
  id: number
  name: string
  slug: string
  description?: string
  is_active: boolean
  thumb_image?: string
  icon?: string
  sort_order?: number
  parent_id?: number | null
  color?: string
}

interface ParentCategory {
  id: number
  name: string
  slug: string
  parent_id?: number | null
  level: number
}

interface Props {
  category: Category
  availableParents?: ParentCategory[]
}

const props = withDefaults(defineProps<Props>(), {
  availableParents: () => [],
})

const form = ref({
  name: props.category.name,
  slug: props.category.slug,
  description: props.category.description || '',
  parent_id: props.category.parent_id || null,
  sort_order: props.category.sort_order || 0,
  is_active: props.category.is_active,
  icon: props.category.icon || '',
  icon_file: null as File | null,
  thumb_image: null as File | null,
  thumb_image_preview: '',
  thumb_image_url: props.category.thumb_image || '',
  color: props.category.color || '',
})

const processing = ref(false)
const errors = ref<Record<string, string>>({})

const getCategoryIndent = (level: number) => {
  return '  '.repeat(level - 1) + (level > 1 ? '└─ ' : '')
}

// Transform categories to options format for SearchableSelect
const parentCategoryOptions = computed(() => {
  return props.availableParents.map(cat => ({
    value: cat.id,
    label: `${getCategoryIndent(cat.level)}${cat.name}`,
  }))
})

const getImageUrl = (path: string) => {
  if (!path) return ''
  if (path.startsWith('http')) return path
  return `/storage/${path}`
}

const handleThumbImageChange = (event: Event) => {
  const target = event.target as HTMLInputElement
  if (target.files && target.files[0]) {
    form.value.thumb_image = target.files[0]
    form.value.thumb_image_preview = URL.createObjectURL(target.files[0])
  }
}

const handleIconFileChange = async (event: Event) => {
  const target = event.target as HTMLInputElement
  if (target.files && target.files[0]) {
    form.value.icon_file = target.files[0]
    const reader = new FileReader()
    reader.onload = (e) => {
      form.value.icon = e.target?.result as string
    }
    reader.readAsText(target.files[0])
  }
}

const submit = async () => {
  try {
    processing.value = true
    errors.value = {}

    // Create FormData for file uploads
    const formData = new FormData()
    
    // Add all form fields
    formData.append('_method', 'PUT')
    formData.append('name', form.value.name)
    formData.append('slug', form.value.slug)
    if (form.value.description) {
      formData.append('description', form.value.description)
    }
    if (form.value.parent_id) {
      formData.append('parent_id', String(form.value.parent_id))
    }
    formData.append('sort_order', String(form.value.sort_order || 0))
    formData.append('is_active', form.value.is_active ? '1' : '0')
    if (form.value.color) {
      formData.append('color', form.value.color)
    }
    
    // Add icon (SVG code)
    if (form.value.icon && !form.value.icon_file) {
      formData.append('icon', form.value.icon)
    }
    
    // Add icon file if selected
    if (form.value.icon_file) {
      formData.append('icon_file', form.value.icon_file)
    }
    
    // Add thumb image if selected
    if (form.value.thumb_image) {
      formData.append('thumb_image', form.value.thumb_image)
    }

    const response = await axios.post(
      route('admin.categories.update', { category: props.category.id }),
      formData,
      {
        headers: {
          'Content-Type': 'multipart/form-data',
        },
      }
    )

    showSuccess('Category updated successfully!')
    // Reload to get fresh category data
    router.reload({ only: ['category', 'availableParents'] })
  } catch (error: any) {
    if (error.response?.status === 422) {
      // Validation errors
      const validationErrors = error.response.data.errors || {}
      errors.value = {}
      Object.keys(validationErrors).forEach((key) => {
        errors.value[key] = Array.isArray(validationErrors[key]) 
          ? validationErrors[key][0] 
          : validationErrors[key]
      })
      const errorMessages = Object.values(errors.value).join(', ')
      showError(errorMessages || 'Failed to update category. Please try again.', 'Validation Error')
    } else {
      showError('Failed to update category. Please try again.', 'Error')
    }
  } finally {
    processing.value = false
  }
}
</script>


