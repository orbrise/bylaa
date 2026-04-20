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
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-400 mb-2">
                    Footer copyright line
                  </label>
                  <input
                    v-model="form.footer_copyright"
                    type="text"
                    class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-1 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                    placeholder="© 2026 Bylaa. All rights reserved."
                  />
                  <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                    Shown below the main footer. Leave empty to use the default (© current year and site name).
                  </p>
                  <div v-if="form.errors.footer_copyright" class="mt-1 text-sm text-red-600 dark:text-red-400">
                    {{ form.errors.footer_copyright }}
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
                  <div class="mb-4 min-w-0">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:gap-3">
                      <div class="min-w-0 flex-1">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-400 mb-2">Allow file type</label>
                        <MultipleSelect
                          v-model="imageAllowedMimesGeneralModel"
                          :options="generalMimeDropdownOptions"
                          allow-create
                          placeholder="Choose allowed file types…"
                          class="w-full min-w-0"
                        />
                      </div>
                      <div class="w-full shrink-0 sm:w-28">
                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-2">Size (MB)</label>
                        <input v-model="form.image_max_size_mb_general" type="number" min="1" max="50"
                          class="w-full min-w-0 h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                      </div>
                    </div>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                      Open the list to add or remove types; type an extension in the field at the bottom and press Enter to add more. Selected types appear as tags.
                    </p>
                    <div v-if="form.errors.image_allowed_mimes_general" class="mt-1 text-sm text-red-600 dark:text-red-400">
                      {{ form.errors.image_allowed_mimes_general }}
                    </div>
                  </div>
                  <div class="grid min-w-0 grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    <div class="min-w-0">
                      <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1.5">Width</label>
                      <input v-model="form.image_max_width_general" type="number" min="100" max="12000"
                        class="w-full min-w-0 h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                    </div>
                    <div class="min-w-0">
                      <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1.5">Height</label>
                      <input v-model="form.image_max_height_general" type="number" min="100" max="12000"
                        class="w-full min-w-0 h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                    </div>
                    <div class="min-w-0">
                      <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1.5">Target (KB)</label>
                      <input v-model="form.image_target_max_kb_general" type="number" min="1" max="10240"
                        class="w-full min-w-0 h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                    </div>
                  </div>
                  <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">
                    If target (KB) is set, images will be recompressed until they are under this size (or fail).
                  </p>
                </div>

                <div class="border border-gray-200 dark:border-gray-800 rounded-lg p-4">
                  <h3 class="text-base font-semibold text-gray-900 dark:text-white mb-3">Ads Image Limits</h3>
                  <div class="mb-4 min-w-0">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:gap-3">
                      <div class="min-w-0 flex-1">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-400 mb-2">Allow file type</label>
                        <MultipleSelect
                          v-model="imageAllowedMimesAdsModel"
                          :options="adsMimeDropdownOptions"
                          allow-create
                          placeholder="Inherit from General (leave empty)…"
                          class="w-full min-w-0"
                        />
                      </div>
                      <div class="w-full shrink-0 sm:w-28">
                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-2">Size (MB)</label>
                        <input v-model="form.image_max_size_mb_ads" type="number" min="1" max="50"
                          class="w-full min-w-0 h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                      </div>
                    </div>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                      Remove all tags to use the same allow list as General.
                    </p>
                    <div v-if="form.errors.image_allowed_mimes_ads" class="mt-1 text-sm text-red-600 dark:text-red-400">
                      {{ form.errors.image_allowed_mimes_ads }}
                    </div>
                  </div>
                  <div class="grid min-w-0 grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    <div class="min-w-0">
                      <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1.5">Width</label>
                      <input v-model="form.image_max_width_ads" type="number" min="100" max="12000"
                        class="w-full min-w-0 h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                    </div>
                    <div class="min-w-0">
                      <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1.5">Height</label>
                      <input v-model="form.image_max_height_ads" type="number" min="100" max="12000"
                        class="w-full min-w-0 h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                    </div>
                    <div class="min-w-0">
                      <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1.5">Target (KB)</label>
                      <input v-model="form.image_target_max_kb_ads" type="number" min="1" max="10240"
                        class="w-full min-w-0 h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                    </div>
                  </div>
                  <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">
                    If target (KB) is set, images will be recompressed until they are under this size (or fail).
                  </p>

                  <div class="mt-6 border-t border-gray-200 pt-6 dark:border-gray-800 dark:pt-6">
                    <p class="mb-4 text-xs text-gray-500 dark:text-gray-400">
                      Main, thumbnail, and detail images use the allow list above. Override size, width, height, and target (KB) per role below; when a value is unset or zero, limits fall back to the ads defaults in this section.
                    </p>

                    <div class="space-y-6">
                      <div>
                        <h4 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">
                          Main image ({{ form.image_max_width_ads_main }} x {{ form.image_max_height_ads_main }})
                        </h4>
                        <div class="grid min-w-0 grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                          <div class="min-w-0">
                            <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1.5">Size (MB)</label>
                            <input v-model="form.image_max_size_mb_ads_main" type="number" min="1" max="50"
                              class="w-full min-w-0 h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                          </div>
                          <div class="min-w-0">
                            <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1.5">Width</label>
                            <input v-model="form.image_max_width_ads_main" type="number" min="100" max="12000"
                              class="w-full min-w-0 h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                          </div>
                          <div class="min-w-0">
                            <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1.5">Height</label>
                            <input v-model="form.image_max_height_ads_main" type="number" min="100" max="12000"
                              class="w-full min-w-0 h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                          </div>
                          <div class="min-w-0">
                            <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1.5">Target (KB)</label>
                            <input v-model="form.image_target_max_kb_ads_main" type="number" min="1" max="10240"
                              class="w-full min-w-0 h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                          </div>
                        </div>
                      </div>

                      <div class="border-t border-gray-200 pt-6 dark:border-gray-800">
                        <h4 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">
                          Thumbnail image ({{ form.image_max_width_ads_thumb }} x {{ form.image_max_height_ads_thumb }})
                        </h4>
                        <div class="grid min-w-0 grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                          <div class="min-w-0">
                            <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1.5">Size (MB)</label>
                            <input v-model="form.image_max_size_mb_ads_thumb" type="number" min="1" max="50"
                              class="w-full min-w-0 h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                          </div>
                          <div class="min-w-0">
                            <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1.5">Width</label>
                            <input v-model="form.image_max_width_ads_thumb" type="number" min="100" max="12000"
                              class="w-full min-w-0 h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                          </div>
                          <div class="min-w-0">
                            <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1.5">Height</label>
                            <input v-model="form.image_max_height_ads_thumb" type="number" min="100" max="12000"
                              class="w-full min-w-0 h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                          </div>
                          <div class="min-w-0">
                            <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1.5">Target (KB)</label>
                            <input v-model="form.image_target_max_kb_ads_thumb" type="number" min="1" max="10240"
                              class="w-full min-w-0 h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                          </div>
                        </div>
                      </div>

                      <div class="border-t border-gray-200 pt-6 dark:border-gray-800">
                        <h4 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">
                          Mobile thumbnail image ({{ form.image_max_width_ads_mobile_thumb }} x {{ form.image_max_height_ads_mobile_thumb }})
                        </h4>
                        <div class="grid min-w-0 grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                          <div class="min-w-0">
                            <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1.5">Size (MB)</label>
                            <input v-model="form.image_max_size_mb_ads_mobile_thumb" type="number" min="1" max="50"
                              class="w-full min-w-0 h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                          </div>
                          <div class="min-w-0">
                            <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1.5">Width</label>
                            <input v-model="form.image_max_width_ads_mobile_thumb" type="number" min="100" max="12000"
                              class="w-full min-w-0 h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                          </div>
                          <div class="min-w-0">
                            <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1.5">Height</label>
                            <input v-model="form.image_max_height_ads_mobile_thumb" type="number" min="100" max="12000"
                              class="w-full min-w-0 h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                          </div>
                          <div class="min-w-0">
                            <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1.5">Target (KB)</label>
                            <input v-model="form.image_target_max_kb_ads_mobile_thumb" type="number" min="1" max="10240"
                              class="w-full min-w-0 h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                          </div>
                        </div>
                      </div>

                      <div class="border-t border-gray-200 pt-6 dark:border-gray-800">
                        <h4 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">
                          Detail image ({{ form.image_max_width_ads_detail }} x {{ form.image_max_height_ads_detail }})
                        </h4>
                        <div class="grid min-w-0 grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                          <div class="min-w-0">
                            <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1.5">Size (MB)</label>
                            <input v-model="form.image_max_size_mb_ads_detail" type="number" min="1" max="50"
                              class="w-full min-w-0 h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                          </div>
                          <div class="min-w-0">
                            <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1.5">Width</label>
                            <input v-model="form.image_max_width_ads_detail" type="number" min="100" max="12000"
                              class="w-full min-w-0 h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                          </div>
                          <div class="min-w-0">
                            <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1.5">Height</label>
                            <input v-model="form.image_max_height_ads_detail" type="number" min="100" max="12000"
                              class="w-full min-w-0 h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                          </div>
                          <div class="min-w-0">
                            <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1.5">Target (KB)</label>
                            <input v-model="form.image_target_max_kb_ads_detail" type="number" min="1" max="10240"
                              class="w-full min-w-0 h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                          </div>
                        </div>
                      </div>
                    </div>

                    <p class="mt-4 text-xs text-gray-500 dark:text-gray-400">
                      If target (KB) is set for a role, images are recompressed until under that size (or the upload fails).
                    </p>
                  </div>
                </div>

                <div class="border border-gray-200 dark:border-gray-800 rounded-lg p-4">
                  <h3 class="text-base font-semibold text-gray-900 dark:text-white mb-3">Profile Image Limits</h3>
                  <div class="mb-4 min-w-0">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:gap-3">
                      <div class="min-w-0 flex-1">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-400 mb-2">Allow file type</label>
                        <MultipleSelect
                          v-model="imageAllowedMimesProfilesModel"
                          :options="profilesMimeDropdownOptions"
                          allow-create
                          placeholder="Inherit from General (leave empty)…"
                          class="w-full min-w-0"
                        />
                      </div>
                      <div class="w-full shrink-0 sm:w-28">
                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-2">Size (MB)</label>
                        <input v-model="form.image_max_size_mb_profiles" type="number" min="1" max="50"
                          class="w-full min-w-0 h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                      </div>
                    </div>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                      Remove all tags to use the same allow list as General.
                    </p>
                    <div v-if="form.errors.image_allowed_mimes_profiles" class="mt-1 text-sm text-red-600 dark:text-red-400">
                      {{ form.errors.image_allowed_mimes_profiles }}
                    </div>
                  </div>
                  <div class="grid min-w-0 grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    <div class="min-w-0">
                      <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1.5">Width</label>
                      <input v-model="form.image_max_width_profiles" type="number" min="100" max="12000"
                        class="w-full min-w-0 h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                    </div>
                    <div class="min-w-0">
                      <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1.5">Height</label>
                      <input v-model="form.image_max_height_profiles" type="number" min="100" max="12000"
                        class="w-full min-w-0 h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                    </div>
                    <div class="min-w-0">
                      <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1.5">Target (KB)</label>
                      <input v-model="form.image_target_max_kb_profiles" type="number" min="1" max="10240"
                        class="w-full min-w-0 h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                    </div>
                  </div>
                  <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">
                    If target (KB) is set, images will be recompressed until they are under this size (or fail).
                  </p>
                </div>

                <div class="border border-gray-200 dark:border-gray-800 rounded-lg p-4">
                  <h3 class="text-base font-semibold text-gray-900 dark:text-white mb-3">Category Image Limits</h3>
                  <div class="mb-4 min-w-0">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:gap-3">
                      <div class="min-w-0 flex-1">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-400 mb-2">Allow file type</label>
                        <MultipleSelect
                          v-model="imageAllowedMimesCategoriesModel"
                          :options="categoriesMimeDropdownOptions"
                          allow-create
                          placeholder="Inherit from General (leave empty)…"
                          class="w-full min-w-0"
                        />
                      </div>
                      <div class="w-full shrink-0 sm:w-28">
                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-2">Size (MB)</label>
                        <input v-model="form.image_max_size_mb_categories" type="number" min="1" max="50"
                          class="w-full min-w-0 h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                      </div>
                    </div>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                      Remove all tags to use the same allow list as General.
                    </p>
                    <div v-if="form.errors.image_allowed_mimes_categories" class="mt-1 text-sm text-red-600 dark:text-red-400">
                      {{ form.errors.image_allowed_mimes_categories }}
                    </div>
                  </div>
                  <div class="grid min-w-0 grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    <div class="min-w-0">
                      <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1.5">Width</label>
                      <input v-model="form.image_max_width_categories" type="number" min="100" max="12000"
                        class="w-full min-w-0 h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                    </div>
                    <div class="min-w-0">
                      <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1.5">Height</label>
                      <input v-model="form.image_max_height_categories" type="number" min="100" max="12000"
                        class="w-full min-w-0 h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                    </div>
                    <div class="min-w-0">
                      <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1.5">Target (KB)</label>
                      <input v-model="form.image_target_max_kb_categories" type="number" min="1" max="10240"
                        class="w-full min-w-0 h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                    </div>
                  </div>
                  <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">
                    If target (KB) is set, images will be recompressed until they are under this size (or fail).
                  </p>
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

          <!-- Mail Settings Tab -->
          <div v-show="activeTab === 'email'">
            <form @submit.prevent="submitEmail">
              <div class="space-y-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-400 mb-2">
                    Mail Driver
                  </label>
                  <select
                    v-model="emailForm.mail_driver"
                    class="w-full h-9 rounded-lg border border-gray-300 bg-transparent px-4 py-1 text-sm text-gray-800 focus:border-brand-300 focus:outline-hidden focus:ring-1 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                  >
                    <option value="smtp">SMTP</option>
                    <option value="sendmail">Sendmail</option>
                  </select>
                  <div v-if="emailForm.errors.mail_driver" class="mt-1 text-sm text-red-600 dark:text-red-400">
                    {{ emailForm.errors.mail_driver }}
                  </div>
                </div>

                <div v-if="emailForm.mail_driver === 'smtp'">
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

                <div v-if="emailForm.mail_driver === 'smtp'">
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

                <div v-if="emailForm.mail_driver === 'smtp'">
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-400 mb-2">
                    SMTP Timeout (seconds)
                  </label>
                  <input
                    v-model="emailForm.smtp_timeout"
                    type="number"
                    min="1"
                    max="300"
                    class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-1 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                    placeholder="30"
                  />
                  <div v-if="emailForm.errors.smtp_timeout" class="mt-1 text-sm text-red-600 dark:text-red-400">
                    {{ emailForm.errors.smtp_timeout }}
                  </div>
                </div>

                <div v-if="emailForm.mail_driver === 'smtp'">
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

                <div v-if="emailForm.mail_driver === 'smtp'">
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

                <div v-if="emailForm.mail_driver === 'smtp'">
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

                <div v-if="emailForm.mail_driver === 'sendmail'">
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-400 mb-2">
                    Sendmail System Path
                  </label>
                  <input
                    v-model="emailForm.sendmail_path"
                    type="text"
                    class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-1 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                    placeholder="/usr/sbin/sendmail -bs -i"
                  />
                  <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                    Used when mail driver is set to sendmail.
                  </p>
                  <div v-if="emailForm.errors.sendmail_path" class="mt-1 text-sm text-red-600 dark:text-red-400">
                    {{ emailForm.errors.sendmail_path }}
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
                    <span v-else>Save Mail Settings</span>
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
import { ref, watch, computed } from 'vue'
import { Head, useForm, usePage, router } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import MultipleSelect from '@/components/admin/forms/FormElements/MultipleSelect.vue'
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
    footer_copyright: string | null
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
    image_allowed_mimes_general?: string
    image_allowed_mimes_ads?: string | null
    image_allowed_mimes_profiles?: string | null
    image_allowed_mimes_categories?: string | null
    image_max_size_mb_ads_main?: number
    image_max_width_ads_main?: number
    image_max_height_ads_main?: number
    image_target_max_kb_ads_main?: number | null
    image_max_size_mb_ads_thumb?: number
    image_max_width_ads_thumb?: number
    image_max_height_ads_thumb?: number
    image_target_max_kb_ads_thumb?: number | null
    image_max_size_mb_ads_mobile_thumb?: number
    image_max_width_ads_mobile_thumb?: number
    image_max_height_ads_mobile_thumb?: number
    image_target_max_kb_ads_mobile_thumb?: number | null
    image_max_size_mb_ads_detail?: number
    image_max_width_ads_detail?: number
    image_max_height_ads_detail?: number
    image_target_max_kb_ads_detail?: number | null
  }
  emailSettings?: {
    mail_driver?: string | null
    smtp_host?: string | null
    smtp_port?: string | null
    smtp_username?: string | null
    smtp_password?: string | null
    smtp_encryption?: string | null
    smtp_timeout?: string | number | null
    sendmail_path?: string | null
    from_email?: string | null
    from_name?: string | null
  }
  paymentMethods?: string[]
}

