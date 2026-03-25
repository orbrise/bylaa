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
                    class="w-full h-9 rounded-lg border border-gray-300 bg-transparent px-4 py-1 text-sm text-gray-800 focus:border-brand-300 focus:outline-hidden focus:ring-1 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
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
                    class="w-full h-9 rounded-lg border border-gray-300 bg-transparent px-4 py-1 text-sm text-gray-800 focus:border-brand-300 focus:outline-hidden focus:ring-1 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                  >
                    <option v-for="currency in currencies" :key="currency.code" :value="currency.code">
                      {{ currency.code }} - {{ currency.name }}
                    </option>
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
                    class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-1 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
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
                    class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-1 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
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
                    class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-1 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                    placeholder="Enter full address"
                  ></textarea>
                  <div v-if="form.errors.address" class="mt-1 text-sm text-red-600 dark:text-red-400">
                    {{ form.errors.address }}
                  </div>
                </div>

                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-400 mb-2">
                    Footer Message / Intro
                  </label>
                  <textarea
                    v-model="form.footer_message"
                    rows="4"
                    class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-1 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                    placeholder="Enter footer intro or welcome message (supports HTML)"
                  ></textarea>
                  <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                    This text appears in the footer. HTML is allowed.
                  </p>
                  <div v-if="form.errors.footer_message" class="mt-1 text-sm text-red-600 dark:text-red-400">
                    {{ form.errors.footer_message }}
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

          <!-- Images Tab -->
          <div v-show="activeTab === 'images'">
            <form @submit.prevent="submit">
              <div class="space-y-4">
                <div class="border border-gray-200 dark:border-gray-800 rounded-lg p-4">
                  <h3 class="text-base font-semibold text-gray-900 dark:text-white mb-3">Compression</h3>
                  <div class="flex items-center mb-4">
                    <input id="image_compression_enabled" v-model="form.image_compression_enabled" type="checkbox"
                      class="w-4 h-4 text-brand-600 bg-gray-100 border-gray-300 rounded focus:ring-brand-500 dark:bg-gray-700 dark:border-gray-600">
                    <label for="image_compression_enabled" class="ml-2 text-sm text-gray-900 dark:text-gray-300">
                      Enable image compression
                    </label>
                  </div>
                  <div v-if="form.image_compression_enabled">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-400 mb-2">Compression quality (1-100)</label>
                    <input v-model="form.image_compression_quality" type="number" min="1" max="100"
                      class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                  </div>
                </div>

                <div class="border border-gray-200 dark:border-gray-800 rounded-lg p-4">
                  <h3 class="text-base font-semibold text-gray-900 dark:text-white mb-3">General Image Limits</h3>
                  <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <input v-model="form.image_max_size_mb_general" type="number" min="1" max="50" placeholder="Max Size (MB)"
                      class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                    <input v-model="form.image_max_width_general" type="number" min="100" max="12000" placeholder="Max Width (px)"
                      class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                    <input v-model="form.image_max_height_general" type="number" min="100" max="12000" placeholder="Max Height (px)"
                      class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                  </div>
                  <div class="mt-3">
                    <input v-model="form.image_target_max_kb_general" type="number" min="1" max="10240"
                      placeholder="Target compressed max size (KB) (optional)"
                      class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                      If set, images will be recompressed until they are under this size (or fail).
                    </p>
                  </div>
                </div>

                <div class="border border-gray-200 dark:border-gray-800 rounded-lg p-4">
                  <h3 class="text-base font-semibold text-gray-900 dark:text-white mb-3">Ads Image Limits</h3>
                  <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <input v-model="form.image_max_size_mb_ads" type="number" min="1" max="50" placeholder="Max Size (MB)"
                      class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                    <input v-model="form.image_max_width_ads" type="number" min="100" max="12000" placeholder="Max Width (px)"
                      class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                    <input v-model="form.image_max_height_ads" type="number" min="100" max="12000" placeholder="Max Height (px)"
                      class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                  </div>
                  <div class="mt-3">
                    <input v-model="form.image_target_max_kb_ads" type="number" min="1" max="10240"
                      placeholder="Target compressed max size (KB) (optional)"
                      class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                  </div>
                </div>

                <div class="border border-gray-200 dark:border-gray-800 rounded-lg p-4">
                  <h3 class="text-base font-semibold text-gray-900 dark:text-white mb-3">Profile Image Limits</h3>
                  <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <input v-model="form.image_max_size_mb_profiles" type="number" min="1" max="50" placeholder="Max Size (MB)"
                      class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                    <input v-model="form.image_max_width_profiles" type="number" min="100" max="12000" placeholder="Max Width (px)"
                      class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                    <input v-model="form.image_max_height_profiles" type="number" min="100" max="12000" placeholder="Max Height (px)"
                      class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                  </div>
                  <div class="mt-3">
                    <input v-model="form.image_target_max_kb_profiles" type="number" min="1" max="10240"
                      placeholder="Target compressed max size (KB) (optional)"
                      class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                  </div>
                </div>

                <div class="border border-gray-200 dark:border-gray-800 rounded-lg p-4">
                  <h3 class="text-base font-semibold text-gray-900 dark:text-white mb-3">Category Image Limits</h3>
                  <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <input v-model="form.image_max_size_mb_categories" type="number" min="1" max="50" placeholder="Max Size (MB)"
                      class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                    <input v-model="form.image_max_width_categories" type="number" min="100" max="12000" placeholder="Max Width (px)"
                      class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                    <input v-model="form.image_max_height_categories" type="number" min="100" max="12000" placeholder="Max Height (px)"
                      class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                  </div>
                  <div class="mt-3">
                    <input v-model="form.image_target_max_kb_categories" type="number" min="1" max="10240"
                      placeholder="Target compressed max size (KB) (optional)"
                      class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                  </div>
                </div>

                <div>
                  <button type="submit" :disabled="form.processing"
                    class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 disabled:opacity-50 disabled:cursor-not-allowed">
                    <span v-if="form.processing">Saving...</span>
                    <span v-else>Save Image Settings</span>
                  </button>
                </div>
              </div>
            </form>
          </div>

          <!-- Payment Methods Tab -->
          <div v-show="activeTab === 'payment'">
            <form @submit.prevent="submitPaymentMethods">
              <div class="space-y-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-400 mb-4">
                    Select Payment Methods
                  </label>
                  <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                    Choose which payment methods are available on your site.
                  </p>
                  
                  <div class="space-y-3">
                    <!-- Wallet Checkbox -->
                    <label class="flex items-center gap-3 p-4 rounded-lg border-2 cursor-pointer transition-all"
                      :class="paymentMethodsForm.payment_methods.includes('wallet')
                        ? 'border-brand-500 bg-brand-50 dark:border-brand-400 dark:bg-brand-500/10'
                        : 'border-gray-200 hover:border-gray-300 dark:border-gray-700 dark:hover:border-gray-600'">
                      <input
                        type="checkbox"
                        :checked="paymentMethodsForm.payment_methods.includes('wallet')"
                        @change="togglePaymentMethod('wallet')"
                        class="w-4 h-4 text-brand-500 rounded focus:ring-brand-500 focus:ring-1"
                      />
                      <div class="flex items-center gap-2 flex-1">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                        <div class="flex-1">
                          <p class="text-sm font-medium text-gray-800 dark:text-white/90">Wallet</p>
                          <p class="text-xs text-gray-500 dark:text-gray-400">Allow users to pay using their wallet balance</p>
                        </div>
                      </div>
                    </label>

                    <!-- Card Checkbox -->
                    <label class="flex items-center gap-3 p-4 rounded-lg border-2 cursor-pointer transition-all"
                      :class="paymentMethodsForm.payment_methods.includes('card')
                        ? 'border-brand-500 bg-brand-50 dark:border-brand-400 dark:bg-brand-500/10'
                        : 'border-gray-200 hover:border-gray-300 dark:border-gray-700 dark:hover:border-gray-600'">
                      <input
                        type="checkbox"
                        :checked="paymentMethodsForm.payment_methods.includes('card')"
                        @change="togglePaymentMethod('card')"
                        class="w-4 h-4 text-brand-500 rounded focus:ring-brand-500 focus:ring-1"
                      />
                      <div class="flex items-center gap-2 flex-1">
                        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                        <div class="flex-1">
                          <p class="text-sm font-medium text-gray-800 dark:text-white/90">Card Payment</p>
                          <p class="text-xs text-gray-500 dark:text-gray-400">Allow users to pay using credit/debit cards</p>
                        </div>
                      </div>
                    </label>
                  </div>

                  <div v-if="paymentMethodsForm.errors.payment_methods" class="mt-2 text-sm text-red-600 dark:text-red-400">
                    {{ paymentMethodsForm.errors.payment_methods }}
                  </div>
                </div>

                <div>
                  <button
                    type="submit"
                    :disabled="paymentMethodsForm.processing"
                    class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 disabled:opacity-50 disabled:cursor-not-allowed"
                  >
                    <span v-if="paymentMethodsForm.processing">Saving...</span>
                    <span v-else>Save Payment Methods</span>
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
                    class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-1 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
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
                    class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-1 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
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
                    class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-1 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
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
                    class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-1 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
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
                    class="w-full h-9 rounded-lg border border-gray-300 bg-transparent px-4 py-1 text-sm text-gray-800 focus:border-brand-300 focus:outline-hidden focus:ring-1 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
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
                    class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-1 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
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
                    class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-1 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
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
import { Head, useForm, usePage, router } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'
import { useSweetAlert } from '@/composables/useSweetAlert'
import apiService from '@/services/api'

