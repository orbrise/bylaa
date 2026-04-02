<template>
  <AdminLayout>
    <Head title="Create role" />

    <div class="space-y-6">
      <nav class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.users.roles')" class="hover:text-gray-700 dark:hover:text-gray-300">
          Roles
        </Link>
        <span>/</span>
        <span class="text-gray-700 dark:text-gray-300">Create</span>
      </nav>

      <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div>
          <h1 class="text-2xlarge font-semibold text-black-dark dark:text-white/90">Create role</h1>
          <p class="mt-1 text-small text-black-light dark:text-gray-400">
            Define the role name and assign permissions for each module.
          </p>
        </div>
        <Link
          :href="route('admin.users.roles')"
          class="shrink-0 px-4 py-2 text-small font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:hover:bg-gray-800"
        >
          Back to roles
        </Link>
      </div>

      <form class="rounded-lg border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6" @submit.prevent="submit">
        <div class="space-y-5">
          <div>
            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Name</label>
            <input
              v-model="form.name"
              type="text"
              class="w-full h-9 max-w-xl rounded-md border border-gray-300 bg-transparent px-4 py-1 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-1 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
              placeholder="e.g. Support Manager"
            />
            <p v-if="form.errors.name" class="mt-1 text-xs text-error-500">{{ form.errors.name }}</p>
          </div>

          <div>
            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Description</label>
            <textarea
              v-model="form.description"
              rows="3"
              class="w-full max-w-xl rounded-md border border-gray-300 bg-transparent px-4 py-2 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-1 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
              placeholder="Optional role description"
            />
            <p v-if="form.errors.description" class="mt-1 text-xs text-error-500">{{ form.errors.description }}</p>
          </div>

          <label class="flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
            <input v-model="form.is_active" type="checkbox" class="rounded border-gray-300 dark:border-gray-700" />
            Active role
          </label>

          <div>
            <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Permissions by module</label>
              <div class="flex flex-wrap items-center gap-3">
                <button
                  type="button"
                  class="text-sm font-medium text-brand-600 hover:text-brand-700 dark:text-brand-400 dark:hover:text-brand-300"
                  @click="toggleSelectAll"
                >
                  {{ selectAllLabel }}
                </button>
                <span class="text-xs text-gray-500 dark:text-gray-400">{{ form.permission_ids.length }} selected</span>
              </div>
            </div>
            <div class="space-y-3 rounded-lg border border-gray-200 bg-gray-50/50 p-4 dark:border-gray-700 dark:bg-gray-900/20">
              <div
                v-for="module in permissionModules"
                :key="module.key || module.label"
                class="overflow-hidden rounded-lg border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3"
              >
                <div class="flex flex-wrap items-start justify-between gap-2 border-b border-gray-200 bg-gray-50 px-4 py-3 dark:border-gray-800 dark:bg-gray-800/50">
                  <h4 class="text-sm font-semibold text-gray-800 dark:text-white/90">{{ module.label }}</h4>
                  <button
                    type="button"
                    class="shrink-0 text-xs font-medium text-brand-600 hover:text-brand-700 dark:text-brand-400 dark:hover:text-brand-300"
                    @click="toggleModule(module)"
                  >
                    {{ moduleToggleLabel(module) }}
                  </button>
                </div>
                <div class="grid grid-cols-1 gap-2 p-4 sm:grid-cols-2 lg:grid-cols-3">
                  <label
                    v-for="permission in module.permissions"
                    :key="permission.id"
                    class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-300"
                  >
                    <input
                      v-model="form.permission_ids"
                      :value="permission.id"
                      type="checkbox"
                      class="rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-700"
                    />
                    <span>{{ permission.name }}</span>
                  </label>
                </div>
              </div>
            </div>
            <p v-if="form.errors.permission_ids" class="mt-1 text-xs text-error-500">{{ form.errors.permission_ids }}</p>
          </div>

          <div class="flex flex-wrap items-center justify-end gap-2 border-t border-gray-200 pt-5 dark:border-gray-800">
            <Link
              :href="route('admin.users.roles')"
              class="px-4 py-2 text-small font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800"
            >
              Cancel
            </Link>
            <button
              type="submit"
              :disabled="form.processing"
              class="px-4 py-2 text-small font-medium text-white bg-brand-500 rounded-md hover:bg-brand-600 disabled:opacity-60"
            >
              <span v-if="form.processing">Saving...</span>
              <span v-else>Create role</span>
            </button>
          </div>
        </div>
      </form>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { toRef } from 'vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'
import {
  useRolePermissionSelection,
  type PermissionModule,
} from '@/composables/useRolePermissionSelection'

const { route } = useRoute()

interface Props {
  permissionModules: PermissionModule[]
}

const props = defineProps<Props>()

const form = useForm({
  name: '',
  description: '',
  is_active: true,
  permission_ids: [] as number[],
})

const { toggleSelectAll, selectAllLabel, toggleModule, moduleToggleLabel } = useRolePermissionSelection(
  toRef(props, 'permissionModules'),
  toRef(form, 'permission_ids'),
)

const submit = () => {
  form.post(route('admin.users.roles.store'), { preserveScroll: true })
}
</script>
