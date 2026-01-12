<template>
  <AdminLayout>
    <Head :title="`Edit ${ad.title} - Ads`" />
    
    <div class="space-y-6">
      <!-- Breadcrumb -->
      <nav class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.ads.index')" class="hover:text-gray-700 dark:hover:text-gray-300">
          Ads
        </Link>
        <span>/</span>
        <Link :href="route('admin.ads.show', { ad: ad.id })" class="hover:text-gray-700 dark:hover:text-gray-300">
          {{ ad.title }}
        </Link>
        <span>/</span>
        <span class="text-gray-700 dark:text-gray-300">Edit</span>
      </nav>

      <!-- Header -->
      <div>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Edit Ad</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
          Update advertisement information
        </p>
      </div>

      <!-- Form -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] p-6">
        <form @submit.prevent="submit" class="space-y-6">
          <!-- User -->
          <div>
            <label for="user_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              User (Customer) *
            </label>
            <select
              id="user_id"
              v-model="form.user_id"
              required
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
            >
              <option value="">Select a user</option>
              <option v-for="user in users" :key="user.id" :value="user.id">
                {{ user.name }} ({{ user.email }})
              </option>
            </select>
            <p v-if="form.errors.user_id" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ form.errors.user_id }}
            </p>
          </div>

          <!-- Category -->
          <div>
            <label for="category_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Category *
            </label>
            <select
              id="category_id"
              v-model="form.category_id"
              required
              @change="loadSubcategories"
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
            >
              <option value="">Select a category</option>
              <option v-for="category in categories" :key="category.id" :value="category.id">
                {{ category.name }}
              </option>
            </select>
            <p v-if="form.errors.category_id" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ form.errors.category_id }}
            </p>
          </div>

          <!-- Subcategory (if category has children) -->
          <div v-if="subcategories.length > 0">
            <label for="subcategory_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Subcategory
            </label>
            <select
              id="subcategory_id"
              v-model="form.subcategory_id"
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
            >
              <option value="">Select a subcategory (optional)</option>
              <option v-for="subcategory in subcategories" :key="subcategory.id" :value="subcategory.id">
                {{ subcategory.name }}
              </option>
            </select>
          </div>

          <!-- Title -->
          <div>
            <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Title *
            </label>
            <input
              id="title"
              v-model="form.title"
              type="text"
              required
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
              placeholder="Enter ad title"
            />
            <p v-if="form.errors.title" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ form.errors.title }}
            </p>
          </div>

          <!-- Slug -->
          <div>
            <label for="slug" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Slug
            </label>
            <input
              id="slug"
              v-model="form.slug"
              type="text"
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
              placeholder="auto-generated-from-title"
            />
            <p v-if="form.errors.slug" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ form.errors.slug }}
            </p>
          </div>

          <!-- Description -->
          <div>
            <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Description *
            </label>
            <textarea
              id="description"
              v-model="form.description"
              rows="6"
              required
              class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
              placeholder="Enter detailed description"
            />
            <p v-if="form.errors.description" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ form.errors.description }}
            </p>
          </div>

          <!-- Price & Condition -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label for="price" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Price
              </label>
              <input
                id="price"
                v-model.number="form.price"
                type="number"
                step="0.01"
                min="0"
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                placeholder="0.00"
              />
              <p v-if="form.errors.price" class="mt-1 text-sm text-red-600 dark:text-red-400">
                {{ form.errors.price }}
              </p>
            </div>
            <div>
              <label for="condition" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Condition
              </label>
              <select
                id="condition"
                v-model="form.condition"
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
              >
                <option value="">Select condition</option>
                <option value="new">New</option>
                <option value="used">Used</option>
                <option value="for_parts">For Parts</option>
              </select>
            </div>
          </div>

          <!-- Contact Information -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label for="phone_number" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Phone Number
              </label>
              <input
                id="phone_number"
                v-model="form.phone_number"
                type="tel"
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                placeholder="+1 (555) 123-4567"
              />
            </div>
            <div>
              <label for="website" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Website
              </label>
              <input
                id="website"
                v-model="form.website"
                type="url"
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                placeholder="https://example.com"
              />
            </div>
          </div>

          <!-- Location -->
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
              <label for="address" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Address
              </label>
              <input
                id="address"
                v-model="form.address"
                type="text"
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                placeholder="Street address"
              />
            </div>
            <div>
              <label for="city" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                City
              </label>
              <input
                id="city"
                v-model="form.city"
                type="text"
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                placeholder="City"
              />
            </div>
            <div>
              <label for="postal_code" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Postal Code
              </label>
              <input
                id="postal_code"
                v-model="form.postal_code"
                type="text"
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                placeholder="12345"
              />
            </div>
          </div>

          <!-- Shipping -->
          <div class="space-y-4">
            <div class="flex items-center">
              <input
                id="can_ship"
                v-model="form.can_ship"
                type="checkbox"
                class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700"
              />
              <label for="can_ship" class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                Can Ship
              </label>
            </div>
            <div v-if="form.can_ship">
              <label for="shipping_cost" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Shipping Cost
              </label>
              <input
                id="shipping_cost"
                v-model.number="form.shipping_cost"
                type="number"
                step="0.01"
                min="0"
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                placeholder="0.00"
              />
            </div>
          </div>

          <!-- Status & Featured -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Status *
              </label>
              <select
                id="status"
                v-model="form.status"
                required
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
              >
                <option value="draft">Draft</option>
                <option value="active">Active</option>
                <option value="pending">Pending</option>
                <option value="sold">Sold</option>
                <option value="expired">Expired</option>
                <option value="deleted">Deleted</option>
              </select>
              <p v-if="form.errors.status" class="mt-1 text-sm text-red-600 dark:text-red-400">
                {{ form.errors.status }}
              </p>
            </div>
            <div class="flex items-end">
              <label class="flex items-center cursor-pointer">
                <input
                  id="featured"
                  v-model="form.featured"
                  type="checkbox"
                  class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700"
                />
                <span class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">Featured</span>
              </label>
            </div>
          </div>

          <!-- Expires At -->
          <div>
            <label for="expires_at" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Expires At
            </label>
            <input
              id="expires_at"
              v-model="form.expires_at"
              type="datetime-local"
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
            />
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
              :href="route('admin.ads.show', { ad: ad.id })"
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
              <span v-else>Update Ad</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'