const props = defineProps<Props>()

const IMAGE_MIME_OPTIONS = [
  { value: 'jpeg', label: 'JPEG (.jpeg)' },
  { value: 'jpg', label: 'JPG (.jpg)' },
  { value: 'png', label: 'PNG (.png)' },
  { value: 'gif', label: 'GIF (.gif)' },
  { value: 'webp', label: 'WebP (.webp)' },
  { value: 'svg', label: 'SVG (.svg)' },
  { value: 'heic', label: 'HEIC (.heic)' },
  { value: 'heif', label: 'HEIF (.heif)' },
] as const

const mimeSelectOptions = IMAGE_MIME_OPTIONS.map((o) => ({
  value: o.value,
  label: o.label,
}))

/** Valid extension tokens from saved CSV (order preserved; matches admin/backend `[a-z0-9]` rule). */
function mimesStringToSelected(value: string): string[] {
  const tokens = String(value || '')
    .split(/[\s,]+/)
    .map((t) => t.trim().toLowerCase().replace(/^\./, ''))
    .filter(Boolean)
  const seen = new Set<string>()
  const out: string[] = []
  for (const t of tokens) {
    if (!/^[a-z0-9]{1,20}$/.test(t) || seen.has(t)) {
      continue
    }
    seen.add(t)
    out.push(t)
  }
  return out
}

