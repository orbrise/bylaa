<template>
  <AdminLayout>
    <Head title="Category Order" />

    <div class="space-y-6">
      <!-- Breadcrumb -->
      <nav class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.categories.index')" class="hover:text-gray-700 dark:hover:text-gray-300">
          Categories
        </Link>
        <span>/</span>
        <span class="text-gray-700 dark:text-gray-300">Category Order</span>
      </nav>

      <!-- Header -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Category Order</h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Drag and drop to set the display order of main categories (top-level only).
          </p>
        </div>
        <div class="flex items-center gap-2">
          <Link
            :href="route('admin.categories.index')"
            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
          >
            Back to Categories
          </Link>
          <button
            type="button"
            :disabled="saving"
            @click="saveOrder"
            class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 dark:bg-brand-600 dark:hover:bg-brand-700 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            {{ saving ? 'Saving…' : 'Save Order' }}
          </button>
        </div>
      </div>

      <!-- Success message -->
      <div
        v-if="flashSuccess"
        class="rounded-lg border border-success-200 bg-success-50 p-4 text-sm text-success-800 dark:border-success-800 dark:bg-success-900/20 dark:text-success-300"
      >
        {{ flashSuccess }}
      </div>

      <!-- Draggable list -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-800">
          <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90">Main categories</h2>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Drag rows up or down to change order, then click "Save Order".
          </p>
        </div>
        <div class="p-4">
          <draggable
            v-model="orderedCategories"
            item-key="id"
            handle=".drag-handle"
            :animation="200"
            ghost-class="category-order-ghost"
            chosen-class="category-order-chosen"
            drag-class="category-order-drag"
            class="space-y-2"
          >
            <template #item="{ element: category }">
              <div
                class="flex items-center gap-3 rounded-lg border border-gray-200 bg-white p-3 dark:border-gray-700 dark:bg-gray-800/50"
              >
                <span
                  class="drag-handle flex cursor-grab touch-none select-none items-center justify-center rounded px-2 py-1 text-gray-400 hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-700 dark:hover:text-gray-300 active:cursor-grabbing"
                  title="Drag to reorder"
                >
                  ::
                </span>
                <span class="text-sm font-medium text-gray-800 dark:text-white/90">{{ category.name }}</span>
              </div>
            </template>
          </draggable>
          <p v-if="orderedCategories.length === 0" class="py-8 text-center text-gray-500 dark:text-gray-400">
            No main categories. Add categories from the Categories list.
          </p>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'
import { Head, Link, router, usePage } from '@inertiajs/vue3'
import draggable from 'vuedraggable'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'
import { useSweetAlert } from '@/composables/useSweetAlert'

const { route } = useRoute()
const page = usePage()
const { toast } = useSweetAlert()

interface Category {
  id: number
  name: string
  slug: string
  sort_order: number
  is_active: boolean
  thumb_image?: string
  icon?: string
}

interface Props {
  categories: Category[]
}

const props = defineProps<Props>()

const saving = ref(false)
const orderedCategories = ref<Category[]>([...props.categories])

const flashSuccess = computed(() => ((page.props.flash as { success?: string } | undefined)?.success ?? '') || '')

function getImageUrl(path: string) {
  if (!path) return ''
  if (path.startsWith('http')) return path
  return `/storage/${path}`
}

function isImageUrl(icon: string) {
  if (!icon) return false
  return icon.startsWith('http') || icon.startsWith('/storage/') || icon.startsWith('/')
}

function saveOrder() {
  const order = orderedCategories.value.map((c) => c.id)
  saving.value = true
  router.post(route('admin.categories.order.update'), { order }, {
    preserveScroll: true,
    onSuccess: () => {
      toast('Category order updated successfully.', 'success')
    },
    onError: () => {
      toast('Failed to save order. Please try again.', 'error')
    },
    onFinish: () => {
      saving.value = false
    },
  })
}
</script>

<style scoped>
.category-order-ghost {
  opacity: 0.5;
}
.category-order-chosen {
  background-color: rgb(249 250 251);
}
.dark .category-order-chosen {
  background-color: rgb(31 41 55 / 0.8);
}
.category-order-drag {
  box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
}
</style>
