<template>
  <AdminLayout>
    <Head title="Send Notification" />

    <div class="space-y-6">
      <!-- Breadcrumb -->
      <nav class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.notifications.index')" class="hover:text-gray-700 dark:hover:text-gray-300">
          Manage Notifications
        </Link>
        <span>/</span>
        <span class="text-gray-700 dark:text-gray-300">Send Notification</span>
      </nav>

      <!-- Header with links -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Manage Notifications</h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Send notification via email, SMS, or app (only email active for now)
          </p>
        </div>
        <div class="flex items-center gap-2">
          <Link
            :href="route('admin.notifications.email-logs')"
            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
          >
            Email Logs
          </Link>
          <Link
            :href="route('admin.notifications.templates')"
            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
          >
            Templates
          </Link>
        </div>
      </div>

      <!-- Success / Error messages -->
      <div v-if="flashSuccess" class="rounded-lg border border-success-200 bg-success-50 p-4 text-sm text-success-800 dark:border-success-800 dark:bg-success-900/20 dark:text-success-300">
        {{ flashSuccess }}
      </div>
      <div v-if="flashError" class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800 dark:border-red-800 dark:bg-red-900/20 dark:text-red-300">
        {{ flashError }}
      </div>

      <!-- Send Notification Form -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
        <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-6">Send Notification</h2>

        <form @submit.prevent="submit" class="space-y-6">
          <!-- Recipient Selection -->
          <div class="space-y-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Recipients</label>
            <div class="flex items-center gap-2">
              <input
                id="all_users"
                v-model="form.target_audience"
                type="radio"
                value="all"
                class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700"
              />
              <label for="all_users" class="text-sm font-medium text-gray-700 dark:text-gray-300">All Users</label>
            </div>
            <div class="flex items-start gap-2">
              <input
                id="selected_users"
                v-model="form.target_audience"
                type="radio"
                value="custom"
                class="mt-1 h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700"
              />
              <div class="flex-1">
                <label for="selected_users" class="text-sm font-medium text-gray-700 dark:text-gray-300">Select User</label>
                <div v-if="form.target_audience === 'custom'" class="mt-1 relative">
                  <input
                    v-model="userSearch"
                    type="text"
                    placeholder="Search by email or name..."
                    class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                    @input="handleUserSearch"
                  />
                  <div
                    v-if="userSearchResults.length > 0"
                    class="absolute z-10 w-full mt-1 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-lg max-h-60 overflow-y-auto"
                  >
                    <button
                      v-for="user in userSearchResults"
                      :key="user.id"
                      type="button"
                      @click="selectNotificationUser(user)"
                      class="w-full px-4 py-2 text-left text-sm hover:bg-gray-100 dark:hover:bg-gray-700"
                    >
                      <div class="font-medium">{{ user.name }}</div>
                      <div class="text-xs text-gray-500">{{ user.email }}</div>
                    </button>
                  </div>
                  <div v-if="selectedUsers.length > 0" class="mt-2 flex flex-wrap gap-2">
                    <span
                      v-for="user in selectedUsers"
                      :key="user.id"
                      class="inline-flex items-center gap-1 rounded-full bg-brand-100 dark:bg-brand-900/30 px-3 py-1 text-sm text-brand-800 dark:text-brand-200"
                    >
                      {{ user.name }} ({{ user.email }})
                      <button
                        type="button"
                        @click="removeSelectedUser(user)"
                        class="ml-1 rounded-full hover:bg-brand-200 dark:hover:bg-brand-800 p-0.5"
                        title="Remove"
                      >
                        <span class="sr-only">Remove</span>
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                      </button>
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Notification Channels -->
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Channels</label>
            <div class="flex flex-wrap gap-4">
              <label class="inline-flex items-center gap-2 cursor-pointer">
                <input
                  v-model="form.channels"
                  type="checkbox"
                  value="email"
                  class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700"
                />
                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Email</span>
                <span class="text-xs text-success-600 dark:text-success-400">(Active)</span>
              </label>
              <label class="inline-flex items-center gap-2 cursor-not-allowed opacity-60">
                <input
                  v-model="form.channels"
                  type="checkbox"
                  value="sms"
                  disabled
                  class="h-4 w-4 rounded border-gray-300 text-brand-500 dark:border-gray-600 dark:bg-gray-700"
                />
                <span class="text-sm font-medium text-gray-500 dark:text-gray-400">SMS</span>
                <span class="text-xs text-gray-400">(Coming soon)</span>
              </label>
              <label class="inline-flex items-center gap-2 cursor-not-allowed opacity-60">
                <input
                  v-model="form.channels"
                  type="checkbox"
                  value="app"
                  disabled
                  class="h-4 w-4 rounded border-gray-300 text-brand-500 dark:border-gray-600 dark:bg-gray-700"
                />
                <span class="text-sm font-medium text-gray-500 dark:text-gray-400">App / Push</span>
                <span class="text-xs text-gray-400">(Coming soon)</span>
              </label>
            </div>
          </div>

          <!-- Title -->
          <div>
            <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Title *</label>
            <input
              id="title"
              v-model="form.title"
              type="text"
              required
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
              placeholder="Enter notification title"
            />
            <p v-if="form.errors.title" class="mt-1 text-sm text-red-600 dark:text-red-400">{{ form.errors.title }}</p>
          </div>

          <!-- Message with Template options -->
          <div>
            <div class="flex items-center justify-between mb-2">
              <label for="message" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Message *</label>
              <div class="flex items-center gap-2">
                <select
                  v-model="selectedTemplateId"
                  @change="loadTemplate"
                  class="h-9 rounded-lg border border-gray-300 bg-white px-3 py-1 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
                >
                  <option value="">Load template...</option>
                  <option v-for="t in templates" :key="t.id" :value="t.id">{{ t.name }}</option>
                </select>
                <button
                  type="button"
                  @click="showSaveTemplateModal = true"
                  class="px-3 py-1.5 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                >
                  Save as Template
                </button>
                <button
                  v-if="selectedTemplateId"
                  type="button"
                  @click="showUpdateTemplateModal = true"
                  class="px-3 py-1.5 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                >
                  Update Template
                </button>
              </div>
            </div>
            <RichTextEditor v-model="form.message" placeholder="Enter notification message (supports HTML)" />
            <p v-if="form.errors.message" class="mt-1 text-sm text-red-600 dark:text-red-400">{{ form.errors.message }}</p>
          </div>

          <!-- Send button -->
          <div class="flex justify-end pt-4 border-t border-gray-200 dark:border-gray-700">
            <button
              type="submit"
              :disabled="form.processing || form.channels.length === 0"
              class="px-6 py-2.5 text-sm font-medium text-white bg-success-500 rounded-lg hover:bg-success-600 disabled:opacity-50 disabled:cursor-not-allowed dark:bg-success-600 dark:hover:bg-success-700"
            >
              <span v-if="form.processing" class="flex items-center gap-2">
                <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
                </svg>
                Sending...
              </span>
              <span v-else>Send</span>
            </button>
          </div>
        </form>
      </div>

      <!-- Save as Template Modal -->
      <div v-if="showSaveTemplateModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-xl dark:border-gray-700 dark:bg-gray-800 w-full max-w-md">
          <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Save as Template</h3>
          <input
            v-model="templateName"
            type="text"
            placeholder="Template name"
            class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400 mb-4"
          />
          <div class="flex justify-end gap-2">
            <button
              type="button"
              @click="showSaveTemplateModal = false"
              class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600"
            >
              Cancel
            </button>
            <button
              type="button"
              @click="saveAsTemplate"
              :disabled="!templateName.trim()"
              class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 disabled:opacity-50 dark:bg-brand-600 dark:hover:bg-brand-700"
            >
              Save
            </button>
          </div>
        </div>
      </div>

      <!-- Update Template Modal -->
      <div v-if="showUpdateTemplateModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-xl dark:border-gray-700 dark:bg-gray-800 w-full max-w-md">
          <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Update Template</h3>
          <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
            Update "{{ selectedTemplate?.name }}" with current title and message?
          </p>
          <div class="flex justify-end gap-2">
            <button
              type="button"
              @click="showUpdateTemplateModal = false"
              class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600"
            >
              Cancel
            </button>
            <button
              type="button"
              @click="updateTemplate"
              class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 dark:bg-brand-600 dark:hover:bg-brand-700"
            >
              Update
            </button>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import RichTextEditor from '@/components/admin/RichTextEditor.vue'