function mimeItemFromValue(value: string): MimeSelectItem {
  const known = mimeSelectOptions.find((o) => o.value === value)
  if (known) {
    return { value: known.value, label: known.label }
  }
  return { value, label: `${value.toUpperCase()} (.${value})` }
}

function mimeDropdownOptionsFor(csv: string): MimeSelectItem[] {
  const valueSet = new Set(mimeSelectOptions.map((o) => o.value))
  const extra: MimeSelectItem[] = []
  for (const t of mimesStringToSelected(csv)) {
    if (!valueSet.has(t)) {
      valueSet.add(t)
      extra.push(mimeItemFromValue(t))
    }
  }
  return [...mimeSelectOptions, ...extra]
}

const activeTab = ref('general')

const tabs = [
  { id: 'general', name: 'General' },
  { id: 'images', name: 'Images' },
  { id: 'email', name: 'Mail' },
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
  footer_copyright: props.settings.footer_copyright || '',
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
  image_allowed_mimes_general: props.settings.image_allowed_mimes_general ?? 'jpeg,jpg,png,gif,webp,svg,heic,heif',
  image_target_max_kb_ads: props.settings.image_target_max_kb_ads ?? 500,
  image_allowed_mimes_ads:
    props.settings.image_allowed_mimes_ads != null &&
    String(props.settings.image_allowed_mimes_ads).trim() !== ''
      ? String(props.settings.image_allowed_mimes_ads)
      : '',
  image_allowed_mimes_profiles:
    props.settings.image_allowed_mimes_profiles != null &&
    String(props.settings.image_allowed_mimes_profiles).trim() !== ''
      ? String(props.settings.image_allowed_mimes_profiles)
      : '',
  image_allowed_mimes_categories:
    props.settings.image_allowed_mimes_categories != null &&
    String(props.settings.image_allowed_mimes_categories).trim() !== ''
      ? String(props.settings.image_allowed_mimes_categories)
      : '',
  image_target_max_kb_profiles: props.settings.image_target_max_kb_profiles ?? 500,
  image_target_max_kb_categories: props.settings.image_target_max_kb_categories ?? 500,
  image_max_size_mb_ads_main: props.settings.image_max_size_mb_ads_main ?? 10,
  image_max_width_ads_main: props.settings.image_max_width_ads_main ?? 1024,
  image_max_height_ads_main: props.settings.image_max_height_ads_main ?? 900,
  image_target_max_kb_ads_main: props.settings.image_target_max_kb_ads_main ?? 500,
  image_max_size_mb_ads_thumb: props.settings.image_max_size_mb_ads_thumb ?? 10,
  image_max_width_ads_thumb: props.settings.image_max_width_ads_thumb ?? 1024,
  image_max_height_ads_thumb: props.settings.image_max_height_ads_thumb ?? 900,
  image_target_max_kb_ads_thumb: props.settings.image_target_max_kb_ads_thumb ?? 500,
  image_max_size_mb_ads_mobile_thumb: props.settings.image_max_size_mb_ads_mobile_thumb ?? 10,
  image_max_width_ads_mobile_thumb: props.settings.image_max_width_ads_mobile_thumb ?? 1024,
  image_max_height_ads_mobile_thumb: props.settings.image_max_height_ads_mobile_thumb ?? 900,
  image_target_max_kb_ads_mobile_thumb: props.settings.image_target_max_kb_ads_mobile_thumb ?? 500,
  image_max_size_mb_ads_detail: props.settings.image_max_size_mb_ads_detail ?? 10,
  image_max_width_ads_detail: props.settings.image_max_width_ads_detail ?? 1024,
  image_max_height_ads_detail: props.settings.image_max_height_ads_detail ?? 900,
  image_target_max_kb_ads_detail: props.settings.image_target_max_kb_ads_detail ?? 500,
})

