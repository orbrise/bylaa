<template>
  <AdminLayout>
    <Head title="Admin Dashboard" />

    <div class="space-y-6">
      <!-- Welcome Section -->
      <div class="rounded-2xl border border-gray-200/90 bg-white p-5 shadow-sm ring-1 ring-gray-950/[0.04] dark:border-gray-800 dark:bg-white/[0.03] dark:ring-white/[0.06] sm:p-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
          <div>
            <h1 class="text-xxlarge font-semibold tracking-tight text-black-dark dark:text-white/90">
              Welcome back, {{ admin?.name || 'Admin' }}!
            </h1>
            <p class="mt-1 text-small leading-relaxed text-gray-500 dark:text-gray-400">
              Here's what's happening with your admin panel today.
            </p>
          </div>
          <div class="hidden sm:block">
            <div class="inline-flex items-center gap-2 rounded-full border border-gray-200/80 bg-gray-50/80 px-3 py-1.5 text-small text-gray-600 dark:border-gray-700 dark:bg-white/[0.04] dark:text-gray-300">
              <svg class="h-4 w-4 shrink-0 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
              <span class="tabular-nums">{{ currentDate }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Statistics Cards (no system / environment widget) -->
      <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <div class="rounded-2xl border border-gray-200/90 bg-white px-4 py-4 shadow-sm ring-1 ring-gray-950/[0.04] transition-shadow hover:shadow-md dark:border-gray-800 dark:bg-white/[0.03] dark:ring-white/[0.06] md:p-5">
          <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-100 dark:bg-blue-500/20">
            <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
          </div>
          <div class="mt-5">
            <span class="text-xsmall font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">Total Admins</span>
            <h4 class="mt-1.5 text-xlarge font-semibold tabular-nums text-gray-900 dark:text-white/90">{{ stats.totalAdmins }}</h4>
            <div class="mt-2 flex items-center gap-1 text-small">
              <span class="text-success-600 dark:text-success-400">Active</span>
              <span class="text-gray-light dark:text-gray-400">•</span>
              <span class="text-black-light dark:text-gray-400">{{ stats.activeAdmins }}</span>
            </div>
          </div>
        </div>

        <div class="rounded-2xl border border-gray-200/90 bg-white px-4 py-4 shadow-sm ring-1 ring-gray-950/[0.04] transition-shadow hover:shadow-md dark:border-gray-800 dark:bg-white/[0.03] dark:ring-white/[0.06] md:p-5">
          <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-100 dark:bg-purple-500/20">
            <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
            </svg>
          </div>
          <div class="mt-5">
            <span class="text-xsmall font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">Total Roles</span>
            <h4 class="mt-1.5 text-xlarge font-semibold tabular-nums text-gray-900 dark:text-white/90">{{ stats.totalRoles }}</h4>
            <div class="mt-2 flex items-center gap-1 text-small">
              <span class="text-black-light dark:text-gray-400">{{ stats.activeRoles }} active</span>
            </div>
          </div>
        </div>

        <div class="rounded-2xl border border-gray-200/90 bg-white px-4 py-4 shadow-sm ring-1 ring-gray-950/[0.04] transition-shadow hover:shadow-md dark:border-gray-800 dark:bg-white/[0.03] dark:ring-white/[0.06] md:p-5">
          <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-100 dark:bg-green-500/20">
            <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
            </svg>
          </div>
          <div class="mt-5">
            <span class="text-xsmall font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">Total Permissions</span>
            <h4 class="mt-1.5 text-xlarge font-semibold tabular-nums text-gray-900 dark:text-white/90">{{ stats.totalPermissions }}</h4>
            <div class="mt-2 flex items-center gap-1 text-small">
              <span class="text-black-light dark:text-gray-400">Configured</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Quick actions + profile -->
      <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div
          v-if="can('View Roles') || can('View Settings')"
          class="space-y-6 lg:col-span-2"
        >
          <!-- Quick Actions (no Add Admin — use Users in sidebar to add users) -->
          <div
            class="rounded-2xl border border-gray-200/90 bg-white p-4 shadow-sm ring-1 ring-gray-950/[0.04] dark:border-gray-800 dark:bg-white/[0.03] dark:shadow-none dark:ring-white/[0.06] sm:p-5"
          >
            <h2 class="mb-4 text-large font-semibold tracking-tight text-black-dark dark:text-white/90">Quick Actions</h2>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
              <Link
                v-if="can('View Roles')"
                :href="route('admin.users.roles')"
                class="group flex items-center gap-3 rounded-xl border border-gray-200/90 bg-white p-4 text-left shadow-sm transition-all duration-200 hover:border-brand-200/60 hover:bg-brand-50/40 hover:shadow dark:border-gray-800 dark:bg-white/[0.02] dark:hover:border-brand-500/30 dark:hover:bg-brand-500/10"
              >
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-purple-100 dark:bg-purple-500/20">
                  <svg class="h-5 w-5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                  </svg>
                </div>
                <div>
                  <p class=" text-small font-medium text-black-dark dark:text-white/90">Manage Roles</p>
                  <p class="text-xsmall text-gray-500 dark:text-gray-400">Configure roles & permissions</p>
                </div>
              </Link>

              <Link
                v-if="can('View Roles')"
                :href="route('admin.users.roles')"
                class="group flex items-center gap-3 rounded-xl border border-gray-200/90 bg-white p-4 text-left shadow-sm transition-all duration-200 hover:border-brand-200/60 hover:bg-brand-50/40 hover:shadow dark:border-gray-800 dark:bg-white/[0.02] dark:hover:border-brand-500/30 dark:hover:bg-brand-500/10"
              >
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-green-100 dark:bg-green-500/20">
                  <svg class="h-5 w-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                  </svg>
                </div>
                <div>
                  <p class=" text-small font-medium text-black-dark dark:text-white/90">View Permissions</p>
                  <p class="text-xsmall text-gray-500 dark:text-gray-400">Review role permissions</p>
                </div>
              </Link>

              <Link
                v-if="can('View Settings')"
                :href="route('admin.settings.index')"
                class="group flex items-center gap-3 rounded-xl border border-gray-200/90 bg-white p-4 text-left shadow-sm transition-all duration-200 hover:border-brand-200/60 hover:bg-brand-50/40 hover:shadow dark:border-gray-800 dark:bg-white/[0.02] dark:hover:border-brand-500/30 dark:hover:bg-brand-500/10"
              >
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-orange-100 dark:bg-orange-500/20">
                  <svg class="h-5 w-5 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                  </svg>
                </div>
                <div>
                  <p class=" text-small font-medium text-black-dark dark:text-white/90">Settings</p>
                  <p class="text-xsmall text-gray-500 dark:text-gray-400">System configuration</p>
                </div>
              </Link>
            </div>
          </div>
        </div>

        <div
          class="space-y-7"
          :class="can('View Roles') || can('View Settings') ? '' : 'lg:col-span-3'"
        >
          <div class="rounded-2xl border border-gray-200/90 bg-white px-5 pb-7 pt-5 shadow-sm ring-1 ring-gray-950/[0.04] dark:border-gray-800 dark:bg-white/[0.03] dark:shadow-none dark:ring-white/[0.06] sm:px-6">
            <h2 class="mb-4 text-large font-semibold tracking-tight text-black-dark dark:text-white/90">Your Profile</h2>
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
                  <span class=" text-right text-black-dark dark:text-white/90 max-w-[60%]">{{ adminRole }}</span>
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
        </div>
      </div>

      <!-- Recent activity: ads, orders, customers (unified layout) -->
      <div
        v-if="can('View Ads') || can('View Orders') || can('View Customers')"
        class="space-y-5"
      >
        <div class="flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
          <div>
            <p class="text-xsmall font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500">
              Overview
            </p>
            <h2 class="mt-1 text-large font-semibold tracking-tight text-black-dark dark:text-white/90">
              Recent activity
            </h2>
            <p class="mt-0.5 text-small leading-relaxed text-gray-500 dark:text-gray-400">
              Latest listings, orders, and sign-ups at a glance
            </p>
          </div>
        </div>

        <!-- Left: ads then orders (stacked). Right: customers. Full width stack when no customers. -->
        <div
          class="gap-5"
          :class="can('View Customers') ? 'grid grid-cols-1 items-start lg:grid-cols-2' : 'flex flex-col'"
        >
          <div class="flex min-w-0 w-full flex-col gap-5">
          <!-- Recent Ads -->
          <div
            v-if="can('View Ads')"
            class="flex min-h-[240px] flex-col overflow-hidden rounded-2xl border border-gray-200/80 bg-white shadow-[0_1px_3px_rgba(15,23,42,0.06)] ring-1 ring-gray-950/[0.04] dark:border-gray-800 dark:bg-white/[0.03] dark:shadow-none dark:ring-white/[0.06]"
          >
            <div class="flex items-center justify-between gap-3 border-b border-gray-100/90 bg-gradient-to-b from-gray-50/90 to-white px-5 py-4 dark:border-gray-800 dark:from-white/[0.03] dark:to-transparent">
              <div class="flex min-w-0 items-center gap-3.5">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600 shadow-sm dark:bg-amber-500/15 dark:text-amber-300">
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 001.759 1.759h.548a2.12 2.12 0 001.898-1.177l2.096-4.193a2.14 2.14 0 00-.005-1.868l-2.063-4.25A2.12 2.12 0 0013.561 8H8.838a2.12 2.12 0 00-1.898 1.177L4.84 13.37a2.14 2.14 0 00.005 1.868l2.063 4.25A2.12 2.12 0 007.761 21h.548a1.76 1.76 0 001.759-1.759V5.882" />
                  </svg>
                </div>
                <div class="min-w-0">
                  <h3 class="text-nsmall font-semibold text-gray-900 dark:text-white/90">Recent ads</h3>
                  <p class="text-xsmall text-gray-500 dark:text-gray-400">Newest listings</p>
                </div>
              </div>
              <Link
                :href="route('admin.ads.index')"
                class="inline-flex shrink-0 items-center gap-1 rounded-lg px-2.5 py-1.5 text-xsmall font-semibold text-brand-600 transition-colors hover:bg-brand-50 dark:text-brand-400 dark:hover:bg-brand-500/10"
              >
                View all
                <svg class="h-3.5 w-3.5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
              </Link>
            </div>
            <div class="flex flex-1 flex-col p-1 sm:p-2">
              <div v-if="recentAds.length === 0" class="flex flex-1 flex-col items-center justify-center px-4 py-10 text-center">
                <div class="mb-2 flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 text-gray-400 dark:bg-gray-800 dark:text-gray-500">
                  <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V7a2 2 0 00-2-2H6a2 2 0 00-2 2v6m16 0v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4m16 0H4" />
                  </svg>
                </div>
                <p class="text-small font-medium text-gray-700 dark:text-gray-300">No ads yet</p>
                <p class="mt-1 max-w-[200px] text-xsmall leading-relaxed text-gray-500 dark:text-gray-500">
                  New listings will show up here.
                </p>
              </div>
              <div v-else class="divide-y divide-gray-100/90 dark:divide-gray-800">
                <Link
                  v-for="ad in recentAds"
                  :key="ad.id"
                  :href="route('admin.ads.show', { ad: ad.id })"
                  class="group flex gap-3 px-3 py-3 text-left transition-colors duration-150 first:pt-2 last:pb-2 hover:bg-gray-50/90 dark:hover:bg-white/[0.04]"
                >
                  <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-amber-50 text-[10px] font-semibold uppercase tracking-wide text-amber-800 ring-1 ring-amber-100/80 dark:bg-amber-500/15 dark:text-amber-200 dark:ring-amber-500/20">
                    {{ getInitials(ad.title || 'Ad') }}
                  </div>
                  <div class="min-w-0 flex-1">
                    <p class="text-nsmall font-medium leading-snug text-black-dark line-clamp-2 dark:text-white/90">
                      {{ ad.title }}
                    </p>
                    <div class="mt-1 flex flex-wrap items-center gap-1.5">
                      <span class="text-xsmall text-gray-500 dark:text-gray-400">{{ ad.user_name || '—' }}</span>
                      <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-medium uppercase tracking-wide" :class="adStatusBadgeClass(ad.status)">
                        {{ formatAdStatus(ad.status) }}
                      </span>
                    </div>
                  </div>
                  <time class="shrink-0 pt-0.5 text-xsmall tabular-nums text-gray-400 dark:text-gray-500" :datetime="ad.created_at">
                    {{ formatDate(ad.created_at) }}
                  </time>
                </Link>
              </div>
            </div>
          </div>

          <!-- Recent Orders (below ads on the left; links need View Orders) -->
          <div
            v-if="can('View Orders') || can('View Customers')"
            class="flex min-h-[240px] flex-col overflow-hidden rounded-2xl border border-gray-200/80 bg-white shadow-[0_1px_3px_rgba(15,23,42,0.06)] ring-1 ring-gray-950/[0.04] dark:border-gray-800 dark:bg-white/[0.03] dark:shadow-none dark:ring-white/[0.06]"
          >
            <div class="flex items-center justify-between gap-3 border-b border-gray-100/90 bg-gradient-to-b from-gray-50/90 to-white px-5 py-4 dark:border-gray-800 dark:from-white/[0.03] dark:to-transparent">
              <div class="flex min-w-0 items-center gap-3.5">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-sky-50 text-sky-600 shadow-sm dark:bg-sky-500/15 dark:text-sky-300">
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                  </svg>
                </div>
                <div class="min-w-0">
                  <h3 class="text-nsmall font-semibold text-gray-900 dark:text-white/90">Recent orders</h3>
                  <p class="text-xsmall text-gray-500 dark:text-gray-400">Latest transactions</p>
                </div>
              </div>
              <Link
                v-if="can('View Orders')"
                :href="route('admin.orders.index')"
                class="inline-flex shrink-0 items-center gap-1 rounded-lg px-2.5 py-1.5 text-xsmall font-semibold text-brand-600 transition-colors hover:bg-brand-50 dark:text-brand-400 dark:hover:bg-brand-500/10"
              >
                View all
                <svg class="h-3.5 w-3.5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
              </Link>
            </div>
            <div class="flex flex-1 flex-col p-1 sm:p-2">
              <div v-if="recentOrders.length === 0" class="flex flex-1 flex-col items-center justify-center px-4 py-10 text-center">
                <div class="mb-2 flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 text-gray-400 dark:bg-gray-800 dark:text-gray-500">
                  <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                  </svg>
                </div>
                <p class="text-small font-medium text-gray-700 dark:text-gray-300">No orders yet</p>
                <p class="mt-1 max-w-[200px] text-xsmall leading-relaxed text-gray-500 dark:text-gray-500">
                  Completed purchases will appear here.
                </p>
              </div>
              <div v-else class="divide-y divide-gray-100/90 dark:divide-gray-800">
                <template v-for="order in recentOrders" :key="order.id">
                  <Link
                    v-if="can('View Orders')"
                    :href="route('admin.orders.show', { order: order.id })"
                    class="group flex gap-3 px-3 py-3 text-left transition-colors duration-150 first:pt-2 last:pb-2 hover:bg-gray-50/90 dark:hover:bg-white/[0.04]"
                  >
                    <div class="flex min-w-0 flex-1 flex-col gap-1">
                      <div class="flex flex-wrap items-baseline justify-between gap-2">
                        <span class="text-nsmall font-semibold tabular-nums text-black-dark dark:text-white/90">#{{ order.id }}</span>
                        <span class="text-nsmall font-semibold tabular-nums text-black-dark dark:text-white/90">
                          {{ order.currency }} {{ order.total }}
                        </span>
                      </div>
                      <p class="truncate text-xsmall text-gray-500 dark:text-gray-400">
                        {{ order.user_name || '—' }}{{ order.user_email ? ` · ${order.user_email}` : '' }}
                      </p>
                      <span
                        class="inline-flex w-fit items-center rounded-full px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide"
                        :class="orderStatusBadgeClass(order.order_status)"
                      >
                        {{ order.order_status === 1 ? 'Complete' : 'Pending' }}
                      </span>
                    </div>
                    <time class="shrink-0 self-start pt-0.5 text-xsmall tabular-nums text-gray-400 dark:text-gray-500" :datetime="order.created_at">
                      {{ formatDate(order.created_at) }}
                    </time>
                  </Link>
                  <div
                    v-else
                    class="flex gap-3 px-3 py-3 first:pt-2 last:pb-2"
                  >
                    <div class="flex min-w-0 flex-1 flex-col gap-1">
                      <div class="flex flex-wrap items-baseline justify-between gap-2">
                        <span class="text-nsmall font-semibold tabular-nums text-black-dark dark:text-white/90">#{{ order.id }}</span>
                        <span class="text-nsmall font-semibold tabular-nums text-black-dark dark:text-white/90">
                          {{ order.currency }} {{ order.total }}
                        </span>
                      </div>
                      <p class="truncate text-xsmall text-gray-500 dark:text-gray-400">
                        {{ order.user_name || '—' }}{{ order.user_email ? ` · ${order.user_email}` : '' }}
                      </p>
                      <span
                        class="inline-flex w-fit items-center rounded-full px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide"
                        :class="orderStatusBadgeClass(order.order_status)"
                      >
                        {{ order.order_status === 1 ? 'Complete' : 'Pending' }}
                      </span>
                    </div>
                    <time class="shrink-0 self-start pt-0.5 text-xsmall tabular-nums text-gray-400 dark:text-gray-500" :datetime="order.created_at">
                      {{ formatDate(order.created_at) }}
                    </time>
                  </div>
                </template>
              </div>
            </div>
          </div>
          </div>

          <!-- Recent Customers (right column; height fits content — no stretch to match left) -->
          <div
            v-if="can('View Customers')"
            class="flex min-w-0 w-full flex-col self-start overflow-hidden rounded-2xl border border-gray-200/80 bg-white shadow-[0_1px_3px_rgba(15,23,42,0.06)] ring-1 ring-gray-950/[0.04] dark:border-gray-800 dark:bg-white/[0.03] dark:shadow-none dark:ring-white/[0.06]"
          >
            <div class="flex items-center justify-between gap-3 border-b border-gray-100/90 bg-gradient-to-b from-gray-50/90 to-white px-5 py-4 dark:border-gray-800 dark:from-white/[0.03] dark:to-transparent">
              <div class="flex min-w-0 items-center gap-3.5">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-violet-50 text-violet-600 shadow-sm dark:bg-violet-500/15 dark:text-violet-300">
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                  </svg>
                </div>
                <div class="min-w-0">
                  <h3 class="text-nsmall font-semibold text-gray-900 dark:text-white/90">Recent customers</h3>
                  <p class="text-xsmall text-gray-500 dark:text-gray-400">New registrations</p>
                </div>
              </div>
              <Link
                :href="route('admin.customers.index')"
                class="inline-flex shrink-0 items-center gap-1 rounded-lg px-2.5 py-1.5 text-xsmall font-semibold text-brand-600 transition-colors hover:bg-brand-50 dark:text-brand-400 dark:hover:bg-brand-500/10"
              >
                View all
                <svg class="h-3.5 w-3.5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
              </Link>
            </div>
            <div class="flex flex-col p-1 sm:p-2">
              <div v-if="recentCustomers.length === 0" class="flex flex-col items-center justify-center px-4 py-10 text-center">
                <div class="mb-2 flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 text-gray-400 dark:bg-gray-800 dark:text-gray-500">
                  <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                  </svg>
                </div>
                <p class="text-small font-medium text-gray-700 dark:text-gray-300">No customers yet</p>
                <p class="mt-1 max-w-[200px] text-xsmall leading-relaxed text-gray-500 dark:text-gray-500">
                  New users will appear here.
                </p>
              </div>
              <div v-else class="divide-y divide-gray-100/90 dark:divide-gray-800">
                <Link
                  v-for="customer in recentCustomers"
                  :key="customer.id"
                  :href="route('admin.customers.show', { customer: customer.id })"
                  class="group flex items-center gap-3 px-3 py-3 transition-colors duration-150 first:pt-2 last:pb-2 hover:bg-gray-50/90 dark:hover:bg-white/[0.04]"
                >
                  <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-gray-100 to-gray-200/80 text-small font-semibold text-gray-600 shadow-sm ring-1 ring-gray-200/60 dark:from-gray-700 dark:to-gray-800 dark:text-gray-200 dark:ring-gray-600/40">
                    {{ getInitials(customer.name) }}
                  </div>
                  <div class="min-w-0 flex-1">
                    <p class="text-nsmall font-medium text-black-dark dark:text-white/90">{{ customer.name }}</p>
                    <p class="truncate text-xsmall text-gray-500 dark:text-gray-400">{{ customer.email }}</p>
                  </div>
                  <time class="shrink-0 text-xsmall tabular-nums text-gray-400 dark:text-gray-500" :datetime="customer.created_at">
                    {{ formatDate(customer.created_at) }}
                  </time>
                </Link>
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
import { useRoute } from '@/composables/useRoute'
import { useAdminPermission } from '@/composables/useAdminPermission'

const { route } = useRoute()
const { can } = useAdminPermission()

interface Props {
  stats?: {
    totalAdmins: number
    activeAdmins: number
    totalRoles: number
    activeRoles: number
    totalPermissions: number
  }
  recentCustomers?: Array<{
    id: number
    name: string
    email: string
    created_at: string
  }>
  recentAds?: Array<{
    id: number
    title: string
    status: string | null
    created_at: string
    user_name: string | null
  }>
  recentOrders?: Array<{
    id: number
    total: string
    currency: string
    order_status: number
    payment_status: number
    created_at: string
    user_name: string | null
    user_email: string | null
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
  recentCustomers: () => [],
  recentAds: () => [],
  recentOrders: () => [],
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
  const roles = admin.value?.roles
  if (Array.isArray(roles) && roles.length > 0) {
    return roles.map((r: { name: string }) => r.name).join(', ')
  }
  return 'Viewer'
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

const formatAdStatus = (status: string | null) => {
  if (!status) return '—'
  const s = String(status).replace(/_/g, ' ')
  return s.charAt(0).toUpperCase() + s.slice(1)
}

const orderStatusBadgeClass = (orderStatus: number) =>
  orderStatus === 1
    ? 'bg-emerald-50 text-emerald-800 dark:bg-emerald-500/15 dark:text-emerald-300'
    : 'bg-amber-50 text-amber-900 dark:bg-amber-500/15 dark:text-amber-200'

const adStatusBadgeClass = (status: string | null) => {
  if (!status) {
    return 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400'
  }
  const s = String(status).toLowerCase()
  if (s.includes('active') || s.includes('approved') || s.includes('publish')) {
    return 'bg-emerald-50 text-emerald-800 dark:bg-emerald-500/15 dark:text-emerald-300'
  }
  if (s.includes('pending') || s.includes('draft')) {
    return 'bg-amber-50 text-amber-900 dark:bg-amber-500/15 dark:text-amber-200'
  }
  if (s.includes('reject') || s.includes('expired') || s.includes('suspend')) {
    return 'bg-red-50 text-red-800 dark:bg-red-500/15 dark:text-red-300'
  }
  return 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300'
}
</script>
