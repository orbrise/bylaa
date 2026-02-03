<template>
  <AdminLayout>
    <Head title="Add City" />

    <div class="space-y-6">
      <nav class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.locations.countries.index')" class="hover:text-brand-500">Countries</Link>
        <span>/</span>
        <Link :href="route('admin.locations.states.index', { country: country.id })" class="hover:text-brand-500">{{ country.name }}</Link>
        <span>/</span>
        <Link :href="route('admin.locations.cities.index', { country: country.id, state: state.id })" class="hover:text-brand-500">{{ state.name }}</Link>
        <span>/</span>
        <span class="text-gray-800 dark:text-white/90">Add City</span>
      </nav>

      <div>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Add City</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Create a new city for {{ state.name }}, {{ country.name }}</p>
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
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">ISO Code</label>
            <input
              v-model="form.iso_code"
              type="text"
              maxlength="10"
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            />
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

          <div class="flex items-center gap-4">
            <div class="flex items-center">
              <input v-model="form.is_top" type="checkbox" id="is_top" class="w-4 h-4 text-brand-500 border-gray-300 rounded" />
              <label for="is_top" class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">Is Top City</label>
            </div>
            <div class="flex items-center">
              <input v-model="form.is_popular" type="checkbox" id="is_popular" class="w-4 h-4 text-brand-500 border-gray-300 rounded" />
              <label for="is_popular" class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">Is Popular</label>
            </div>
          </div>

          <div class="flex gap-3 pt-2">
            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600">
              Create City
            </button>
            <Link
              :href="route('admin.locations.cities.index', { country: country.id, state: state.id })"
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
import { useSweetAlert } from '@/composables/useSweetAlert'

const { route } = useRoute()
const { toast } = useSweetAlert()

const props = defineProps<{
  country: { id: number; name: string }
  state: { id: number; name: string }
}>()

const form = useForm({
  name: '',
  iso_code: '',
  slug: '',
  is_top: false,
  is_popular: false,
  sort_order: 0,
})

const submit = () => {
  form.post(route('admin.locations.cities.store', { country: props.country.id, state: props.state.id }), {
    onSuccess: () => toast('City created successfully', 'success'),
    onError: (errors) => {
      const msg = Object.values(errors).flat().join(' ')
      toast(msg || 'Failed to create city', 'error')
    },
  })
}
</script>
