<template>
  <div class="relative" ref="dropdownRef">
    <button
      ref="buttonRef"
      class="flex items-center text-gray-700 dark:text-gray-400"
      @click.prevent="toggleDropdown"
    >
      <span class="mr-3 overflow-hidden rounded-full h-8 w-8 border border-gray-200">
        <img :src="adminImage" alt="Admin avatar" class="h-full w-full object-cover" />
      </span>

      <span class="block mr-1 font-medium text-theme-sm">{{ admin?.name || 'Admin' }}</span>

      <ChevronDownIcon :class="{ 'rotate-180': dropdownOpen }" />
    </button>

    <!-- Dropdown Start -->
    <Teleport to="body">
      <div
        v-if="dropdownOpen"
        ref="dropdownElementRef"
        class="fixed flex w-[260px] flex-col rounded-2xl border border-gray-200 bg-white p-3 shadow-theme-lg dark:border-gray-800 dark:bg-gray-dark z-[100000]"
        :style="dropdownStyle"
      >
      <div class="px-1">
        <span class="block font-medium text-black-light text-theme-sm dark:text-gray-400">
          {{ admin?.name || 'Admin' }}
        </span>
        <span class=" block text-theme-xs text-gray-500 dark:text-gray-400">
          {{ admin?.email || 'admin@example.com' }}
        </span>
      </div>

      <ul class="flex flex-col gap-1 pt-4 pb-3 border-b border-gray-200 dark:border-gray-800">
        <li v-for="item in menuItems" :key="item.text">
          <Link
            :href="item.to"
            class="flex items-center gap-1.5 px-2 py-1.5 text-black-light rounded-lg group text-theme-sm hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-gray-300"
            @click="closeDropdown"
          >
            <component
              :is="item.icon"
              class="text-gray-500 group-hover:text-gray-700 dark:group-hover:text-gray-300"
            />
            {{ item.text }}
          </Link>
        </li>
      </ul>
      <Link
        :href="route('admin.logout')"
        method="post"
        @click="signOut"
        class="flex items-center gap-1 px-2 py-2 mt-3 text-black-light rounded-lg group text-theme-sm hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-gray-300"
      >
        <LogoutIcon
          class="text-gray-500 group-hover:text-gray-700 dark:group-hover:text-gray-300"
        />
        Sign out
      </Link>
      </div>
    </Teleport>
    <!-- Dropdown End -->
  </div>
</template>

<script setup>
import { UserCircleIcon, ChevronDownIcon, LogoutIcon, SettingsIcon } from '@/icons'
import { Link, usePage } from '@inertiajs/vue3'
import { ref, onMounted, onUnmounted, computed, watch, nextTick } from 'vue'
import { useRoute } from '@/composables/useRoute'

const dropdownOpen = ref(false)
const dropdownRef = ref(null)
const buttonRef = ref(null)
const dropdownElementRef = ref(null)
const page = usePage()
const { route } = useRoute()

const admin = computed(() => page.props?.auth?.admin || null)
const adminImage = computed(() => admin.value?.profile_image_url || '/assets/admin/images/user/owner.jpg')

const dropdownStyle = computed(() => {
  if (!buttonRef.value || !dropdownOpen.value) return {}

  const rect = buttonRef.value.getBoundingClientRect()
  return {
    top: `${rect.bottom + 17}px`,
    right: `${window.innerWidth - rect.right}px`,
  }
})

// Update position on scroll/resize
const updatePosition = () => {
  if (dropdownOpen.value && buttonRef.value) {
    // Force recompute
    nextTick()
  }
}

onMounted(() => {
  document.addEventListener('click', handleClickOutside)
  window.addEventListener('scroll', updatePosition, true)
  window.addEventListener('resize', updatePosition)
})

onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside)
  window.removeEventListener('scroll', updatePosition, true)
  window.removeEventListener('resize', updatePosition)
})

const menuItems = [
  { to: route('admin.profile.edit'), icon: UserCircleIcon, text: 'Edit profile' },
  { to: route('admin.account-settings'), icon: SettingsIcon, text: 'Account settings' },
]

const toggleDropdown = async () => {
  dropdownOpen.value = !dropdownOpen.value
  if (dropdownOpen.value) {
    await nextTick()
    // Recalculate position on open
  }
}

watch(dropdownOpen, () => {
  if (dropdownOpen.value) {
    // Recalculate position when opened
    nextTick()
  }
})

const closeDropdown = () => {
  dropdownOpen.value = false
}

const signOut = () => {
  // Implement sign out logic here
  console.log('Signing out...')
  closeDropdown()
}

const handleClickOutside = (event) => {
  const target = event.target
  const isClickInsideButton = buttonRef.value && buttonRef.value.contains(target)
  const isClickInsideDropdown = dropdownElementRef.value && dropdownElementRef.value.contains(target)

  if (!isClickInsideButton && !isClickInsideDropdown) {
    closeDropdown()
  }
}

</script>