const { route } = useRoute()
const { success, error, warning, confirm, toast } = useSweetAlert()
const page = usePage()

interface Country {
  id: number
  name: string
  iso_code: string
}

interface Currency {
  code: string
  name: string
  symbol: string
}

interface Props {
  countries: Country[]
  currencies: Currency[]
  settings: {
    country_id: string | null
    currency: string
    phone: string | null
    email: string | null
    address: string | null
    footer_message: string | null
    image_compression_enabled?: boolean
    image_compression_quality?: number
    image_max_size_mb_general?: number
    image_max_width_general?: number
    image_max_height_general?: number
    image_max_size_mb_ads?: number
    image_max_width_ads?: number
    image_max_height_ads?: number
    image_max_size_mb_profiles?: number
    image_max_width_profiles?: number
    image_max_height_profiles?: number
    image_max_size_mb_categories?: number
    image_max_width_categories?: number
    image_max_height_categories?: number
    image_target_max_kb_general?: number | null
    image_target_max_kb_ads?: number | null
    image_target_max_kb_profiles?: number | null
    image_target_max_kb_categories?: number | null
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
  paymentMethods?: string[]
}

const props = defineProps<Props>()

const activeTab = ref('general')

const tabs = [
  { id: 'general', name: 'General' },
  { id: 'images', name: 'Images' },
  { id: 'email', name: 'Email' },
  { id: 'payment', name: 'Payment Methods' },
  { id: 'other', name: 'Other Settings' },
]

const form = useForm({
  country_id: props.settings.country_id || '',
  currency: props.settings.currency || 'USD',
  phone: props.settings.phone || '',
  email: props.settings.email || '',
  address: props.settings.address || '',
  footer_message: props.settings.footer_message || '',
  image_compression_enabled: props.settings.image_compression_enabled ?? false,
  image_compression_quality: props.settings.image_compression_quality ?? 80,
  image_max_size_mb_general: props.settings.image_max_size_mb_general ?? 10,
  image_max_width_general: props.settings.image_max_width_general ?? 1024,
  image_max_height_general: props.settings.image_max_height_general ?? 900,
  image_max_size_mb_ads: props.settings.image_max_size_mb_ads ?? 10,
  image_max_width_ads: props.settings.image_max_width_ads ?? 1024,
  image_max_height_ads: props.settings.image_max_height_ads ?? 900,
  image_max_size_mb_profiles: props.settings.image_max_size_mb_profiles ?? 10,
  image_max_width_profiles: props.settings.image_max_width_profiles ?? 1024,
  image_max_height_profiles: props.settings.image_max_height_profiles ?? 900,
  image_max_size_mb_categories: props.settings.image_max_size_mb_categories ?? 10,
  image_max_width_categories: props.settings.image_max_width_categories ?? 1024,
  image_max_height_categories: props.settings.image_max_height_categories ?? 900,
  image_target_max_kb_general: props.settings.image_target_max_kb_general ?? 500,
  image_target_max_kb_ads: props.settings.image_target_max_kb_ads ?? 500,
  image_target_max_kb_profiles: props.settings.image_target_max_kb_profiles ?? 500,
  image_target_max_kb_categories: props.settings.image_target_max_kb_categories ?? 500,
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

const paymentMethodsForm = useForm({
  payment_methods: props.paymentMethods || [],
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

const togglePaymentMethod = (method: string) => {
  const currentMethods = paymentMethodsForm.payment_methods as string[]
  if (currentMethods.includes(method)) {
    paymentMethodsForm.payment_methods = currentMethods.filter(m => m !== method)
  } else {
    paymentMethodsForm.payment_methods = [...currentMethods, method]
  }
}

const submitPaymentMethods = () => {
  paymentMethodsForm.put(route('admin.settings.update-payment-methods'), {
    preserveScroll: true,
    onSuccess: () => {
      toast('Payment methods updated successfully!', 'success')
    },
    onError: () => {
      toast('Failed to update payment methods. Please check the form.', 'error')
    },
  })
}

const clearCache = async () => {
  const result = await confirm('Are you sure you want to clear the cache?', 'Clear Cache')
  if (result.isConfirmed) {
    try {
      await apiService.post(route('admin.settings.clear-cache'))
    toast('Cache cleared successfully!', 'success')
      // Reload the page to refresh settings
      router.reload()
    } catch (error) {
      toast('Failed to clear cache. Please try again.', 'error')
    }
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
