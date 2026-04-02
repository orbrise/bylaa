<template>
  <AdminLayout>
    <Head title="Blog menu" />

    <div class="space-y-6">
      <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Blog menu</h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Manage horizontal blog menu links: title, URL path, and sort order.
          </p>
        </div>
      </div>

      <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800/50">
        <h2 class="mb-4 text-base font-semibold text-gray-800 dark:text-white/90">Edit items</h2>
        <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
          <table class="min-w-full divide-y divide-gray-200 text-sm dark:divide-gray-700">
            <thead class="bg-gray-50 dark:bg-gray-800/80">
              <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-400">
                  Blog title
                </th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-400">
                  Blog link
                </th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-400">
                  Sort
                </th>
                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-400">
                  Actions
                </th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-900/30">
              <tr v-for="row in editableRows" :key="row.id" class="hover:bg-gray-50/80 dark:hover:bg-white/5">
                <td class="px-4 py-3">
                  <input
                    v-model="row.title"
                    type="text"
                    class="h-9 w-full min-w-[10rem] rounded-lg border border-gray-300 bg-white px-2 text-sm text-slate-900 shadow-sm focus:border-gray-400 focus:outline-none focus:ring-1 focus:ring-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white"
                  />
                </td>
                <td class="px-4 py-3">
                  <input
                    v-model="row.link"
                    type="text"
                    class="h-9 w-full min-w-[12rem] rounded-lg border border-gray-300 bg-white px-2 text-sm text-slate-900 shadow-sm focus:border-gray-400 focus:outline-none focus:ring-1 focus:ring-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white"
                  />
                </td>
                <td class="whitespace-nowrap px-4 py-3">
                  <input
                    v-model.number="row.sort_order"
                    type="number"
                    min="0"
                    class="h-9 w-16 rounded-lg border border-gray-300 bg-white px-2 text-sm text-slate-900 shadow-sm focus:border-gray-400 focus:outline-none focus:ring-1 focus:ring-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white"
                  />
                </td>
                <td class="whitespace-nowrap px-4 py-3 text-right">
                  <div class="flex flex-wrap items-center justify-end gap-2">
                    <button
                      type="button"
                      :disabled="row.saving"
                      class="inline-flex h-9 min-w-[5rem] items-center justify-center rounded-lg border border-gray-300 bg-[#00A651] px-3 text-xs font-medium text-white shadow-sm transition-colors hover:bg-[#008f47] focus:border-gray-400 focus:outline-none focus:ring-1 focus:ring-gray-300 disabled:opacity-50 dark:border-gray-600"
                      @click="updateInline(row)"
                    >
                      {{ row.saving ? '...' : 'Update' }}
                    </button>
                    <button
                      type="button"
                      :disabled="row.deleting"
                      class="inline-flex h-9 min-w-[5rem] items-center justify-center rounded-lg border border-gray-300 bg-[#E50012] px-3 text-xs font-medium text-white shadow-sm transition-colors hover:bg-[#cc0010] focus:border-gray-400 focus:outline-none focus:ring-1 focus:ring-gray-300 disabled:opacity-50 dark:border-gray-600"
                      @click="deleteInline(row)"
                    >
                      {{ row.deleting ? '...' : 'Delete' }}
                    </button>
                  </div>
                </td>
              </tr>

              <tr class="bg-gray-50/60 dark:bg-gray-800/30">
                <td class="px-4 py-3">
                  <input
                    v-model="createRow.title"
                    type="text"
                    placeholder="New blog title"
                    class="h-9 w-full min-w-[10rem] rounded-lg border border-gray-300 bg-white px-2 text-sm text-slate-900 shadow-sm focus:border-gray-400 focus:outline-none focus:ring-1 focus:ring-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white"
                  />
                </td>
                <td class="px-4 py-3">
                  <input
                    v-model="createRow.link"
                    type="text"
                    placeholder="/new-link"
                    class="h-9 w-full min-w-[12rem] rounded-lg border border-gray-300 bg-white px-2 text-sm text-slate-900 shadow-sm focus:border-gray-400 focus:outline-none focus:ring-1 focus:ring-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white"
                  />
                </td>
                <td class="px-4 py-3">
                  <input
                    v-model.number="createRow.sort_order"
                    type="number"
                    min="0"
                    class="h-9 w-16 rounded-lg border border-gray-300 bg-white px-2 text-sm text-slate-900 shadow-sm focus:border-gray-400 focus:outline-none focus:ring-1 focus:ring-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white"
                  />
                </td>
                <td class="px-4 py-3 text-right">
                  <button
                    type="button"
                    :disabled="createInlineProcessing"
                    class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-gray-300 bg-[#00A651] text-base font-semibold leading-none text-white shadow-sm transition-colors hover:bg-[#008f47] focus:border-gray-400 focus:outline-none focus:ring-1 focus:ring-gray-300 disabled:opacity-50 dark:border-gray-600"
                    title="Add menu item"
                    aria-label="Add menu item"
                    @click="createInline"
                  >
                    {{ createInlineProcessing ? '…' : '+' }}
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { ref, watch, onMounted } from 'vue'
import { Head, router, usePage } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'
import { useSweetAlert } from '@/composables/useSweetAlert'

const { route } = useRoute()
const page = usePage()
const { handleFlashMessages, success: sweetSuccess, error: sweetError, confirm } = useSweetAlert()

interface Item {
  id: number
  title: string
  link: string
  sort_order: number
}

interface EditableItem extends Item {
  saving?: boolean
  deleting?: boolean
}

const props = defineProps<{
  items: Item[]
}>()

const editableRows = ref<EditableItem[]>([])
const createInlineProcessing = ref(false)
const createRow = ref({
  title: '',
  link: '',
  sort_order: 0,
})

watch(
  () => props.items,
  (rows) => {
    editableRows.value = rows.map((r) => ({ ...r, saving: false, deleting: false }))
  },
  { immediate: true },
)

const updateInline = (row: EditableItem) => {
  if (!row.title.trim() || !row.link.trim()) {
    sweetError('Please enter both blog title and blog link before updating.', 'Missing fields')
    return
  }
  row.saving = true
  router.put(
    route('admin.blog-menu.update', { blog_menu_item: row.id }),
    {
      title: row.title.trim(),
      link: row.link.trim(),
      sort_order: row.sort_order ?? 0,
    },
    {
      preserveScroll: true,
      onSuccess: () => {
        sweetSuccess('Blog menu item updated successfully.', 'Updated')
      },
      onError: () => {
        sweetError('Could not update this item. Please check fields and try again.', 'Update failed')
      },
      onFinish: () => {
        row.saving = false
      },
    },
  )
}

const deleteInline = async (row: EditableItem) => {
  const { isConfirmed } = await confirm(`Delete "${row.title}"?`, 'Confirm delete')
  if (!isConfirmed) return
  row.deleting = true
  router.delete(route('admin.blog-menu.destroy', { blog_menu_item: row.id }), {
    preserveScroll: true,
    onSuccess: () => {
      sweetSuccess('Blog menu item deleted successfully.', 'Deleted')
    },
    onError: () => {
      sweetError('Could not delete this item. Please try again.', 'Delete failed')
    },
    onFinish: () => {
      row.deleting = false
    },
  })
}

const createInline = () => {
  if (!createRow.value.title.trim() || !createRow.value.link.trim()) {
    sweetError('Please enter blog title and blog link to add a menu item.', 'Add item')
    return
  }
  createInlineProcessing.value = true
  router.post(
    route('admin.blog-menu.store'),
    {
      title: createRow.value.title.trim(),
      link: createRow.value.link.trim(),
      sort_order: createRow.value.sort_order ?? 0,
    },
    {
      preserveScroll: true,
      onSuccess: () => {
        sweetSuccess('Your new blog menu link has been added.', 'Added')
        createRow.value = { title: '', link: '', sort_order: 0 }
      },
      onError: () => {
        sweetError('Could not add new blog menu link. Please check fields and try again.', 'Create failed')
      },
      onFinish: () => {
        createInlineProcessing.value = false
      },
    },
  )
}

onMounted(() => {
  const flash = page.props.flash as { success?: string; error?: string } | undefined
  if (flash && (flash.success || flash.error)) {
    handleFlashMessages({
      success: flash.success,
      error: flash.error,
    })
  }
})
</script>