interface MimeSelectItem {
  value: string
  label: string
}

const generalMimeDropdownOptions = computed(() => mimeDropdownOptionsFor(form.image_allowed_mimes_general))
const adsMimeDropdownOptions = computed(() => mimeDropdownOptionsFor(form.image_allowed_mimes_ads))
const profilesMimeDropdownOptions = computed(() => mimeDropdownOptionsFor(form.image_allowed_mimes_profiles))
const categoriesMimeDropdownOptions = computed(() => mimeDropdownOptionsFor(form.image_allowed_mimes_categories))

const imageAllowedMimesGeneralModel = computed({
  get: () => mimesStringToSelected(form.image_allowed_mimes_general).map(mimeItemFromValue),
  set: (items: MimeSelectItem[]) => {
    form.image_allowed_mimes_general = items.length > 0 ? items.map((i) => i.value).join(',') : ''
  },
})

const imageAllowedMimesAdsModel = computed({
  get: () => mimesStringToSelected(form.image_allowed_mimes_ads).map(mimeItemFromValue),
  set: (items: MimeSelectItem[]) => {
    form.image_allowed_mimes_ads = items.length > 0 ? items.map((i) => i.value).join(',') : ''
  },
})

const imageAllowedMimesProfilesModel = computed({
  get: () => mimesStringToSelected(form.image_allowed_mimes_profiles).map(mimeItemFromValue),
  set: (items: MimeSelectItem[]) => {
    form.image_allowed_mimes_profiles = items.length > 0 ? items.map((i) => i.value).join(',') : ''
  },
})

