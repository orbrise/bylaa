<template>
  <AdminLayout>
    <Head :title="`Edit ${package.title} - Packages`" />
    
    <div class="space-y-6">
      <!-- Breadcrumb -->
      <nav class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.packages.index')" class="hover:text-gray-700 dark:hover:text-gray-300">
          Packages
        </Link>
        <span>/</span>
        <span class="text-gray-700 dark:text-gray-300">Edit</span>
      </nav>

      <!-- Header -->
      <div>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Edit Package</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
          Update package information
        </p>
      </div>

      <!-- Form -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
        <form @submit.prevent="submit" class="space-y-6">
          <!-- Package Type (Read-only) -->
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Package Type
            </label>
            <div class="px-4 py-2 bg-gray-100 dark:bg-gray-800 rounded-lg">
              <span :class="[
                'px-2 py-1 text-xs font-medium rounded',
                form.type === 0 
                  ? 'bg-blue-100 text-blue-700 dark:bg-blue-500/20 dark:text-blue-400'
                  : form.type === 2
                  ? 'bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-400'
                  : 'bg-purple-100 text-purple-700 dark:bg-purple-500/20 dark:text-purple-400'
              ]">
                {{ form.type === 0 ? 'Simple Package' : form.type === 2 ? 'Boost Package' : 'Promotion Package' }}
              </span>
            </div>
          </div>

          <!-- Basic Information -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Title *
              </label>
              <input
                id="title"
                v-model="form.title"
                type="text"
                required
                @input="generateSlug"
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                placeholder="e.g., Top Advertisement Package"
              />
              <p v-if="errors.title" class="mt-1 text-sm text-red-600 dark:text-red-400">
                {{ errors.title }}
              </p>
            </div>
            <div>
              <label for="slug" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Slug *
              </label>
              <input
                id="slug"
                v-model="form.slug"
                type="text"
                required
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                placeholder="e.g., top-ad-package"
              />
              <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">URL-friendly identifier (auto-generated from title)</p>
              <p v-if="errors.slug" class="mt-1 text-sm text-red-600 dark:text-red-400">
                {{ errors.slug }}
              </p>
            </div>
          </div>

          <!-- Icon (SVG) -->
          <div>
            <label for="icon" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Icon (SVG Code)
            </label>
            <textarea
              id="icon"
              v-model="form.icon"
              rows="4"
              class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400 font-mono"
              placeholder='<svg>...</svg>'
            />
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
              Paste SVG code here. This icon will be displayed in the package card.
            </p>
            <p v-if="errors.icon" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ errors.icon }}
            </p>
            <!-- Icon Preview -->
            <div v-if="form.icon" class="mt-3 p-3 bg-gray-50 dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700">
              <p class="text-xs text-gray-600 dark:text-gray-400 mb-2">Preview:</p>
              <div class="flex items-center justify-center w-[100px] h-[100px] bg-black dark:bg-gray-900 rounded border border-gray-200 dark:border-gray-700 overflow-hidden" v-html="form.icon"></div>
            </div>
          </div>

          <!-- Short Description -->
          <div>
            <label for="short_description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Short Description
            </label>
            <textarea
              id="short_description"
              v-model="form.short_description"
              rows="2"
              class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
              placeholder="Brief description of the package"
            />
            <p v-if="errors.short_description" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ errors.short_description }}
            </p>
          </div>

          <!-- Simple Package Fields -->
          <div v-if="form.type === 0" class="space-y-4 border-t border-gray-200 dark:border-gray-700 pt-4">
            <h3 class="text-lg font-medium text-gray-800 dark:text-white">Simple Package Details</h3>
            
            <!-- Package Options -->
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Package Options (Duration & Price) *
              </label>
              <div class="space-y-3">
                <div
                  v-for="(option, index) in form.options"
                  :key="index"
                  class="flex items-start gap-4 p-4 border border-gray-200 dark:border-gray-700 rounded-lg"
                >
                  <div class="flex-1 grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                      <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Duration Value *</label>
                      <input
                        v-model.number="option.duration_value"
                        type="number"
                        min="1"
                        required
                        class="w-full h-10 rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                        placeholder="1"
                      />
                    </div>
                    <div>
                      <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Duration Type *</label>
                      <select
                        v-model="option.duration_type"
                        required
                        class="w-full h-10 rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
                      >
                        <option value="">Select...</option>
                        <option value="day">Day(s)</option>
                        <option value="week">Week(s)</option>
                        <option value="month">Month(s)</option>
                        <option value="year">Year(s)</option>
                      </select>
                    </div>
                    <div>
                      <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Price *</label>
                      <input
                        v-model.number="option.price"
                        type="number"
                        step="0.01"
                        min="0"
                        required
                        class="w-full h-10 rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                        placeholder="0.00"
                      />
                    </div>
                    <div>
                      <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Currency *</label>
                      <select
                        v-model="option.currency"
                        required
                        class="w-full h-10 rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
                      >
                        <option v-for="currency in currencies" :key="currency.code" :value="currency.code">
                          {{ currency.code }}
                        </option>
                      </select>
                    </div>
                  </div>
                  <button
                    type="button"
                    @click="removeOption(index)"
                    class="mt-6 px-3 py-1 text-sm text-red-600 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300"
                  >
                    Remove
                  </button>
                </div>
              </div>
              <button
                type="button"
                @click="addOption"
                class="mt-3 px-4 py-2 text-sm font-medium text-brand-600 hover:text-brand-700 dark:text-brand-400 dark:hover:text-brand-300 border border-brand-300 dark:border-brand-600 rounded-lg"
              >
                + Add Option
              </button>
              <p v-if="errors.options" class="mt-2 text-sm text-red-600 dark:text-red-400">
                {{ errors.options }}
              </p>
            </div>

            <!-- Country -->
            <div>
              <label for="country_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Country
              </label>
              <select
                id="country_id"
                v-model.number="form.country_id"
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
              >
                <option :value="null">Select Country (Optional)</option>
                <option v-for="country in countries" :key="country.id" :value="country.id">
                  {{ country.name }}
                </option>
              </select>
              <p v-if="errors.country_id" class="mt-1 text-sm text-red-600 dark:text-red-400">
                {{ errors.country_id }}
              </p>
            </div>
          </div>

          <!-- Boost Package Fields -->
          <div v-if="form.type === 2" class="space-y-4 border-t border-gray-200 dark:border-gray-700 pt-4">
            <h3 class="text-lg font-medium text-gray-800 dark:text-white">Boost Package Details</h3>

            <!-- Where to show ad (admin selects 1 or more) -->
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Where to show ad (select one or more)
              </label>
              <div class="flex flex-wrap gap-4">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                  <input type="checkbox" :checked="form.boost_options.includes('city')" class="rounded border-gray-300"
                    @change="toggleBoostOption('city')" />
                  <span class="text-sm text-gray-700 dark:text-gray-300">City only</span>
                </label>
                <label class="inline-flex items-center gap-2 cursor-pointer">
                  <input type="checkbox" :checked="form.boost_options.includes('nationwide')" class="rounded border-gray-300"
                    @change="toggleBoostOption('nationwide')" />
                  <span class="text-sm text-gray-700 dark:text-gray-300">Nationwide</span>
                </label>
                <label class="inline-flex items-center gap-2 cursor-pointer">
                  <input type="checkbox" :checked="form.boost_options.includes('category')" class="rounded border-gray-300"
                    @change="toggleBoostOption('category')" />
                  <span class="text-sm text-gray-700 dark:text-gray-300">Category only</span>
                </label>
              </div>
              <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Stored at purchase; user does not see this.</p>
            </div>

            <!-- Price and Currency -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="boost_price" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Price *
              </label>
              <input
                  id="boost_price"
                v-model.number="form.price"
                type="number"
                step="0.01"
                min="0"
                required
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                placeholder="0.00"
              />
                <p v-if="errors.price" class="mt-1 text-sm text-red-600 dark:text-red-400">
                  {{ errors.price }}
              </p>
            </div>
            <div>
                <label for="boost_currency" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Currency *
              </label>
              <select
                  id="boost_currency"
                v-model="form.currency"
                required
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
              >
                  <option v-for="currency in currencies" :key="currency.code" :value="currency.code">
                    {{ currency.code }}
                  </option>
              </select>
                <p v-if="errors.currency" class="mt-1 text-sm text-red-600 dark:text-red-400">
                  {{ errors.currency }}
              </p>
              </div>
            </div>
          </div>

          <!-- Promotion Package Fields -->
          <div v-if="form.type === 1" class="space-y-4 border-t border-gray-200 dark:border-gray-700 pt-4">
            <h3 class="text-lg font-medium text-gray-800 dark:text-white">Promotion Package Details</h3>
            
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Select Simple Packages *
              </label>
              <div class="space-y-3">
                <div
                  v-for="(simplePackage, index) in form.simple_packages"
                  :key="index"
                  class="flex items-start gap-4 p-4 border border-gray-200 dark:border-gray-700 rounded-lg"
                >
                  <div class="flex-1 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                      <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Simple Package *</label>
                      <select
                        v-model.number="simplePackage.id"
                required
                        @change="simplePackage.package_option_id = null"
                        class="w-full h-10 rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
                      >
                        <option :value="null">Select Package</option>
                        <option v-for="pkg in simplePackages" :key="pkg.id" :value="pkg.id">
                          {{ pkg.title }}
                        </option>
                      </select>
            </div>
            <div>
                      <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Select Option *</label>
                      <select
                        v-model.number="simplePackage.package_option_id"
                required
                        :disabled="!simplePackage.id"
                        class="w-full h-10 rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400 disabled:opacity-50 disabled:cursor-not-allowed"
                      >
                        <option :value="null">Select Option</option>
                        <option 
                          v-for="option in getPackageOptions(simplePackage.id)" 
                          :key="option.id" 
                          :value="option.id"
                        >
                          {{ option.formatted_duration }} - {{ option.formatted_price }}
                        </option>
                      </select>
                    </div>
                  </div>
                  <button
                    type="button"
                    @click="removeSimplePackage(index)"
                    class="mt-6 px-3 py-1 text-sm text-red-600 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300"
                  >
                    Remove
                  </button>
                </div>
            </div>
              <button
                type="button"
                @click="addSimplePackage"
                class="mt-3 px-4 py-2 text-sm font-medium text-brand-600 hover:text-brand-700 dark:text-brand-400 dark:hover:text-brand-300 border border-brand-300 dark:border-brand-600 rounded-lg"
              >
                + Add Simple Package
              </button>
              <p v-if="errors.simple_packages" class="mt-2 text-sm text-red-600 dark:text-red-400">
                {{ errors.simple_packages }}
              </p>
          </div>

            <!-- Price Input for Promotion Package -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label for="price" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                  Package Price *
                </label>
                <div class="relative">
                <input
                    id="price"
                    v-model.number="form.price"
                  type="number"
                    step="0.01"
                  min="0"
                    required
                    class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 pr-16 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                    placeholder="0.00"
                  />
                  <span class="absolute right-4 top-1/2 -translate-y-1/2 text-sm text-gray-500 dark:text-gray-400">
                    {{ form.currency || 'PKR' }}
                  </span>
                </div>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                  Discounted price for this promotion package. Leave empty to use sum of simple packages.
                </p>
                <p v-if="errors.price" class="mt-1 text-sm text-red-600 dark:text-red-400">
                  {{ errors.price }}
                </p>
              </div>
              <div>
                <label for="currency" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                  Currency
                </label>
                <select
                  id="currency"
                  v-model="form.currency"
                  class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
                >
                  <option v-for="currency in currencies" :key="currency.code" :value="currency.code">
                    {{ currency.code }}
                  </option>
                </select>
                <p v-if="errors.currency" class="mt-1 text-sm text-red-600 dark:text-red-400">
                  {{ errors.currency }}
                </p>
              </div>
            </div>

            <!-- Calculated Total Display -->
            <div v-if="calculatedTotal > 0" class="rounded-lg bg-gray-50 dark:bg-gray-800/50 p-4">
              <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Total of Selected Simple Packages:</span>
                <span class="text-lg font-bold text-gray-900 dark:text-white/90">
                  {{ formatPrice(calculatedTotal) }} {{ form.currency || 'PKR' }}
                </span>
              </div>
              <div v-if="form.price && form.price < calculatedTotal" class="mt-2 flex items-center justify-between">
                <span class="text-sm text-green-600 dark:text-green-400">Discount Applied:</span>
                <span class="text-sm font-medium text-green-600 dark:text-green-400">
                  Save {{ formatPrice(calculatedTotal - form.price) }} {{ form.currency || 'PKR' }}
                </span>
              </div>
            </div>
          </div>

          <!-- Ribbon Settings -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4 border-t border-gray-200 dark:border-gray-700 pt-4">
              <div>
              <label class="flex items-center cursor-pointer">
                <input
                  id="is_ribbon"
                  v-model="form.is_ribbon"
                  type="checkbox"
                  class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700"
                />
                <span class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                  Show Ribbon
                </span>
              </label>
              </div>
            <div v-if="form.is_ribbon">
              <label for="ribbon_color" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Ribbon Color
              </label>
              <input
                id="ribbon_color"
                v-model="form.ribbon_color"
                type="color"
                class="w-full h-11 rounded-lg border border-gray-300 bg-white cursor-pointer focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:focus:border-brand-400"
              />
            </div>
          </div>

          <!-- Description -->
          <div>
            <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Description
            </label>
            <textarea
              id="description"
              v-model="form.description"
              rows="4"
              class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
              placeholder="Full description of the package"
            />
            <p v-if="errors.description" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ errors.description }}
            </p>
          </div>

          <!-- Position & Status -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4 border-t border-gray-200 dark:border-gray-700 pt-4">
            <div>
              <label for="sort_order" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Sort Order
              </label>
              <input
                id="sort_order"
                v-model.number="form.sort_order"
                type="number"
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                placeholder="0"
              />
              <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">High number = top, Low number = bottom</p>
              <p v-if="errors.sort_order" class="mt-1 text-sm text-red-600 dark:text-red-400">
                {{ errors.sort_order }}
              </p>
            </div>
            <div>
              <label for="number_of_item_display" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Number of Item Display
              </label>
              <input
                id="number_of_item_display"
                v-model.number="form.number_of_item_display"
                type="number"
                min="0"
                class="w-full md:w-48 h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                placeholder="e.g. 10"
              />
              <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Number of items to display for this package.</p>
              <p v-if="errors.number_of_item_display" class="mt-1 text-sm text-red-600 dark:text-red-400">
                {{ errors.number_of_item_display }}
              </p>
            </div>
            <div class="flex items-end gap-4 flex-wrap">
              <div v-if="form.type === 0" class="flex items-center">
                <input
                  id="is_spotlight"
                  v-model="form.is_spotlight"
                  type="checkbox"
                  class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700"
                />
                <label for="is_spotlight" class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                  Spotlight (show in Spotlight Space)
                </label>
              </div>
              <div class="flex items-center">
                <input
                  id="recommended"
                  v-model="form.recommended"
                  type="checkbox"
                  class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700"
                />
                <label for="recommended" class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                  Recommended
                </label>
              </div>
              <div class="flex items-center">
                <input
                  id="status"
                  v-model="form.status"
                  type="checkbox"
                  :true-value="1"
                  :false-value="0"
                  class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700"
                />
                <label for="status" class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                  Active
                </label>
              </div>
            </div>
          </div>

          <!-- Error Messages -->
          <div v-if="Object.keys(errors).length > 0" class="rounded-lg bg-red-50 border border-red-200 p-4 dark:bg-red-900/20 dark:border-red-800">
            <p class="text-sm text-red-800 dark:text-red-200 font-medium mb-2">Please fix the errors:</p>
            <ul class="text-sm text-red-700 dark:text-red-300 list-disc list-inside">
              <li v-for="(error, field) in errors" :key="field">{{ error }}</li>
            </ul>
          </div>

          <!-- Actions -->
          <div class="flex justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
            <Link
              :href="route('admin.packages.index')"
              class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-600"
            >
              Cancel
            </Link>
            <button
              type="submit"
              :disabled="processing"
              class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 disabled:opacity-50 dark:bg-brand-600 dark:hover:bg-brand-700"
            >
              <span v-if="processing" class="flex items-center">
                <svg class="animate-spin -ml-1 mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Updating...
              </span>
              <span v-else>Update Package</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { ref, reactive, computed, watch } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'
