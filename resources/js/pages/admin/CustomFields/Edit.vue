<template>
  <AdminLayout>
    <Head :title="`Edit ${customField.name} - ${category.name}`" />
    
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
        <Link :href="route('admin.categories.custom-fields', { category: category.id })" class="hover:text-gray-700 dark:hover:text-gray-300">
          Custom Fields
        </Link>
        <span>/</span>
        <span class="text-gray-700 dark:text-gray-300">Edit</span>
      </nav>

      <!-- Header -->
      <div>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Edit Custom Field</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
          Update custom field for {{ category.name }}
        </p>
      </div>

      <!-- Form -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
        <form @submit.prevent="submit" class="space-y-6">
          <div class="grid grid-cols-2 gap-4">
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
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                placeholder="Custom field name"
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
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                placeholder="attribute-slug"
              />
              <p v-if="form.errors.slug" class="mt-1 text-sm text-red-600 dark:text-red-400">
                {{ form.errors.slug }}
              </p>
            </div>
          </div>

          <!-- Icon (SVG) – change custom field icon -->
          <div>
            <label for="icon" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Icon (SVG)
            </label>
            <div class="flex gap-4 items-start">
              <div class="flex-1 flex flex-col gap-2">
                <textarea
                  id="icon"
                  v-model="form.icon"
                  rows="4"
                  class="w-full font-mono text-sm rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                  placeholder="Paste SVG markup to add or change the field icon"
                />
                <button
                  type="button"
                  @click="form.icon = defaultIcon"
                  class="text-xs text-brand-600 hover:text-brand-700 dark:text-brand-400 dark:hover:text-brand-300"
                >
                  Reset to default icon
                </button>
              </div>
              <div class="shrink-0 flex flex-col gap-2">
                <div class="w-12 h-12 rounded-lg border border-gray-200 dark:border-gray-600 flex items-center justify-center bg-gray-50 dark:bg-gray-800" title="Preview">
                  <div v-if="form.icon" class="w-8 h-8 [&>svg]:w-full [&>svg]:h-full [&>svg]:text-gray-600 dark:[&>svg]:text-gray-400" v-html="form.icon" />
                  <span v-else class="text-gray-400 dark:text-gray-500 text-xs">—</span>
                </div>
              </div>
            </div>
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Change the custom field icon by editing the SVG markup above, or use "Reset to default icon".</p>
            <p v-if="form.errors.icon" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ form.errors.icon }}
            </p>
          </div>

          <!-- Type -->
          <div>
            <label for="type" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Type *
            </label>
            <select
              id="type"
              v-model="form.type"
              required
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
            >
              <option value="text">Text</option>
              <option value="textarea">Textarea</option>
              <option value="number">Number</option>
              <option value="select">Select</option>
              <option value="checkbox">Checkbox</option>
              <option value="radio">Radio</option>
              <option value="date">Date</option>
            </select>
            <p v-if="form.errors.type" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ form.errors.type }}
            </p>
          </div>

          <!-- Select option style (only for type Select) -->
          <div v-if="form.type === 'select'">
            <label for="select_option_style" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Select option style
            </label>
            <select
              id="select_option_style"
              v-model="form.select_option_style"
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
            >
              <option value="list">List style</option>
              <option value="block">Block style</option>
            </select>
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">How options are displayed: list (dropdown) or block.</p>
            <p v-if="form.errors.select_option_style" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ form.errors.select_option_style }}
            </p>
          </div>

          <!-- Options (for select, radio, checkbox) -->
          <div v-if="['select', 'radio', 'checkbox'].includes(form.type)">
            <label for="options" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Options (one per line)
            </label>
            <textarea
              id="options"
              v-model="optionsText"
              rows="4"
              class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
              placeholder="Option 1&#10;Option 2&#10;Option 3"
            />
          </div>

          <!-- Help Text -->
          <div>
            <label for="help_text" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Help Text
            </label>
            <input
              id="help_text"
              v-model="form.help_text"
              type="text"
              maxlength="500"
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
              placeholder="Optional help text"
            />
            <p v-if="form.errors.help_text" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ form.errors.help_text }}
            </p>
          </div>

          <!-- Checkboxes -->
          <div class="grid grid-cols-2 gap-4">
            <label class="flex items-center cursor-pointer">
              <input
                v-model="form.is_required"
                type="checkbox"
                class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700"
              />
              <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Required</span>
            </label>
            <label class="flex items-center cursor-pointer">
              <input
                v-model="form.is_searchable"
                type="checkbox"
                class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700"
              />
              <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Searchable</span>
            </label>
            <label class="flex items-center cursor-pointer">
              <input
                v-model="form.is_filterable"
                type="checkbox"
                class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700"
              />
              <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Filterable</span>
            </label>
            <label class="flex items-center cursor-pointer">
              <input
                v-model="form.is_highlighted"
                type="checkbox"
                class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700"
              />
              <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Highlighted</span>
            </label>
            <label class="flex items-center cursor-pointer">
              <input
                v-model="form.is_active"
                type="checkbox"
                class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700"
              />
              <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Active</span>
            </label>
          </div>

          <!-- Sort Order -->
          <div>
            <label for="sort_order" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Sort Order
            </label>
            <input
              id="sort_order"
              v-model.number="form.sort_order"
              type="number"
              min="0"
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
              placeholder="0"
            />
            <p v-if="form.errors.sort_order" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ form.errors.sort_order }}
            </p>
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
              :href="route('admin.categories.custom-fields', { category: category.id })"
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
                Updating...
              </span>
              <span v-else>Update Custom Field</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { computed, onMounted } from 'vue'