import { useRoute } from '@/composables/useRoute'
import { useSweetAlert } from '@/composables/useSweetAlert'
import { useDebounceFn } from '@vueuse/core'
import axios from 'axios'

const { route } = useRoute()
const page = usePage()
const { toast } = useSweetAlert()

interface Template {
  id: number
  name: string
  title: string
  message: string
  created_at?: string
}

interface InitialTemplate {
  id: number
  name: string
  title: string
  message: string
}

interface Props {
  activeChannels: string[]
  templates: Template[]
  initialTemplate?: InitialTemplate | null
}

const props = defineProps<Props>()

const flashSuccess = computed(() => ((page.props.flash as { success?: string } | undefined)?.success ?? '') || '')
const flashError = computed(() => ((page.props.flash as { error?: string } | undefined)?.error ?? '') || '')

const selectedTemplateId = ref<number | ''>('')
const showSaveTemplateModal = ref(false)
const showUpdateTemplateModal = ref(false)
const templateName = ref('')
const userSearch = ref('')
const userSearchResults = ref<{ id: number; name: string; email: string }[]>([])
const selectedUsers = ref<{ id: number; name: string; email: string }[]>([])

const form = useForm({
  title: props.initialTemplate?.title ?? '',
  message: props.initialTemplate?.message ?? '',
  channels: ['email'] as string[],
  target_audience: 'all',
  target_user_input: '',
  target_user_ids: [] as number[],
})