import { useSweetAlert } from '@/composables/useSweetAlert'
import apiService from '@/services/api'

const { route } = useRoute()
const { success: showSuccess, error: showError } = useSweetAlert()

interface Country {
  id: number
  name: string
}

interface PackageOption {
  id: number
  duration_value: number
  duration_type: string
  formatted_duration: string
  price: number
  currency: string
  formatted_price: string
}

interface SimplePackage {
  id: number
  slug: string
  title: string
  options: PackageOption[]
}

interface Package {
  id: number
  type: number // 0: Simple, 1: Promotion, 2: Boost
  slug: string
  title: string
  icon?: string
  short_description?: string
  country_id?: number
  country?: { id: number; name: string }
  is_ribbon: boolean
  ribbon_color?: string
  status: number
  sort_order: number
  recommended: boolean
  description?: string
  options?: Array<{
    id: number
    duration_value: number
    duration_type: string
    price: number
    currency: string
  }>
  simple_packages?: Array<{
    id: number
    package_option_id?: number
  }>
}

interface Currency {
  code: string
  name: string
  symbol: string
}

interface Props {
  package: Package
  countries?: Country[]
  simplePackages?: SimplePackage[]
  currencies?: Currency[]
}

const props = withDefaults(defineProps<Props>(), {
  countries: () => [],
  simplePackages: () => [],
  currencies: () => [],
})

