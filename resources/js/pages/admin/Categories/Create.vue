<template>
  <AdminLayout>
    <Head title="Create Category" />
    
    <div class="space-y-6">
      <!-- Breadcrumb -->
      <nav class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.categories.index')" class="hover:text-gray-700 dark:hover:text-gray-300">
          Categories
        </Link>
        <span>/</span>
        <span class="text-gray-700 dark:text-gray-300">Create</span>
      </nav>

      <!-- Header -->
      <div>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">
          {{ parent ? `Create Subcategory under ${parent.name}` : 'Create Category' }}
        </h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
          {{ parent ? `Add a new subcategory under ${parent.name}` : 'Add a new category' }}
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
              @input="generateSlug"
              type="text"
              required
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
              placeholder="Enter category name"
            />
            <p v-if="form.errors.name" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ form.errors.name }}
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
            <p v-if="form.errors.slug" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ form.errors.slug }}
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
            <p v-if="form.errors.parent_id" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ form.errors.parent_id }}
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
            <p v-if="form.errors.color" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ form.errors.color }}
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
          <div v-if="Object.keys(form.errors).length > 0" class="rounded-lg bg-red-50 border border-red-200 p-4 dark:bg-red-900/20 dark:border-red-800">
            <p class="text-sm text-red-800 dark:text-red-200 font-medium mb-2">Please fix the errors:</p>
            <ul class="text-sm text-red-700 dark:text-red-300 list-disc list-inside">
              <li v-for="(error, field) in form.errors" :key="field">{{ error }}</li>
            </ul>
          </div>

          <!-- Actions -->
          <div class="flex justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
            <Link
              :href="route('admin.categories.index')"
              class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-600"
            >
              Cancel
            </Link>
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
                Creating...
              </span>
              <span v-else>Create Category</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'
import SearchableSelect from '@/components/admin/forms/FormElements/SearchableSelect.vue'

const { route } = useRoute()

interface ParentCategory {
  id: number
  name: string
  slug: string
  parent_id?: number | null
  level: number
}

interface Props {
  parent?: {
    id: number
    name: string
    slug: string
  } | null
  availableParents?: ParentCategory[]
}

const props = withDefaults(defineProps<Props>(), {
  parent: null,
  availableParents: () => [],
})

const form = useForm({
  name: '',
  slug: '',
  description: '',
  parent_id: props.parent?.id || null,
  sort_order: 0,
  is_active: true,
  icon: '',
  icon_file: null as File | null,
  thumb_image: null as File | null,
  thumb_image_preview: '',
  color: '',
})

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

// Transform form data before submission to exclude preview fields and ensure proper formatting
form.transform((data) => {
  const { thumb_image_preview, ...formData } = data
  
  // Ensure required fields are strings (not undefined)
  return {
    name: String(formData.name || ''),
    slug: String(formData.slug || ''),
    description: formData.description || null,
    parent_id: formData.parent_id || null,
    sort_order: Number(formData.sort_order) || 0,
    is_active: Boolean(formData.is_active),
    icon: formData.icon || null,
    icon_file: formData.icon_file || null,
    thumb_image: formData.thumb_image || null,
    color: formData.color || null,
  }
})

const generateSlug = () => {
  if (form.name) {
    form.slug = form.name
      .toLowerCase()
      .trim()
      .replace(/[^\w\s-]/g, '')
      .replace(/[\s_-]+/g, '-')
      .replace(/^-+|-+$/g, '')
  }
}

const handleThumbImageChange = (event: Event) => {
  const target = event.target as HTMLInputElement
  if (target.files && target.files[0]) {
    form.thumb_image = target.files[0]
    form.thumb_image_preview = URL.createObjectURL(target.files[0])
  }
}

const handleIconFileChange = async (event: Event) => {
  const target = event.target as HTMLInputElement
  if (target.files && target.files[0]) {
    form.icon_file = target.files[0]
    const reader = new FileReader()
    reader.onload = (e) => {
      form.icon = e.target?.result as string
    }
    reader.readAsText(target.files[0])
  }
}

const submit = () => {
  form.post(route('admin.categories.store'), {
    forceFormData: true,
    preserveScroll: true,
  })
}
</script>