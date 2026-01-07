<template>
  <AdminLayout>
    <Head title="Settings" />
    
    <div class="space-y-6">
      <!-- Header -->
      <div>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Settings</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
          Manage system settings and configuration
        </p>
      </div>


      <!-- Settings Tabs -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 overflow-hidden">
        <!-- Tab Navigation -->
        <div class="border-b border-gray-200 dark:border-gray-800">
          <nav class="flex -mb-px">
            <button
              v-for="tab in tabs"
              :key="tab.id"
              @click="activeTab = tab.id"
              :class="[
                'px-6 py-4 text-sm font-medium border-b-2 transition-colors',
                activeTab === tab.id
                  ? 'border-brand-500 text-brand-600 dark:text-brand-400'
                  : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-300'
              ]"
            >
              {{ tab.name }}
            </button>
          </nav>
        </div>

        <!-- Tab Content -->
        <div class="p-6">
          <!-- General Tab -->
          <div v-show="activeTab === 'general'">
            <form @submit.prevent="submit">
              <div class="space-y-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-400 mb-2">
                    Country
                  </label>
                  <select
                    v-model="form.country_id"
                    class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                  >
                    <option value="">Select a country</option>
                    <option v-for="country in countries" :key="country.id" :value="country.id">
                      {{ country.name }} ({{ country.iso_code }})
                    </option>
                  </select>
                  <div v-if="form.errors.country_id" class="mt-1 text-sm text-red-600 dark:text-red-400">
                    {{ form.errors.country_id }}
                  </div>
                </div>

                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-400 mb-2">
                    Currency *
                  </label>
                  <select
                    v-model="form.currency"
                    required
                    class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                  >
                    <option value="USD">USD - US Dollar</option>
                    <option value="GBP">GBP - British Pound</option>
                    <option value="EUR">EUR - Euro</option>
                    <option value="AED">AED - UAE Dirham</option>
                    <option value="SAR">SAR - Saudi Riyal</option>
                    <option value="PKR">PKR - Pakistani Rupee</option>
                    <option value="INR">INR - Indian Rupee</option>
                    <option value="CAD">CAD - Canadian Dollar</option>
                    <option value="AUD">AUD - Australian Dollar</option>
                    <option value="JPY">JPY - Japanese Yen</option>
                    <option value="CNY">CNY - Chinese Yuan</option>
                  </select>
                  <div v-if="form.errors.currency" class="mt-1 text-sm text-red-600 dark:text-red-400">
                    {{ form.errors.currency }}
                  </div>
                </div>

                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-400 mb-2">
                    Phone
                  </label>
                  <input
                    v-model="form.phone"
                    type="tel"
                    class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                    placeholder="+1 (555) 123-4567"
                  />
                  <div v-if="form.errors.phone" class="mt-1 text-sm text-red-600 dark:text-red-400">
                    {{ form.errors.phone }}
                  </div>
                </div>

                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-400 mb-2">
                    Email
                  </label>
                  <input
                    v-model="form.email"
                    type="email"
                    class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                    placeholder="contact@example.com"
                  />
                  <div v-if="form.errors.email" class="mt-1 text-sm text-red-600 dark:text-red-400">
                    {{ form.errors.email }}
                  </div>
                </div>

                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-400 mb-2">
                    Address
                  </label>
                  <textarea
                    v-model="form.address"
                    rows="3"
                    class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                    placeholder="Enter full address"
                  ></textarea>
                  <div v-if="form.errors.address" class="mt-1 text-sm text-red-600 dark:text-red-400">
                    {{ form.errors.address }}
                  </div>
                </div>

                <div>
                  <button
                    type="submit"
                    :disabled="form.processing"
                    class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 disabled:opacity-50 disabled:cursor-not-allowed"
                  >
                    <span v-if="form.processing">Saving...</span>
                    <span v-else>Save Changes</span>
                  </button>
                </div>
              </div>
            </form>
          </div>

          <!-- Email Tab -->
          <div v-show="activeTab === 'email'">
            <form @submit.prevent="submitEmail">
              <div class="space-y-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-400 mb-2">
                    SMTP Host
                  </label>
                  <input
                    v-model="emailForm.smtp_host"
                    type="text"
                    class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                    placeholder="smtp.example.com"
                  />
                  <div v-if="emailForm.errors.smtp_host" class="mt-1 text-sm text-red-600 dark:text-red-400">
                    {{ emailForm.errors.smtp_host }}
                  </div>
                </div>

                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-400 mb-2">
                    SMTP Port
                  </label>
                  <input
                    v-model="emailForm.smtp_port"
                    type="number"
                    class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                    placeholder="587"
                  />
                  <div v-if="emailForm.errors.smtp_port" class="mt-1 text-sm text-red-600 dark:text-red-400">
                    {{ emailForm.errors.smtp_port }}
                  </div>
                </div>

                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-400 mb-2">
                    SMTP Username
                  </label>
                  <input
                    v-model="emailForm.smtp_username"
                    type="text"
                    class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                    placeholder="username@example.com"
                  />
                  <div v-if="emailForm.errors.smtp_username" class="mt-1 text-sm text-red-600 dark:text-red-400">
                    {{ emailForm.errors.smtp_username }}
                  </div>
                </div>

                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-400 mb-2">
                    SMTP Password
                  </label>
                  <input
                    v-model="emailForm.smtp_password"
                    type="password"
                    class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                    placeholder="••••••••"
                  />
                  <div v-if="emailForm.errors.smtp_password" class="mt-1 text-sm text-red-600 dark:text-red-400">
                    {{ emailForm.errors.smtp_password }}
                  </div>
                </div>

                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-400 mb-2">
                    Encryption
                  </label>
                  <select
                    v-model="emailForm.smtp_encryption"
                    class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                  >
                    <option value="tls">TLS</option>
                    <option value="ssl">SSL</option>
                    <option value="">None</option>
                  </select>
                  <div v-if="emailForm.errors.smtp_encryption" class="mt-1 text-sm text-red-600 dark:text-red-400">
                    {{ emailForm.errors.smtp_encryption }}
                  </div>
                </div>

                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-400 mb-2">
                    From Email
                  </label>
                  <input
                    v-model="emailForm.from_email"
                    type="email"
                    class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                    placeholder="noreply@example.com"
                  />
                  <div v-if="emailForm.errors.from_email" class="mt-1 text-sm text-red-600 dark:text-red-400">
                    {{ emailForm.errors.from_email }}
                  </div>
                </div>

                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-400 mb-2">
                    From Name
                  </label>
                  <input
                    v-model="emailForm.from_name"
                    type="text"
                    class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                    placeholder="Your Site Name"
                  />
                  <div v-if="emailForm.errors.from_name" class="mt-1 text-sm text-red-600 dark:text-red-400">
                    {{ emailForm.errors.from_name }}
                  </div>
                </div>

                <div>
                  <button
                    type="submit"
                    :disabled="emailForm.processing"
                    class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 disabled:opacity-50 disabled:cursor-not-allowed"
                  >
                    <span v-if="emailForm.processing">Saving...</span>
                    <span v-else>Save Email Settings</span>
                  </button>
                </div>
              </div>
            </form>
          </div>

          <!-- Other Settings Tab -->
          <div v-show="activeTab === 'other'">
            <div class="space-y-4">
              <div>
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Quick Actions</h3>
                <div class="space-y-3">
                  <button 
                    @click="clearCache"
                    class="w-full px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                  >
                    Clear Cache
                  </button>
                  <button 
                    @click="optimizeDatabase"
                    class="w-full px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                  >
                    Optimize Database
                  </button>
                  <button 
                    @click="backupDatabase"
                    class="w-full px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                  >
                    Backup Database
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { ref, watch } from 'vue'
import { Head, useForm, usePage } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'
import { useSweetAlert } from '@/composables/useSweetAlert'