// Load initial template from URL
if (props.initialTemplate) {
  selectedTemplateId.value = props.initialTemplate.id
}

// Ensure at least email is selected when it's active
if (props.activeChannels.includes('email') && form.channels.length === 0) {
  form.channels = ['email']
}

const selectedTemplate = computed(() =>
  props.templates.find((t) => t.id === selectedTemplateId.value)
)

const handleUserSearch = useDebounceFn(async () => {
  if (!userSearch.value) {
    userSearchResults.value = []
    return
  }
  try {
    const response = await axios.get(route('admin.wallets.search-users'), {
      params: { q: userSearch.value },
    })
    userSearchResults.value = response.data
  } catch {
    userSearchResults.value = []
  }
}, 300)

function selectNotificationUser(user: { id: number; name: string; email: string }) {
  if (!selectedUsers.value.some((u) => u.id === user.id)) {
    selectedUsers.value = [...selectedUsers.value, user]
  }
  userSearch.value = ''
  userSearchResults.value = []
}

function removeSelectedUser(user: { id: number }) {
  selectedUsers.value = selectedUsers.value.filter((u) => u.id !== user.id)
}

function loadTemplate() {
  const id = selectedTemplateId.value
  if (!id) return
  const t = props.templates.find((tpl) => tpl.id === id)
  if (t) {
    form.title = t.title
    form.message = t.message
  }
}

async function saveAsTemplate() {
  if (!templateName.value.trim()) {
    toast('Please enter a template name.', 'error')
    return
  }
  if (!form.title?.trim()) {
    toast('Please enter a notification title.', 'error')
    return
  }
  router.post(route('admin.notifications.templates.store'), {
    name: templateName.value.trim(),
    title: form.title,
    message: form.message || '',
  }, {
    preserveScroll: true,
    onSuccess: () => {
      showSaveTemplateModal.value = false
      templateName.value = ''
      toast('Template saved successfully.', 'success')
      router.reload()
    },
    onError: (errors: Record<string, string[]> | unknown) => {
      const err = (errors as Record<string, string[]>)?.errors ?? errors
      const msg = typeof err === 'object' && err ? Object.values(err).flat().join(' ') || 'Failed to save template.' : 'Failed to save template.'
      toast(msg, 'error')
    },
  })
}

async function updateTemplate() {
  const id = selectedTemplateId.value
  if (!id) return
  if (!form.title?.trim()) {
    toast('Please enter a notification title.', 'error')
    return
  }
  router.put(route('admin.notifications.templates.update', { template: id }), {
    name: selectedTemplate.value?.name ?? '',
    title: form.title,
    message: form.message || '',
  }, {
    preserveScroll: true,
    onSuccess: () => {
      showUpdateTemplateModal.value = false
      toast('Template updated successfully.', 'success')
      router.reload()
    },
    onError: (errors: Record<string, string[]> | unknown) => {
      const err = (errors as Record<string, string[]>)?.errors ?? errors
      const msg = typeof err === 'object' && err ? Object.values(err).flat().join(' ') || 'Failed to update template.' : 'Failed to update template.'
      toast(msg, 'error')
    },
  })
}

function submit() {
  if (form.channels.length === 0) {
    return
  }
  if (form.target_audience === 'custom' && selectedUsers.value.length === 0) {
    toast('Please select at least one user.', 'error')
    return
  }
  form.target_user_ids = selectedUsers.value.map((u) => u.id)
  form.post(route('admin.notifications.send'), {
    preserveScroll: true,
    forceFormData: false,
  })
}
</script>