const processing = ref(false)
const errors = ref<Record<string, string>>({})

const form = reactive({
  type: props.package.type,
  slug: props.package.slug,
  title: props.package.title,
  icon: props.package.icon || '',
  short_description: props.package.short_description || '',
  description: props.package.description || '',
  options: (props.package.type === 0 && props.package.options?.length)
    ? props.package.options.map(opt => ({
        id: opt.id,
        duration_value: opt.duration_value || null,
        duration_type: (opt.duration_type || '') as '' | 'day' | 'week' | 'month' | 'year',
        price: opt.price || null,
        currency: opt.currency || 'PKR',
      }))
    : props.package.type === 0
    ? [{
        duration_value: null,
        duration_type: '' as '' | 'day' | 'week' | 'month' | 'year',
        price: null,
        currency: 'PKR',
      }]
    : [] as Array<{
        id?: number
        duration_value: number | null
        duration_type: '' | 'day' | 'week' | 'month' | 'year'
        price: number | null
        currency: string
      }>,
  country_id: props.package.country_id || null,
  simple_packages: props.package.simple_packages?.length 
    ? props.package.simple_packages.map(sp => ({
        id: sp.id,
        package_option_id: sp.package_option_id || null,
      }))
    : [] as Array<{
        id: number | null
        package_option_id: number | null
      }>,
  price: (props.package as any).price || null,
  currency: (props.package as any).currency || 'PKR',
  is_ribbon: props.package.is_ribbon || false,
  ribbon_color: props.package.ribbon_color || '',
  status: props.package.status,
  sort_order: props.package.sort_order || 0,
  recommended: props.package.recommended || false,
  boost_options: Array.isArray((props.package as any).boost_options) && (props.package as any).boost_options.length > 0
    ? (props.package as any).boost_options
    : ['nationwide'],
  items_in_list: (props.package as any).items_in_list ?? null,
  number_of_item_display: (props.package as any).number_of_item_display ?? null,
  is_spotlight: (props.package as any).is_spotlight ?? false,
})

