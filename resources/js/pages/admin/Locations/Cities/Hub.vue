<template>
  <AdminLayout>
    <Head title="Cities" />

    <div class="space-y-6">
      <nav class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.locations.countries.index')" class="hover:text-brand-500">Locations</Link>
        <span>/</span>
        <span class="text-gray-800 dark:text-white/90">Cities</span>
      </nav>

      <div>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Cities</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Select country and state to manage cities</p>
      </div>

      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6 max-w-xl space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Country</label>
          <select
            v-model="selectedCountryId"
            class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            @change="onCountryChange"
          >
            <option value="">Select a country</option>
            <option v-for="c in countries" :key="c.id" :value="c.id">{{ c.name }}</option>
          </select>
        </div>

        <div v-if="selectedCountryId">
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">State</label>
          <select
            v-model="selectedStateId"
            class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
          >
            <option value="">Select a state</option>
            <option v-for="s in states" :key="s.id" :value="s.id">{{ s.name }}</option>
          </select>
        </div>

        <button
          v-if="selectedCountryId && selectedStateId"
          type="button"
          @click="goToCities"
          class="inline-flex px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 cursor-pointer"
        >
          View Cities
        </button>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { ref, watch } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'

const { route } = useRoute()

const props = defineProps<{
  countries: Array<{ id: number; name: string }>
  states: Array<{ id: number; name: string }>
  selectedCountryId?: string | number
}>()

const selectedCountryId = ref(props.selectedCountryId ? String(props.selectedCountryId) : '')
const selectedStateId = ref('')

const onCountryChange = () => {
  selectedStateId.value = ''
  if (selectedCountryId.value) {
    router.get(route('admin.locations.cities.hub'), { country_id: selectedCountryId.value }, { preserveState: true })
  }
}

const goToCities = () => {
  const countryId = Number(selectedCountryId.value)
  const stateId = Number(selectedStateId.value)
  if (countryId && stateId) {
    router.visit(route('admin.locations.cities.index', { country: countryId, state: stateId }))
  }
}

watch(
  () => props.states,
  (states) => {
    if (states.length === 1) {
      selectedStateId.value = String(states[0].id)
    }
  },
  { immediate: true }
)
</script>