import { Head, Link, useForm, usePage } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'
import { useSweetAlert } from '@/composables/useSweetAlert'

const { route } = useRoute()
const { success, error, handleFlashMessages } = useSweetAlert()
const page = usePage()

interface Category {
  id: number
  name: string
  slug: string
}

interface CustomField {
  id: number
  name: string
  slug: string
  icon?: string | null
  type: string
  select_option_style?: string | null
  options?: string[]
  help_text?: string
  is_required: boolean
  is_searchable: boolean
  is_filterable: boolean
  is_highlighted: boolean
  is_active: boolean
  sort_order: number
}

/** Default SVG icon for custom field (used in input when empty; not from controller). */
const DEFAULT_ICON_SVG = '<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>'

interface Props {
  category: Category
  customField: CustomField
  defaultIcon?: string
}

const props = defineProps<Props>()

/** Default icon: from server if passed, else use local constant so reset always works. */
const defaultIcon = computed(() => props.defaultIcon ?? DEFAULT_ICON_SVG)

const form = useForm({
  name: props.customField.name,
  slug: props.customField.slug,
  icon: props.customField.icon ?? defaultIcon.value ?? DEFAULT_ICON_SVG,
  type: props.customField.type,
  select_option_style: props.customField.select_option_style ?? 'list',
  options: props.customField.options || [],
  help_text: props.customField.help_text || '',
  is_required: props.customField.is_required,
  is_searchable: props.customField.is_searchable,
  is_filterable: props.customField.is_filterable,
  is_highlighted: props.customField.is_highlighted ?? false,
  is_active: props.customField.is_active,
  sort_order: props.customField.sort_order || 0,
})

const optionsText = computed({
  get: () => form.options?.join('\n') || '',
  set: (value: string) => {
    form.options = value.split('\n').filter(opt => opt.trim())
  }
})

// Handle flash messages on mount
onMounted(() => {
  if (page.props.flash) {
    handleFlashMessages(page.props.flash as any)
  }
})

const submit = () => {
  form.put(route('admin.categories.custom-fields.update', { 
    category: props.category.id, 
    customField: props.customField.id 
  }))
}
</script>

