<template>
  <AdminLayout>
    <Head title="Redirect Links" />

    <div class="space-y-6 w-full min-w-0">
      <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.settings.index')" class="hover:text-brand-500">Settings</Link>
        <span>/</span>
        <span class="text-gray-800 dark:text-white/90">Redirect Links</span>
      </div>

      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Redirect Links</h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Add and manage URL redirect rules (link from → link to)
          </p>
        </div>
      </div>

      <!-- Add New Redirect -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
        <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Add New Redirect Link</h2>
        <form @submit.prevent="submitNew" class="space-y-4">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-400 mb-2">Link From (source URL)</label>
              <input
                v-model="form.link_from"
                type="text"
                placeholder="https://example.com/old-page"
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-none focus:ring-1 focus:ring-brand-500/10 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-white/30"
              />
              <p v-if="form.errors.link_from" class="mt-1 text-sm text-red-600 dark:text-red-400">{{ form.errors.link_from }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-400 mb-2">Link To (destination URL)</label>
              <input
                v-model="form.link_to"
                type="text"
                placeholder="https://example.com/new-page"
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-none focus:ring-1 focus:ring-brand-500/10 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-white/30"
              />
              <p v-if="form.errors.link_to" class="mt-1 text-sm text-red-600 dark:text-red-400">{{ form.errors.link_to }}</p>
            </div>
          </div>
          <div class="flex flex-wrap items-center gap-4">
            <label class="flex items-center gap-2 cursor-pointer">
              <input v-model="form.is_direct" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700" />
              <span class="text-sm text-gray-700 dark:text-gray-300">Is Direct Link?</span>
            </label>
            <button
              type="submit"
              :disabled="form.processing"
              class="px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              {{ form.processing ? 'Saving...' : 'Add' }}
            </button>
          </div>
        </form>
      </div>

      <!-- All Links -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 overflow-hidden">
        <div class="p-4 border-b border-gray-200 dark:border-gray-800 flex flex-wrap items-center justify-between gap-4">
          <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90">All Links</h2>
          <select
            v-model="perPage"
            @change="applyPerPage"
            class="h-9 rounded-lg border border-gray-300 bg-white px-3 py-1 text-sm text-gray-800 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
          >
            <option :value="10">10 per page</option>
            <option :value="15">15 per page</option>
            <option :value="20">20 per page</option>
            <option :value="50">50 per page</option>
            <option :value="100">100 per page</option>
          </select>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-800/50">
              <tr>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Link From</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Link To</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Direct</th>
                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
              <tr v-for="link in redirectLinks.data" :key="link.id" class="hover:bg-gray-50 dark:hover:bg-white/5">
                <td class="px-4 py-3">
                  <input
                    v-model="link._editFrom"
                    type="text"
                    class="w-full min-w-[200px] h-9 rounded-lg border border-gray-300 bg-white px-3 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                    placeholder="Link from"
                  />
                </td>
                <td class="px-4 py-3">
                  <input
                    v-model="link._editTo"
                    type="text"
                    class="w-full min-w-[200px] h-9 rounded-lg border border-gray-300 bg-white px-3 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                    placeholder="Link to"
                  />
                </td>
                <td class="px-4 py-3">
                  <label class="flex items-center gap-2 cursor-pointer">
                    <input v-model="link._editDirect" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700" />
                    <span class="text-sm text-gray-600 dark:text-gray-400">Direct</span>
                  </label>
                </td>
                <td class="px-4 py-3 text-right whitespace-nowrap">
                  <button
                    type="button"
                    @click="updateLink(link)"
                    :disabled="link._saving"
                    class="px-3 py-1.5 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 disabled:opacity-50 mr-2"
                  >
                    {{ link._saving ? '...' : 'Update' }}
                  </button>
                  <button
                    type="button"
                    @click="deleteLink(link)"
                    :disabled="link._deleting"
                    class="px-3 py-1.5 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 disabled:opacity-50"
                  >
                    {{ link._deleting ? '...' : 'Delete' }}
                  </button>
                </td>
              </tr>
              <tr v-if="redirectLinks.data.length === 0">
                <td colspan="4" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">No redirect links yet. Add one above.</td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div v-if="redirectLinks.links && redirectLinks.links.length > 3" class="px-4 py-3 border-t border-gray-200 dark:border-gray-800 flex flex-wrap items-center justify-between gap-2">
          <p class="text-sm text-gray-500 dark:text-gray-400">
            Showing {{ redirectLinks.from ?? 0 }} to {{ redirectLinks.to ?? 0 }} of {{ redirectLinks.total ?? 0 }} links
          </p>
          <div class="flex gap-2">
            <Link
              v-for="link in redirectLinks.links"
              :key="link.label"
              :href="link.url || '#'"
              :class="[
                'px-3 py-2 text-sm rounded-lg',
                link.active ? 'bg-brand-500 text-white' : 'bg-white text-gray-700 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700',
                !link.url && 'opacity-50 cursor-not-allowed'
              ]"
              v-html="link.label"
            />
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { ref, watch } from 'vue'
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'
import { useSweetAlert } from '@/composables/useSweetAlert'

