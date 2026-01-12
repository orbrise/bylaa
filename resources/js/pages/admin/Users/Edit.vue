<template>
  <AdminLayout>
    <Head :title="`Edit ${admin.name} - Admin Users`" />
    
    <div class="space-y-6">
      <!-- Breadcrumb -->
      <nav class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.users.index')" class="hover:text-gray-700 dark:hover:text-gray-300">
          Admin Users
        </Link>
        <span>/</span>
        <Link :href="route('admin.users.show', { admin: admin.id })" class="hover:text-gray-700 dark:hover:text-gray-300">
          {{ admin.name }}
        </Link>
        <span>/</span>
        <span class="text-gray-700 dark:text-gray-300">Edit</span>
      </nav>

      <!-- Header -->
      <div>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Edit Admin User</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
          Update admin user information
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
              placeholder="Enter full name"
            />
            <p v-if="form.errors.name" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ form.errors.name }}
            </p>
          </div>

          <!-- Email -->
          <div>
            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Email *
            </label>
            <input
              id="email"
              v-model="form.email"
              type="email"
              required
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
              placeholder="admin@example.com"
            />
            <p v-if="form.errors.email" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ form.errors.email }}
            </p>
          </div>

          <!-- Password -->
          <div>
            <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Password (leave blank to keep current)
            </label>
            <input
              id="password"
              v-model="form.password"
              type="password"
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
              placeholder="Minimum 8 characters"
            />
            <p v-if="form.errors.password" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ form.errors.password }}
            </p>
          </div>

          <!-- Password Confirmation -->
          <div v-if="form.password">
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Confirm Password *
            </label>
            <input
              id="password_confirmation"
              v-model="form.password_confirmation"
              type="password"
              :required="!!form.password"
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
              placeholder="Confirm password"
            />
            <p v-if="form.errors.password_confirmation" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ form.errors.password_confirmation }}
            </p>
          </div>

          <!-- Roles -->
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Roles
            </label>
            <div class="space-y-2">
              <label
                v-for="role in roles"
                :key="role.id"
                class="flex items-center cursor-pointer"
              >
                <input
                  :value="role.id"
                  v-model="form.roles"
                  type="checkbox"
                  class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700"
                />
                <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ role.name }}</span>
              </label>
              <p v-if="roles.length === 0" class="text-sm text-gray-500 dark:text-gray-400">
                No roles available
              </p>
            </div>
            <p v-if="form.errors.roles" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ form.errors.roles }}
            </p>
          </div>

          <!-- Active Status -->
          <div class="flex items-center">
            <input
              id="is_active"
              v-model="form.is_active"
              type="checkbox"
              class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700"
            />
            <label for="is_active" class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">
              Active
            </label>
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
              :href="route('admin.users.show', { admin: admin.id })"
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
              <span v-else>Update Admin User</span>
            </button>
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

interface Role {
  id: number
  name: string
}

interface Admin {
  id: number
  name: string
  email: string
  is_active: boolean
  roles?: Role[]
}

interface Props {
  admin: Admin
  roles: Role[]
}

const props = defineProps<Props>()

const form = useForm({
  name: props.admin.name,
  email: props.admin.email,
  password: '',
  password_confirmation: '',
  is_active: props.admin.is_active,
  roles: props.admin.roles?.map(r => r.id) || [],
})

const submit = () => {
  form.put(route('admin.users.update', { admin: props.admin.id }))
}
</script>

