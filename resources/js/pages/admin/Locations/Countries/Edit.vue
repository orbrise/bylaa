<template>
  <AdminLayout>
    <Head :title="`Edit ${country.name}`" />

    <div class="space-y-6">
      <nav class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.locations.countries.index')" class="hover:text-brand-500">Countries</Link>
        <span>/</span>
        <span class="text-gray-800 dark:text-white/90">{{ country.name }}</span>
      </nav>

      <div>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Edit Country</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Update country details</p>
      </div>

      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6 max-w-xl">
        <form @submit.prevent="submit" class="space-y-6">
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Name *</label>
            <input
              v-model="form.name"
              type="text"
              required
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            />
            <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">ISO Code (2 letters)</label>
            <input
              v-model="form.iso_code"
              type="text"
              maxlength="2"
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            />
            <p v-if="form.errors.iso_code" class="mt-1 text-sm text-red-600">{{ form.errors.iso_code }}</p>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Slug *</label>
            <input
              v-model="form.slug"
              type="text"
              required
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            />
            <p v-if="form.errors.slug" class="mt-1 text-sm text-red-600">{{ form.errors.slug }}</p>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Sort Order</label>
            <input
              v-model.number="form.sort_order"
              type="number"
              min="0"
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            />
          </div>

          <div class="flex items-center">
            <input v-model="form.is_top" type="checkbox" id="is_top" class="w-4 h-4 text-brand-500 border-gray-300 rounded" />
            <label for="is_top" class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">Is Top Country</label>
          </div>

          <div class="flex gap-3 pt-2">
            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600">
              Update Country
            </button>
            <Link
              :href="route('admin.locations.countries.index')"
              class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300"
            >
              Cancel
            </Link>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'

const { route } = useRoute()

const props = defineProps<{
  country: { id: number; name: string; iso_code: string | null; slug: string; is_top: boolean; sort_order: number }
}>()

const form = useForm({
  name: props.country.name,
  iso_code: props.country.iso_code || '',
  slug: props.country.slug,
  is_top: props.country.is_top,
  sort_order: props.country.sort_order,
})

const submit = () => {
  form.put(route('admin.locations.countries.update', { country: props.country.id }))
}
</script>