const { route } = useRoute()

interface User {
  id: number
  name: string
  email: string
}

interface Category {
  id: number
  name: string
  slug: string
  children?: Category[]
}

interface Ad {
  id: number
  user_id: number
  category_id: number
  title: string
  slug: string
  description: string
  price: string | number | null
  condition: string | null
  phone_number: string | null
  website: string | null
  address: string | null
  city: string | null
  postal_code: string | null
  can_ship: boolean
  shipping_cost: string | number | null
  status: string
  featured: boolean
  expires_at: string | null
}

interface Props {
  ad: Ad
  categories: Category[]
  users: User[]
}

const props = defineProps<Props>()

const subcategories = ref<Category[]>([])

const form = useForm({
  user_id: props.ad.user_id,
  category_id: props.ad.category_id,
  subcategory_id: '',
  title: props.ad.title,
  slug: props.ad.slug || '',
  description: props.ad.description,
  price: props.ad.price ? Number(props.ad.price) : null,
  condition: props.ad.condition || '',
  phone_number: props.ad.phone_number || '',
  website: props.ad.website || '',
  address: props.ad.address || '',
  city: props.ad.city || '',
  postal_code: props.ad.postal_code || '',
  can_ship: props.ad.can_ship,
  shipping_cost: props.ad.shipping_cost ? Number(props.ad.shipping_cost) : null,
  status: props.ad.status,
  featured: props.ad.featured,
  expires_at: props.ad.expires_at ? formatDateTimeLocal(props.ad.expires_at) : '',
})

const loadSubcategories = () => {
  const selectedCategory = props.categories.find(c => c.id === Number(form.category_id))
  if (selectedCategory && selectedCategory.children) {
    subcategories.value = selectedCategory.children
    // Check if current ad category is a subcategory
    const currentSubcategory = subcategories.value.find(s => s.id === props.ad.category_id)
    if (currentSubcategory) {
      form.subcategory_id = currentSubcategory.id.toString()
    }
  } else {
    subcategories.value = []
  }
}

const formatDateTimeLocal = (dateString: string) => {
  if (!dateString) return ''
  const date = new Date(dateString)
  const year = date.getFullYear()
  const month = String(date.getMonth() + 1).padStart(2, '0')
  const day = String(date.getDate()).padStart(2, '0')
  const hours = String(date.getHours()).padStart(2, '0')
  const minutes = String(date.getMinutes()).padStart(2, '0')
  return `${year}-${month}-${day}T${hours}:${minutes}`
}

onMounted(() => {
  loadSubcategories()
})

const submit = () => {
  // Use subcategory_id if selected, otherwise use category_id
  const finalCategoryId = form.subcategory_id || form.category_id
  
  const data = {
    ...form.data(),
    category_id: finalCategoryId,
  }
  delete data.subcategory_id

  form.transform(() => data).put(route('admin.ads.update', { ad: props.ad.id }))
}
</script>

