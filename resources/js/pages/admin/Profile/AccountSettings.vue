<template>
  <AdminLayout>
    <Head title="Account Settings" />

    <div class="mx-auto max-w-3xl space-y-5">
      <div class="rounded-lg border border-gray-200 bg-white p-5">
        <h1 class="text-xl font-semibold text-gray-900">Account Settings</h1>
        <p class="mt-1 text-sm text-gray-500">
          Change your admin account password.
        </p>
      </div>

      <div class="rounded-lg border border-gray-200 bg-white p-5">
        <div class="mb-5 flex items-center gap-4 border-b border-gray-100 pb-4">
          <img
            :src="adminProfile.profile_image_url || fallbackImage"
            alt="Admin profile"
            class="h-14 w-14 rounded-full border border-gray-200 object-cover"
          />
          <div>
            <p class="text-sm text-gray-500">Signed in as</p>
            <p class="text-base font-semibold text-gray-900">{{ adminProfile.name }}</p>
            <p class="text-sm text-gray-600">{{ adminProfile.email }}</p>
          </div>
        </div>

        <form @submit.prevent="submitPassword" class="space-y-4">
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">Current Password</label>
            <input
              v-model="form.current_password"
              type="password"
              class="h-11 w-full rounded-lg border border-gray-300 px-4 text-sm text-gray-800 outline-none focus:border-brand-300"
            />
            <p v-if="form.errors.current_password" class="mt-1 text-xs text-red-600">{{ form.errors.current_password }}</p>
          </div>

          <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">New Password</label>
            <input
              v-model="form.password"
              type="password"
              class="h-11 w-full rounded-lg border border-gray-300 px-4 text-sm text-gray-800 outline-none focus:border-brand-300"
            />
            <p v-if="form.errors.password" class="mt-1 text-xs text-red-600">{{ form.errors.password }}</p>
          </div>

          <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">Confirm New Password</label>
            <input
              v-model="form.password_confirmation"
              type="password"
              class="h-11 w-full rounded-lg border border-gray-300 px-4 text-sm text-gray-800 outline-none focus:border-brand-300"
            />
          </div>

          <div class="flex justify-end">
            <button
              type="submit"
              :disabled="form.processing"
              class="rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600 disabled:opacity-60"
            >
              {{ form.processing ? 'Updating...' : 'Update Password' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'

interface AdminProfile {
  name: string
  email: string
  profile_image_url: string | null
}

const props = defineProps<{
  adminProfile: AdminProfile
}>()

const { route } = useRoute()
const fallbackImage = '/assets/admin/images/user/owner.jpg'

const form = useForm({
  current_password: '',
  password: '',
  password_confirmation: '',
})

const submitPassword = () => {
  form.post(route('admin.account-settings.password'), {
    onSuccess: () => form.reset(),
  })
}
</script>