const { route } = useRoute()
const page = usePage()
const { toast, confirm } = useSweetAlert()

interface RedirectLinkItem {
  id: number
  link_from: string
  link_to: string
  is_direct: boolean
  _editFrom: string
  _editTo: string
  _editDirect: boolean
  _saving?: boolean
  _deleting?: boolean
}

interface PaginatedLinks {
  data: RedirectLinkItem[]
  links: Array<{ label: string; url: string | null; active: boolean }>
  from: number | null
  to: number | null
  total: number
}

const props = defineProps<{
  redirectLinks: PaginatedLinks
  filters: { per_page?: number }
}>()

const perPage = ref(props.filters.per_page ?? 15)

const form = useForm({
  link_from: '',
  link_to: '',
  is_direct: true,
})

function normalizeLinks(links: PaginatedLinks): PaginatedLinks {
  return {
    ...links,
    data: links.data.map((link: any) => ({
      ...link,
      _editFrom: link.link_from ?? '',
      _editTo: link.link_to ?? '',
      _editDirect: !!link.is_direct,
      _saving: false,
      _deleting: false,
    })),
  }
}

const redirectLinks = ref<PaginatedLinks>(normalizeLinks(props.redirectLinks))

watch(() => props.redirectLinks, (newVal) => {
  redirectLinks.value = normalizeLinks(newVal)
}, { deep: true })

watch(() => page.props.flash as { success?: string }, (flash) => {
  if (flash?.success) toast(flash.success, 'success')
}, { immediate: true })

function submitNew() {
  form.post(route('admin.settings.redirect-links.store'), {
    preserveScroll: true,
    onSuccess: () => {
      form.reset()
    },
  })
}

function applyPerPage() {
  router.get(route('admin.settings.redirect-links.index'), { per_page: perPage.value }, { preserveState: false })
}

function updateLink(link: RedirectLinkItem) {
  link._saving = true
  router.put(route('admin.settings.redirect-links.update', { redirectLink: link.id }), {
    link_from: link._editFrom,
    link_to: link._editTo,
    is_direct: link._editDirect,
  }, {
    preserveScroll: true,
    onSuccess: () => {
      link.link_from = link._editFrom
      link.link_to = link._editTo
      link.is_direct = link._editDirect
    },
    onError: () => toast('Failed to update link', 'error'),
    onFinish: () => { link._saving = false },
  })
}

async function deleteLink(link: RedirectLinkItem) {
  const { isConfirmed } = await confirm(`Delete this redirect from "${link.link_from}"?`)
  if (!isConfirmed) return
  link._deleting = true
  router.delete(route('admin.settings.redirect-links.destroy', { redirectLink: link.id }), {
    preserveScroll: true,
    onSuccess: () => {
      redirectLinks.value.data = redirectLinks.value.data.filter((l) => l.id !== link.id)
    },
    onError: () => toast('Failed to delete link', 'error'),
    onFinish: () => { link._deleting = false },
  })
}
</script>
