<template>
  <AdminLayout>
    <Head title="Edit Profile" />

    <div class="mx-auto max-w-3xl space-y-5">
      <div class="rounded-lg border border-gray-200 bg-white p-5">
        <h1 class="text-xl font-semibold text-gray-900">Edit Profile</h1>
        <p class="mt-1 text-sm text-gray-500">
          Update your admin name and profile image.
        </p>
      </div>

      <div class="rounded-lg border border-gray-200 bg-white p-5">
        <form @submit.prevent="submitProfile" class="space-y-5">
          <div class="rounded-xl border border-gray-200 bg-gray-50/40 p-4 md:p-5">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
              <div class="flex items-center gap-4">
                <img
                  :src="previewImage || adminProfile.profile_image_url || fallbackImage"
                  alt="Admin profile"
                  class="h-24 w-24 md:h-28 md:w-28 rounded-full border-2 border-white shadow-sm object-cover"
                />
                <div>
                  <p class="text-lg font-semibold leading-6 text-gray-900">{{ form.name || adminProfile.name }}</p>
                  <p class="mt-1 text-sm text-gray-600">{{ adminProfile.email }}</p>
                </div>
              </div>

              <div class="w-full md:w-auto">
                <input
                  id="profile_image"
                  type="file"
                  accept="image/*"
                  @change="onImageChange"
                  class="hidden"
                />
                <label
                  for="profile_image"
                  class="inline-flex cursor-pointer items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-xs transition hover:bg-gray-100"
                >
                  Choose file
                </label>
                <p class="mt-2 max-w-64 truncate text-sm text-gray-600">{{ selectedFileName || 'No file chosen' }}</p>
                <p v-if="form.errors.profile_image" class="mt-1 text-xs text-red-600">{{ form.errors.profile_image }}</p>
              </div>
            </div>
          </div>

          <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">Name</label>
            <input
              v-model="form.name"
              type="text"
              class="h-11 w-full rounded-lg border border-gray-300 px-4 text-sm text-gray-800 outline-none focus:border-brand-300"
            />
            <p v-if="form.errors.name" class="mt-1 text-xs text-red-600">{{ form.errors.name }}</p>
          </div>

          <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">Email</label>
            <input
              :value="adminProfile.email"
              type="text"
              disabled
              class="h-11 w-full rounded-lg border border-gray-200 bg-gray-50 px-4 text-sm text-gray-500"
            />
          </div>

          <div class="flex justify-end">
            <button
              type="submit"
              :disabled="form.processing"
              class="rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600 disabled:opacity-60"
            >
              {{ form.processing ? 'Saving...' : 'Save Changes' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3'
import { ref } from 'vue'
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
const previewImage = ref<string | null>(null)
const selectedFileName = ref('')

const form = useForm({
  name: props.adminProfile?.name || '',
  profile_image: null as File | null,
})

const onImageChange = (event: Event) => {
  const input = event.target as HTMLInputElement
  const file = input.files?.[0] || null
  form.profile_image = file
  selectedFileName.value = file?.name || ''
  previewImage.value = file ? URL.createObjectURL(file) : null
}

const submitProfile = () => {
  form.post(route('admin.profile.update'))
}
</script>

