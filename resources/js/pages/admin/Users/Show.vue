<template>
  <AdminLayout>
    <Head :title="`${admin.name} - Admin Users`" />
    
    <div class="space-y-6">
      <!-- Breadcrumb -->
      <nav class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.users.index')" class="hover:text-gray-700 dark:hover:text-gray-300">
          Admin Users
        </Link>
        <span>/</span>
        <span class="text-gray-700 dark:text-gray-300">{{ admin.name }}</span>
      </nav>

      <!-- Header -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">{{ admin.name }}</h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Admin user details
          </p>
        </div>
        <div class="flex gap-3">
          <Link
            :href="route('admin.users.edit', { admin: admin.id })"
            class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 dark:bg-brand-600 dark:hover:bg-brand-700"
          >
            Edit Admin
          </Link>
        </div>
      </div>

      <!-- Admin Details Card -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
          <!-- Basic Information -->
          <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] p-6">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Basic Information</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Name</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ admin.name }}</p>
              </div>
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Email</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ admin.email }}</p>
              </div>
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Status</label>
                <p class="mt-1">
                  <span :class="admin.is_active ? 'text-success-600 dark:text-success-400' : 'text-gray-400'" class="text-sm font-medium">
                    {{ admin.is_active ? 'Active' : 'Inactive' }}
                  </span>
                </p>
              </div>
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Email Verified</label>
                <p class="mt-1">
                  <span :class="admin.email_verified_at ? 'text-success-600 dark:text-success-400' : 'text-gray-400'" class="text-sm font-medium">
                    {{ admin.email_verified_at ? 'Verified' : 'Not Verified' }}
                  </span>
                </p>
              </div>
            </div>
          </div>

          <!-- Roles & Permissions -->
          <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] p-6">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Roles & Permissions</h2>
            <div v-if="admin.roles && admin.roles.length > 0" class="space-y-4">
              <div v-for="role in admin.roles" :key="role.id" class="border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                <div class="flex items-center justify-between mb-2">
                  <h3 class="text-sm font-semibold text-gray-800 dark:text-white/90">{{ role.name }}</h3>
                  <span class="px-2 py-1 text-xs font-medium rounded-full bg-purple-100 text-purple-700 dark:bg-purple-500/20 dark:text-purple-400">
                    Role
                  </span>
                </div>
                <div v-if="role.permissions && role.permissions.length > 0" class="mt-3">
                  <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase mb-2 block">Permissions</label>
                  <div class="flex flex-wrap gap-2">
                    <span
                      v-for="permission in role.permissions"
                      :key="permission.id"
                      class="px-2 py-1 text-xs font-medium rounded bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300"
                    >
                      {{ permission.name }}
                    </span>
                  </div>
                </div>
                <p v-else class="text-sm text-gray-500 dark:text-gray-400 mt-2">No permissions assigned</p>
              </div>
            </div>
            <p v-else class="text-sm text-gray-500 dark:text-gray-400">No roles assigned</p>
          </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
          <!-- Account Info -->
          <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] p-6">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Account Info</h3>
            <div class="space-y-4">
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Created</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ formatDate(admin.created_at) }}</p>
              </div>
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Last Updated</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ formatDate(admin.updated_at) }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'

const { route } = useRoute()

interface Permission {
  id: number
  name: string
}

interface Role {
  id: number
  name: string
  permissions?: Permission[]
}

interface Admin {
  id: number
  name: string
  email: string
  is_active: boolean
  email_verified_at?: string
  created_at: string
  updated_at: string
  roles?: Role[]
}

interface Props {
  admin: Admin
}

const props = defineProps<Props>()

const formatDate = (date: string) => {
  if (!date) return ''
  const d = new Date(date)
  return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric', hour: '2-digit', minute: '2-digit' })
}
</script>