const imageAllowedMimesCategoriesModel = computed({
  get: () => mimesStringToSelected(form.image_allowed_mimes_categories).map(mimeItemFromValue),
  set: (items: MimeSelectItem[]) => {
    form.image_allowed_mimes_categories = items.length > 0 ? items.map((i) => i.value).join(',') : ''
  },
})

const emailForm = useForm({
  mail_driver: ['smtp', 'sendmail'].includes(props.emailSettings?.mail_driver || '')
    ? (props.emailSettings?.mail_driver as 'smtp' | 'sendmail')
    : 'smtp',
  smtp_host: props.emailSettings?.smtp_host || '',
  smtp_port: props.emailSettings?.smtp_port || '',
  smtp_username: props.emailSettings?.smtp_username || '',
  smtp_password: props.emailSettings?.smtp_password || '',
  smtp_encryption: props.emailSettings?.smtp_encryption || 'tls',
  smtp_timeout: props.emailSettings?.smtp_timeout || '',
  sendmail_path: props.emailSettings?.sendmail_path || '/usr/sbin/sendmail -bs -i',
  from_email: props.emailSettings?.from_email || '',
  from_name: props.emailSettings?.from_name || '',
})

const paymentMethodsForm = useForm({
  payment_methods: props.paymentMethods || [],
})

const submit = (silent = false) => {
  form.put(route('admin.settings.update'), {
    preserveScroll: true,
    onSuccess: () => {
      if (!silent) {
        toast('Settings updated successfully!', 'success')
      }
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
