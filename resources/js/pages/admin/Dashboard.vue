<template>
  <AdminLayout>
    <Head title="Admin Dashboard" />

    <div class="space-y-5">
      <!-- Welcome Section -->
      <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="flex items-center justify-between">
          <div>
            <h1 class="text-xxlarge font-semibold text-black-dark dark:text-white/90">
              Welcome back, {{ admin?.name || 'Admin' }}!
            </h1>
            <p class=" mt-0  md:mt-1 text-small text-black-light dark:text-gray-400">
              Here's what's happening with your admin panel today.
            </p>
          </div>
          <div class="hidden sm:block">
            <div class="flex items-center gap-1.5 text-sm text-black-light dark:text-gray-400">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
              <span>{{ currentDate }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Statistics Cards -->
      <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <!-- Total Admins -->
        <div class="  rounded-lg border border-gray-200 bg-white px-4 py-3 dark:border-gray-800 dark:bg-white/[0.03] md:p-4 ">
          <div class="flex items-center justify-center w-10 h-10 bg-blue-100 rounded-lg dark:bg-blue-500/20">
            <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
          </div>
          <div class="mt-5  ">
            <span class="text-small text-black-light dark:text-gray-400">Total Admins</span>
            <h4 class="mt-1 text-xlarge font-semibold text-gray-800 dark:text-white/90">{{ stats.totalAdmins }}</h4>
            <div class="mt-2 flex items-center gap-1 text-small">
              <span class="text-success-600 dark:text-success-400">Active</span>
              <span class="text-gray-light dark:text-gray-400">•</span>
              <span class="text-black-light dark:text-gray-400">{{ stats.activeAdmins }}</span>
            </div>
          </div>
        </div>

        <!-- Total Roles -->
        <div class="rounded-lg border border-gray-200 bg-white px-4 py-3 dark:border-gray-800 dark:bg-white/[0.03] md:p-4">
          <div class="flex items-center justify-center w-10 h-10 bg-purple-100 rounded-xl dark:bg-purple-500/20">
            <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
            </svg>
          </div>
          <div class="mt-5">
            <span class="text-small text-black-light dark:text-gray-400">Total Roles</span>
            <h4 class="mt-1 text-xlarge font-semibold text-gray-800 dark:text-white/90">{{ stats.totalRoles }}</h4>
            <div class="mt-2 flex items-center gap-1 text-small">
              <span class="text-black-light dark:text-gray-400">{{ stats.activeRoles }} active</span>
            </div>
          </div>
        </div>

        <!-- Total Permissions -->
        <div class="rounded-lg border border-gray-200 bg-white px-4 py-3 dark:border-gray-800 dark:bg-white/[0.03] md:p-4">
          <div class="flex items-center justify-center w-10 h-10 bg-green-100 rounded-xl dark:bg-green-500/20">
            <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
            </svg>
          </div>
          <div class="mt-5">
            <span class="text-small text-black-light dark:text-gray-400">Total Permissions</span>
            <h4 class="mt-1 text-xlarge font-semibold text-gray-800 dark:text-white/90">{{ stats.totalPermissions }}</h4>
            <div class="mt-2 flex items-center gap-1 text-small">
              <span class="text-black-light dark:text-gray-400">Configured</span>
            </div>
          </div>
        </div>

        <!-- System Status -->
        <div class="rounded-lg border border-gray-200 bg-white px-4 py-3 dark:border-gray-800 dark:bg-white/[0.03] md:p-4">
          <div class="flex items-center justify-center w-10 h-10 bg-orange-100 rounded-xl dark:bg-orange-500/20">
            <svg class="w-5 h-5 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
          <div class="mt-5">
            <span class="text-small text-black-light dark:text-gray-400">System Status</span>
            <h4 class="mt-1 text-xlarge font-semibold text-gray-800 dark:text-white/90">Online</h4>
            <div class="mt-2 flex items-center gap-1 text-small">
              <span class="flex h-2 w-2 rounded-full bg-success-500"></span>
              <span class="text-black-light dark:text-gray-400">All systems operational</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Main Content Grid -->
      <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- Recent Activity / Quick Actions -->
        <div class="lg:col-span-2 space-y-6">
          <!-- Quick Actions -->
          <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03]">
            <h2 class="text-large font-semibold text-black-dark dark:text-white/90 mb-3">Quick Actions</h2>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
              <button class="flex items-center gap-3 rounded-md border border-gray-200 bg-white p-4  text-left transition-colors hover:bg-gray-50 dark:border-gray-800 dark:bg-white/[0.03] dark:hover:bg-white/[0.05]">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-100 dark:bg-blue-500/20">
                  <svg class="h-5 w-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                  </svg>
                </div>
                <div>
                  <p class=" text-small font-medium text-black-dark dark:text-white/90">Add Admin</p>
                  <p class="text-xsmall text-gray-500 dark:text-gray-400">Create new admin user</p>
                </div>
              </button>

              <button class="flex items-center gap-3 rounded-md border border-gray-200 bg-white p-4 text-left transition-colors hover:bg-gray-50 dark:border-gray-800 dark:bg-white/[0.03] dark:hover:bg-white/[0.05]">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-purple-100 dark:bg-purple-500/20">
                  <svg class="h-5 w-5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                  </svg>
                </div>
                <div>
                  <p class=" text-small font-medium text-black-dark dark:text-white/90">Manage Roles</p>
                  <p class="text-xsmall text-gray-500 dark:text-gray-400">Configure roles & permissions</p>
                </div>
              </button>

              <button class="flex items-center gap-3 rounded-md border border-gray-200 bg-white p-4 text-left transition-colors hover:bg-gray-50 dark:border-gray-800 dark:bg-white/[0.03] dark:hover:bg-white/[0.05]">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-green-100 dark:bg-green-500/20">
                  <svg class="h-5 w-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                  </svg>
                </div>
                <div>
                  <p class=" text-small font-medium text-black-dark dark:text-white/90">View Permissions</p>
                  <p class="text-xsmall text-gray-500 dark:text-gray-400">Manage system permissions</p>
                </div>
              </button>

              <button class="flex items-center gap-3 rounded-md border border-gray-200 bg-white p-4 text-left transition-colors hover:bg-gray-50 dark:border-gray-800 dark:bg-white/[0.03] dark:hover:bg-white/[0.05]">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-orange-100 dark:bg-orange-500/20">
                  <svg class="h-5 w-5 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                  </svg>
                </div>
                <div>
                  <p class=" text-nsmall font-medium text-black-dark dark:text-white/90">Settings</p>
                  <p class="text-xsmall text-gray-500 dark:text-gray-400">System configuration</p>
                </div>
              </button>
            </div>
          </div>

          <!-- Recent Admins -->
          <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="flex items-center justify-between mb-3">
              <h2 class="text-large font-semibold text-black-dark dark:text-white/90">Recent Admins</h2>
              <Link href="#" class="text-small text-brand-500 hover:text-brand-600 dark:text-brand-400">View all</Link>
            </div>
            <div class="space-y-2">
              <div v-for="(admin, index) in recentAdmins" :key="index" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 dark:hover:bg-white/[0.03]">
                <div class="flex h-9 w-9 items-center justify-center rounded-full bg-gray-100 dark:bg-gray-800">
                  <span class="text-small font-medium text-black-light dark:text-gray-300">{{ getInitials(admin.name) }}</span>
                </div>
                <div class="flex-1">
                  <p class=" text-nsmall font-medium text-black-dark dark:text-white/90">{{ admin.name }}</p>
                  <p class="text-xsmall text-gray-500 dark:text-gray-400">{{ admin.email }}</p>
                </div>
                <div class="text-right">
                  <span :class="admin.is_active ? 'text-success-600 dark:text-success-400' : 'text-gray-400'" class="text-small ">
                    {{ admin.is_active ? 'Active' : 'Inactive' }}
                  </span>
                  <p class="text-xsmall text-gray-500 dark:text-gray-400">{{ formatDate(admin.created_at) }}</p>
                </div>
              </div>
              <div v-if="recentAdmins.length === 0" class="text-center py-8 text-gray-500 dark:text-gray-400">
                <p>No recent admins</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-7">
          <!-- Your Profile Card -->
          <div class="rounded-lg border border-gray-200 bg-white px-6 pb-8 pt-4 dark:border-gray-800 dark:bg-white/[0.03]">
            <h2 class="text-large font-semibold text-black-dark dark:text-white/90 mb-4">Your Profile</h2>
            <div class="space-y-4">
              <div class="flex items-center gap-2">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-100 dark:bg-brand-500/20">
                  <span class="text-lg font-medium text-brand-600 dark:text-brand-400">{{ getInitials(admin?.name || 'Admin') }}</span>
                </div>
                <div class="flex-1">
                  <p class=" text-nsmall font-medium text-gray-800 dark:text-white/90">{{ admin?.name || 'Admin' }}</p>
                  <p class="text-xsmall text-gray-500 dark:text-gray-400">{{ admin?.email || 'admin@example.com' }}</p>
                </div>
              </div>
              <div class="pt-4 border-t border-gray-200 dark:border-gray-800">
                <div class="flex items-center justify-between text-small mb-1">
                  <span class="text-small text-black-light dark:text-gray-400">Role</span>
                  <span class=" text-black-dark dark:text-white/90">{{ adminRole || 'Viewer' }}</span>
                </div>
                <div class="flex items-center justify-between text-small">
                  <span class="text-black-light dark:text-gray-400">Status</span>
                  <span :class="admin?.is_active ? 'text-success-600 dark:text-success-400' : 'text-gray-400'" class="font-medium">
                    {{ admin?.is_active ? 'Active' : 'Inactive' }}
                  </span>
                </div>
              </div>
            </div>
          </div>

          <!-- System Info -->
          <div class="rounded-lg border border-gray-200 bg-white px-6 py-4 dark:border-gray-800 dark:bg-white/3">
            <h2 class="text-large font-semibold text-black-dark dark:text-white/90 mb-4">System Info</h2>
            <div class="space-y-2 text-small">
              <div class="flex items-center justify-between">
                <span class="text-black-light dark:text-gray-400">Laravel Version</span>
                <span class="font-medium text-black-dark dark:text-white/90">{{ systemInfo.laravelVersion }}</span>
              </div>
              <div class="flex items-center justify-between">
                <span class="text-black-light dark:text-gray-400">PHP Version</span>
                <span class="font-medium text-black-dark dark:text-white/90">{{ systemInfo.phpVersion }}</span>
              </div>
              <div class="flex items-center justify-between">
                <span class="text-black-light dark:text-gray-400">Environment</span>
                <span class="font-medium text-black-dark dark:text-white/90">{{ systemInfo.environment }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { Head, Link } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { usePage } from '@inertiajs/vue3'

interface Props {
  stats?: {
    totalAdmins: number
    activeAdmins: number
    totalRoles: number
    activeRoles: number
    totalPermissions: number
  }
  recentAdmins?: Array<{
    id: number
    name: string
    email: string
    is_active: boolean
    created_at: string
  }>
}

const props = withDefaults(defineProps<Props>(), {
  stats: () => ({
    totalAdmins: 0,
    activeAdmins: 0,
    totalRoles: 0,
    activeRoles: 0,
    totalPermissions: 0,
  }),
  recentAdmins: () => [],
})

const page = usePage()
const admin = computed(() => (page.props as any).auth?.admin)

const currentDate = computed(() => {
  return new Date().toLocaleDateString('en-US', {
    weekday: 'long',
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  })
})

const adminRole = computed(() => {
  // Get the first role name if available
  return admin.value?.roles?.[0]?.name || 'Viewer'
})

const systemInfo = computed(() => {
  return {
    laravelVersion: '11.x',
    phpVersion: '8.2+',
    environment: import.meta.env.MODE === 'production' ? 'Production' : 'Development',
  }
})

const getInitials = (name: string) => {
  if (!name) return 'A'
  const parts = name.split(' ')
  if (parts.length >= 2) {
    return (parts[0][0] + parts[1][0]).toUpperCase()
  }
  return name.substring(0, 2).toUpperCase()
}

const formatDate = (date: string) => {
  if (!date) return ''
  const d = new Date(date)
  return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
}
</script>

