<template>
  <div class="relative" ref="dropdownRef">
    <button
      ref="buttonRef"
      class="flex items-center text-gray-700 dark:text-gray-400"
      @click.prevent="toggleDropdown"
    >
      <span class="mr-3 overflow-hidden rounded-full h-11 w-11">
        <img src="/assets/admin/images/user/owner.jpg" alt="User" />
      </span>

      <span class="block mr-1 font-medium text-theme-sm">Musharof </span>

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
      <div>
        <span class="block font-medium text-gray-700 text-theme-sm dark:text-gray-400">
          Musharof Chowdhury
        </span>
        <span class="mt-0.5 block text-theme-xs text-gray-500 dark:text-gray-400">
          randomuser@pimjo.com
        </span>
      </div>

      <ul class="flex flex-col gap-1 pt-4 pb-3 border-b border-gray-200 dark:border-gray-800">
        <li v-for="item in menuItems" :key="item.href">
          <Link
            :href="item.href"
            class="flex items-center gap-3 px-3 py-2 font-medium text-gray-700 rounded-lg group text-theme-sm hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-gray-300"
          >
            <!-- SVG icon would go here -->
            <component
              :is="item.icon"
              class="text-gray-500 group-hover:text-gray-700 dark:group-hover:text-gray-300"
            />
            {{ item.text }}
          </Link>
        </li>
      </ul>
      <Link
        href="/admin/logout"
        method="post"
        @click="signOut"
        class="flex items-center gap-3 px-3 py-2 mt-3 font-medium text-gray-700 rounded-lg group text-theme-sm hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-gray-300"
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
import { UserCircleIcon, ChevronDownIcon, LogoutIcon, SettingsIcon, InfoCircleIcon } from '@/icons'
import { Link } from '@inertiajs/vue3'
import { ref, onMounted, onUnmounted, computed, watch, nextTick } from 'vue'

const dropdownOpen = ref(false)
const dropdownRef = ref(null)
const buttonRef = ref(null)
const dropdownElementRef = ref(null)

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
  { href: '/profile', icon: UserCircleIcon, text: 'Edit profile' },
  { href: '/chat', icon: SettingsIcon, text: 'Account settings' },
  { href: '/profile', icon: InfoCircleIcon, text: 'Support' },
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
