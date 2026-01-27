<template>
  <AdminLayout>
    <Head :title="`Edit Subscription - ${subscription.title}`" />
    
    <div class="space-y-6">
      <!-- Breadcrumb -->
      <nav class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.subscriptions.index')" class="hover:text-gray-700 dark:hover:text-gray-300">
          Subscriptions
        </Link>
        <span>/</span>
        <Link :href="route('admin.subscriptions.show', { subscription: subscription.id })" class="hover:text-gray-700 dark:hover:text-gray-300">
          {{ subscription.title }}
        </Link>
        <span>/</span>
        <span class="text-gray-700 dark:text-gray-300">Edit</span>
      </nav>

      <!-- Header -->
      <div>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Edit Subscription</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
          Update subscription information
        </p>
      </div>

      <!-- Form -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
        <form @submit.prevent="submit" class="space-y-6">
          <!-- Title -->
          <div>
            <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Title *
            </label>
            <input
              id="title"
              v-model="form.title"
              type="text"
              required
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
              placeholder="e.g., Premium Plan"
            />
            <p v-if="form.errors.title" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ form.errors.title }}
            </p>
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
              class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
              placeholder="Describe the subscription package..."
            />
            <p v-if="form.errors.description" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ form.errors.description }}
            </p>
          </div>

          <!-- Duration -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label for="duration_type" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Duration Type *
              </label>
              <select
                id="duration_type"
                v-model="form.duration_type"
                required
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
              >
                <option value="month">Month</option>
                <option value="year">Year</option>
                <option value="day">Day</option>
                <option value="week">Week</option>
              </select>
              <p v-if="form.errors.duration_type" class="mt-1 text-sm text-red-600 dark:text-red-400">
                {{ form.errors.duration_type }}
              </p>
            </div>
            <div>
              <label for="duration_value" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Duration Value *
              </label>
              <input
                id="duration_value"
                v-model.number="form.duration_value"
                type="number"
                min="1"
                required
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                placeholder="1"
              />
              <p v-if="form.errors.duration_value" class="mt-1 text-sm text-red-600 dark:text-red-400">
                {{ form.errors.duration_value }}
              </p>
            </div>
          </div>

          <!-- Price -->
          <div>
            <label for="price" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Price *
            </label>
            <input
              id="price"
              v-model.number="form.price"
              type="number"
              step="0.01"
              min="0"
              required
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
              placeholder="0.00"
            />
            <p v-if="form.errors.price" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ form.errors.price }}
            </p>
          </div>

          <!-- Status -->
          <div>
            <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Status *
            </label>
            <select
              id="status"
              v-model="form.status"
              required
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
            >
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
            <p v-if="form.errors.status" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ form.errors.status }}
            </p>
          </div>

          <!-- Features Section -->
          <div>
            <div class="flex items-center justify-between mb-4">
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Features
              </label>
              <button
                type="button"
                @click="addFeature"
                class="px-3 py-1.5 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 dark:bg-brand-600 dark:hover:bg-brand-700"
              >
                + Add Feature
              </button>
            </div>

            <div v-if="form.features.length === 0" class="text-sm text-gray-500 dark:text-gray-400 mb-4">
              No features added. Click "Add Feature" to add features to this subscription.
            </div>

            <div v-for="(feature, index) in form.features" :key="index" class="mb-4 p-4 border border-gray-200 dark:border-gray-700 rounded-lg bg-gray-50 dark:bg-gray-800/50">
              <div class="flex items-start justify-between mb-3">
                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Feature {{ index + 1 }}</span>
                <button
                  type="button"
                  @click="removeFeature(index)"
                  class="text-red-600 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300"
                >
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                  </svg>
                </button>
              </div>

              <div class="space-y-3">
                <div>
                  <label :for="`feature_title_${index}`" class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">
                    Title *
                  </label>
                  <input
                    :id="`feature_title_${index}`"
                    v-model="feature.title"
                    type="text"
                    required
                    class="w-full h-10 rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                    placeholder="e.g., Unlimited Ads"
                  />
                  <p v-if="form.errors[`features.${index}.title`]" class="mt-1 text-xs text-red-600 dark:text-red-400">
                    {{ form.errors[`features.${index}.title`] }}
                  </p>
                </div>

                <div>
                  <label :for="`feature_fav_ico_${index}`" class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">
                    SVG Icon Code (optional)
                  </label>
                  <div class="space-y-2">
                    <textarea
                      :id="`feature_fav_ico_${index}`"
                      v-model="feature.fav_ico"
                      rows="4"
                      class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-xs font-mono text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                      placeholder='<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="..."/></svg>'
                    />
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                      Paste your SVG icon code here
                    </p>
                    <div v-if="feature.fav_ico" class="mt-2 p-2 border border-gray-200 dark:border-gray-700 rounded bg-white dark:bg-gray-800">
                      <p class="text-xs text-gray-600 dark:text-gray-400 mb-1">Preview:</p>
                      <div class="flex items-center justify-center w-12 h-12 border border-gray-300 dark:border-gray-600 rounded bg-gray-50 dark:bg-gray-900" v-html="feature.fav_ico"></div>
                    </div>
                  </div>
                  <p v-if="form.errors[`features.${index}.fav_ico`]" class="mt-1 text-xs text-red-600 dark:text-red-400">
                    {{ form.errors[`features.${index}.fav_ico`] }}
                  </p>
                </div>

                <div>
                  <label :for="`feature_sort_order_${index}`" class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">
                    Sort Order
                  </label>
                  <input
                    :id="`feature_sort_order_${index}`"
                    v-model.number="feature.sort_order"
                    type="number"
                    min="0"
                    class="w-full h-10 rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                    placeholder="0"
                  />
                  <p v-if="form.errors[`features.${index}.sort_order`]" class="mt-1 text-xs text-red-600 dark:text-red-400">
                    {{ form.errors[`features.${index}.sort_order`] }}
                  </p>
                </div>
              </div>
            </div>

            <p v-if="form.errors.features" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ form.errors.features }}
            </p>
          </div>

          <!-- Error Messages -->
          <div v-if="Object.keys(form.errors).length > 0" class="rounded-lg bg-red-50 border border-red-200 p-4 dark:bg-red-900/20 dark:border-red-800">
            <p class="text-sm text-red-800 dark:text-red-200 font-medium mb-2">Please fix the errors:</p>
            <ul class="text-sm text-red-700 dark:text-red-300 list-disc list-inside">
              <li v-for="(error, field) in form.errors" :key="field">{{ error }}</li>
            </ul>
          </div>

          <!-- Actions -->
          <div class="flex justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
            <Link
              :href="route('admin.subscriptions.show', { subscription: subscription.id })"
              class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-600"
            >
              Cancel
            </Link>
            <button
              type="submit"
              :disabled="form.processing"
              class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 disabled:opacity-50 dark:bg-brand-600 dark:hover:bg-brand-700"
            >
              <span v-if="form.processing" class="flex items-center">
                <svg class="animate-spin -ml-1 mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Updating...
              </span>
              <span v-else>Update Subscription</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3'
