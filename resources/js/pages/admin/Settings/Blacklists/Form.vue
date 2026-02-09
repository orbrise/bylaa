<template>
  <AdminLayout>
    <Head :title="isEdit ? 'Edit blacklist' : 'Add blacklist'" />

    <div class="space-y-6 w-full min-w-0">
      <!-- Breadcrumb -->
      <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.settings.index')" class="hover:text-brand-500">Settings</Link>
        <span>/</span>
        <Link :href="route('admin.settings.blacklists.index')" class="hover:text-brand-500">Blacklists</Link>
        <span>/</span>
        <span class="text-gray-800 dark:text-white/90">{{ isEdit ? 'Edit blacklist' : 'Add blacklist' }}</span>
      </div>

      <!-- Back button -->
      <Link
        :href="route('admin.settings.blacklists.index')"
        class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600"
      >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12" />
        </svg>
        Back to all blacklists
      </Link>

      <hr class="border-gray-200 dark:border-gray-700" />

      <!-- Form -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
        <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-6">
          {{ isEdit ? 'Edit blacklist' : 'Add a new blacklist' }}
        </h2>

        <form @submit.prevent="submit" class="space-y-6">
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Type</label>
            <select
              v-model="form.type"
              required
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/10 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            >
              <option value="">-</option>
              <option v-for="(label, value) in types" :key="value" :value="value">{{ label }}</option>
            </select>
            <p v-if="form.errors.type" class="mt-1 text-sm text-red-600 dark:text-red-400">{{ form.errors.type }}</p>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Entry</label>
            <input
              v-model="form.entry"
              type="text"
              required
              placeholder="Entry"
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/10 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-500"
            />
            <p v-if="form.errors.entry" class="mt-1 text-sm text-red-600 dark:text-red-400">{{ form.errors.entry }}</p>
          </div>

          <div class="flex flex-wrap items-center gap-3">
            <button
              type="submit"
              :disabled="form.processing"
              class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
              </svg>
              {{ form.processing ? 'Saving...' : 'Save and back' }}
            </button>
            <Link
              :href="route('admin.settings.blacklists.index')"
              class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
              Cancel
            </Link>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'
import { useSweetAlert } from '@/composables/useSweetAlert'

const { route } = useRoute()
const { toast, loading: showLoading, close: closeLoading } = useSweetAlert()

const props = defineProps<{
  blacklist: { id: number; type: string; entry: string } | null
  types: Record<string, string>
}>()

const isEdit = computed(() => !!props.blacklist)

const form = useForm({
  type: props.blacklist?.type ?? '',
  entry: props.blacklist?.entry ?? '',
})

function submit() {
  if (isEdit.value && props.blacklist) {
    form.put(route('admin.settings.blacklists.update', { blacklist: props.blacklist.id }), {
      onStart: () => showLoading('Saving...'),
      onSuccess: () => toast('Blacklist entry updated successfully.', 'success'),
      onError: () => toast(form.errors.entry || form.errors.type || 'Failed to update.', 'error'),
      onFinish: () => closeLoading(),
    })
  } else {
    form.post(route('admin.settings.blacklists.store'), {
      onStart: () => showLoading('Saving...'),
      onSuccess: () => toast('Blacklist entry added successfully.', 'success'),
      onError: () => toast(form.errors.entry || form.errors.type || 'Failed to add.', 'error'),
      onFinish: () => closeLoading(),
    })
  }
}
</script>