// Calculate total of selected simple packages
const calculatedTotal = computed(() => {
  if (form.type === 1) return 0
  
  let total = 0
  form.simple_packages.forEach(sp => {
    if (sp.id && sp.package_option_id) {
      const pkg = props.simplePackages.find(p => p.id === sp.id)
      if (pkg) {
        const option = pkg.options.find(o => o.id === sp.package_option_id)
        if (option) {
          total += option.price
        }
      }
    }
  })
  return total
})

const formatPrice = (price: number) => {
  return Number(price).toLocaleString('en-US', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  })
}

const addOption = () => {
  form.options.push({
    duration_value: null,
    duration_type: '',
    price: null,
    currency: 'PKR',
  })
}

const removeOption = (index: number) => {
  if (form.options.length > 1) {
    form.options.splice(index, 1)
  }
}

const getPackageOptions = (packageId: number | null): PackageOption[] => {
  if (!packageId) return []
  const pkg = props.simplePackages.find(p => p.id === packageId)
  return pkg?.options || []
}

const addSimplePackage = () => {
  form.simple_packages.push({
    id: null,
    package_option_id: null,
  })
}

const removeSimplePackage = (index: number) => {
  form.simple_packages.splice(index, 1)
}

const toggleBoostOption = (opt: string) => {
  const arr = form.boost_options || []
  const idx = arr.indexOf(opt)
  if (idx >= 0) {
    arr.splice(idx, 1)
  } else {
    arr.push(opt)
  }
  form.boost_options = [...arr]
}