import { ref } from 'vue'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'

const { route } = useRoute()

interface Feature {
  id?: number
  title: string
  fav_ico: string | null
  sort_order: number
}

interface Subscription {
  id: number
  title: string
  description: string | null
  duration_type: string
  duration_value: number
  price: number | string
  status: string
  features?: Feature[]
}

interface Props {
  subscription: Subscription
}

const props = defineProps<Props>()

const form = useForm({
  title: props.subscription.title || '',
  description: props.subscription.description || '',
  duration_type: props.subscription.duration_type || 'month',
  duration_value: props.subscription.duration_value || 1,
  price: Number(props.subscription.price) || 0,
  status: props.subscription.status || 'active',
  features: (props.subscription.features || []).map((f: Feature) => ({
    title: f.title || '',
    fav_ico: f.fav_ico || null,
    sort_order: f.sort_order ?? 0,
  })) as Feature[],
})

const addFeature = () => {
  form.features.push({
    title: '',
    fav_ico: null,
    sort_order: form.features.length,
  })
}

const removeFeature = (index: number) => {
  form.features.splice(index, 1)
  // Update sort_order for remaining features
  form.features.forEach((feature, idx) => {
    feature.sort_order = idx
  })
}

const submit = () => {
  form.put(route('admin.subscriptions.update', { subscription: props.subscription.id }), {
    onSuccess: () => {
      // Success handled by Inertia redirect
    },
  })
}
</script>