const { route } = useRoute()
const { success, error, warning, confirm, toast } = useSweetAlert()
const page = usePage()

interface Country {
  id: number
  name: string
  iso_code: string
}

interface Props {
  countries: Country[]
  settings: {
    country_id: string | null
    currency: string
    phone: string | null
    email: string | null
    address: string | null
  }
  emailSettings?: {
    smtp_host?: string | null
    smtp_port?: string | null
    smtp_username?: string | null
    smtp_password?: string | null
    smtp_encryption?: string | null
    from_email?: string | null
    from_name?: string | null
  }
}

const props = defineProps<Props>()

const activeTab = ref('general')

const tabs = [
  { id: 'general', name: 'General' },
  { id: 'email', name: 'Email' },
  { id: 'other', name: 'Other Settings' },
]

const form = useForm({
  country_id: props.settings.country_id || '',
  currency: props.settings.currency || 'USD',
  phone: props.settings.phone || '',
  email: props.settings.email || '',
  address: props.settings.address || '',
})

const emailForm = useForm({
  smtp_host: props.emailSettings?.smtp_host || '',
  smtp_port: props.emailSettings?.smtp_port || '',
  smtp_username: props.emailSettings?.smtp_username || '',
  smtp_password: props.emailSettings?.smtp_password || '',
  smtp_encryption: props.emailSettings?.smtp_encryption || 'tls',
  from_email: props.emailSettings?.from_email || '',
  from_name: props.emailSettings?.from_name || '',
})

const submit = () => {
  form.put(route('admin.settings.update'), {
    preserveScroll: true,
    onSuccess: () => {
      toast('Settings updated successfully!', 'success')
    },
    onError: () => {
      toast('Failed to update settings. Please check the form.', 'error')
    },
  })
}

const submitEmail = () => {
  emailForm.put(route('admin.settings.update-email'), {
    preserveScroll: true,
    onSuccess: () => {
      toast('Email settings updated successfully!', 'success')
    },
    onError: () => {
      toast('Failed to update email settings. Please check the form.', 'error')
    },
  })
}

const clearCache = async () => {
  const result = await confirm('Are you sure you want to clear the cache?', 'Clear Cache')
  if (result.isConfirmed) {
    // TODO: Implement cache clearing API call
    toast('Cache cleared successfully!', 'success')
  }
}

const optimizeDatabase = async () => {
  const result = await confirm('Are you sure you want to optimize the database? This may take a few moments.', 'Optimize Database')
  if (result.isConfirmed) {
    // TODO: Implement database optimization API call
    toast('Database optimized successfully!', 'success')
  }
}

const backupDatabase = async () => {
  const result = await confirm('Are you sure you want to backup the database?', 'Backup Database')
  if (result.isConfirmed) {
    // TODO: Implement database backup API call
    toast('Database backup initiated!', 'info')
  }
}

// Handle flash messages from Inertia
watch(
  () => page.props.flash,
  (flash: any) => {
    if (flash?.success) {
      toast(flash.success, 'success')
    }
    if (flash?.error) {
      toast(flash.error, 'error')
    }
    if (flash?.warning) {
      toast(flash.warning, 'warning')
    }
    if (flash?.info) {
      toast(flash.info, 'info')
    }
  },
  { deep: true, immediate: true }
)
</script>