const generateSlug = () => {
  if (form.title) {
    form.slug = form.title
      .toLowerCase()
      .trim()
      .replace(/[^a-z0-9\s-]/g, '')
      .replace(/\s+/g, '-')
      .replace(/-+/g, '-')
      .replace(/(^-|-$)/g, '')
  }
}

// Auto-generate slug when title changes
watch(() => form.title, () => {
  generateSlug()
})

const submit = async () => {
  try {
    processing.value = true
    errors.value = {}

    // Prepare data based on package type
    const data: any = {
      slug: form.slug,
      title: form.title,
      icon: form.icon || null,
      short_description: form.short_description || null,
      description: form.description || null,
      is_ribbon: form.is_ribbon,
      ribbon_color: form.ribbon_color || null,
      status: form.status,
      sort_order: form.sort_order,
      recommended: form.recommended,
      number_of_item_display: form.number_of_item_display != null && form.number_of_item_display > 0 ? form.number_of_item_display : null,
    }

    if (form.type === 0) {
      // Simple package - needs options
      data.options = form.options.map((option) => ({
        duration_value: option.duration_value,
        duration_type: option.duration_type,
        price: option.price,
        currency: option.currency,
      }))
      data.country_id = form.country_id || null
      data.is_spotlight = form.is_spotlight ?? false
    } else if (form.type === 2) {
      // Boost package - direct price, boost_options, items_in_list
      data.price = form.price
      data.currency = form.currency
      data.boost_options = Array.isArray(form.boost_options) && form.boost_options.length > 0
        ? form.boost_options
        : ['nationwide']
      data.items_in_list = form.items_in_list != null && form.items_in_list > 0 ? form.items_in_list : null
    } else {
      // Promotion package
      data.simple_packages = form.simple_packages.map((pkg) => ({
        id: pkg.id,
        package_option_id: pkg.package_option_id,
      }))
      data.price = form.price || null
      data.currency = form.currency || 'PKR'
    }

    await apiService.put(route('admin.packages.update', { package: props.package.id }), data)

    showSuccess('Package updated successfully!')
    router.visit(route('admin.packages.index'))
  } catch (error: any) {
    if (error.response?.status === 422) {
      // Validation errors
      const validationErrors = error.response.data.errors || {}
      errors.value = {}
      Object.keys(validationErrors).forEach((key) => {
        errors.value[key] = Array.isArray(validationErrors[key])
          ? validationErrors[key][0]
          : validationErrors[key]
      })
      const errorMessages = Object.values(errors.value).join(', ')
      showError(errorMessages || 'Failed to update package. Please try again.', 'Validation Error')
    } else {
      showError('Failed to update package. Please try again.', 'Error')
    }
  } finally {
    processing.value = false
  }
}
</script>
