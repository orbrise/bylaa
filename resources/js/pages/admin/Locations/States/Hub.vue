<template>
  <AdminLayout>
    <Head title="States" />

    <div class="space-y-6">
      <nav class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.locations.countries.index')" class="hover:text-brand-500">Locations</Link>
        <span>/</span>
        <span class="text-gray-800 dark:text-white/90">States</span>
      </nav>

      <div>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">States</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Select a country to manage its states</p>
      </div>

      <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <Link
          v-for="country in countries"
          :key="country.id"
          :href="route('admin.locations.states.index', { country: country.id })"
          class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/3 hover:border-brand-300 dark:hover:border-brand-700 transition-colors"
        >
          <span class="text-sm font-medium text-gray-800 dark:text-white/90">{{ country.name }}</span>
        </Link>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'

const { route } = useRoute()

defineProps<{
  countries: Array<{ id: number; name: string }>
}>()
</script>
