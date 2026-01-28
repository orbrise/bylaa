<template>
  <div class="relative" ref="selectRef">
    <div
      @click="toggleDropdown"
      class="dark:bg-dark-900 h-11 flex items-center w-full appearance-none rounded-lg border border-gray-300 bg-transparent bg-none px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-1 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800 cursor-pointer"
      :class="{ 
        'text-gray-800 dark:text-white/90': selectedOption,
        'border-brand-500 dark:border-brand-400': isOpen
      }"
    >
      <span v-if="!selectedOption" class="text-gray-400 dark:text-gray-500">
        {{ placeholder }}
      </span>
      <span v-else class="truncate">
        {{ selectedOption.label }}
      </span>
      <svg
        class="ml-auto transition-transform"
        :class="{ 'transform rotate-180': isOpen }"
        width="20"
        height="20"
        viewBox="0 0 20 20"
        fill="none"
        xmlns="http://www.w3.org/2000/svg"
      >
        <path
          d="M4.79175 7.39551L10.0001 12.6038L15.2084 7.39551"
          stroke="currentColor"
          stroke-width="1.5"
          stroke-linecap="round"
          stroke-linejoin="round"
        />
      </svg>
    </div>
    <transition
      enter-active-class="transition duration-100 ease-out"
      enter-from-class="transform scale-95 opacity-0"
      enter-to-class="transform scale-100 opacity-100"
      leave-active-class="transition duration-75 ease-in"
      leave-from-class="transform scale-100 opacity-100"
      leave-to-class="transform scale-95 opacity-0"
    >
      <div
        v-if="isOpen"
        class="absolute z-50 w-full mt-1 bg-white rounded-lg shadow-lg border border-gray-200 dark:bg-gray-900 dark:border-gray-700"
      >
        <!-- Search Input -->
        <div class="p-2 border-b border-gray-200 dark:border-gray-700">
          <input
            ref="searchInputRef"
            v-model="searchQuery"
            type="text"
            placeholder="Search..."
            class="w-full h-9 px-3 text-sm rounded-md border border-gray-300 bg-white text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
            @click.stop
            @keydown.enter.prevent="selectFirstFilteredOption"
            @keydown.escape="closeDropdown"
          />
        </div>
        <!-- Options List -->
        <ul
          class="overflow-y-auto divide-y divide-gray-200 custom-scrollbar max-h-60 dark:divide-gray-800"
          role="listbox"
        >
          <!-- None Option (if placeholder indicates it's for clearing) -->
          <li
            v-if="props.placeholder.includes('None') && (!searchQuery.trim() || 'none'.includes(searchQuery.toLowerCase()))"
            @click="selectOption({ value: null, label: props.placeholder })"
            class="relative flex items-center w-full px-3 py-2 border-transparent cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors"
            :class="{ 
              'bg-gray-50 dark:bg-white/[0.03]': props.modelValue === null,
              'text-gray-800 dark:text-white': props.modelValue !== null,
              'text-brand-600 dark:text-brand-400 font-medium': props.modelValue === null
            }"
            role="option"
            :aria-selected="props.modelValue === null"
          >
            <span class="grow italic text-gray-500 dark:text-gray-400">{{ props.placeholder }}</span>
            <svg
              v-if="props.modelValue === null"
              class="w-5 h-5 text-brand-500 dark:text-brand-400"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
              xmlns="http://www.w3.org/2000/svg"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M5 13l4 4L19 7"
              ></path>
            </svg>
          </li>
          <li
            v-if="filteredOptions.length === 0 && (!props.placeholder.includes('None') || searchQuery.trim())"
            class="px-3 py-2 text-sm text-gray-500 dark:text-gray-400"
          >
            No results found
          </li>
          <li
            v-for="option in filteredOptions"
            :key="option.value"
            @click="selectOption(option)"
            class="relative flex items-center w-full px-3 py-2 border-transparent cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors"
            :class="{ 
              'bg-gray-50 dark:bg-white/[0.03]': isSelected(option),
              'text-gray-800 dark:text-white': !isSelected(option),
              'text-brand-600 dark:text-brand-400 font-medium': isSelected(option)
            }"
            role="option"
            :aria-selected="isSelected(option)"
          >
            <span class="grow">{{ option.label }}</span>
            <svg
              v-if="isSelected(option)"
              class="w-5 h-5 text-brand-500 dark:text-brand-400"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
              xmlns="http://www.w3.org/2000/svg"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M5 13l4 4L19 7"
              ></path>
            </svg>
          </li>
        </ul>
      </div>
    </transition>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, watch, nextTick, onMounted, onBeforeUnmount } from 'vue'

interface Option {
  value: string | number | null
  label: string
}

interface Props {
  modelValue: string | number | null
  options: Option[]
  placeholder?: string
}

const props = withDefaults(defineProps<Props>(), {
  placeholder: 'Select an option...',
})

const emit = defineEmits<{
  'update:modelValue': [value: string | number | null]
}>()

const isOpen = ref(false)
const searchQuery = ref('')
const selectRef = ref<HTMLElement | null>(null)
const searchInputRef = ref<HTMLInputElement | null>(null)

const selectedOption = computed(() => {
  if (props.modelValue === null || props.modelValue === undefined) {
    return null
  }
  return props.options.find(opt => opt.value === props.modelValue) || null
})

const filteredOptions = computed(() => {
  if (!searchQuery.value.trim()) {
    return props.options
  }
  
  const query = searchQuery.value.toLowerCase().trim()
  return props.options.filter(option =>
    option.label.toLowerCase().includes(query)
  )
})

const isSelected = (option: Option) => {
  return option.value === props.modelValue
}

const toggleDropdown = () => {
  isOpen.value = !isOpen.value
  if (isOpen.value) {
    nextTick(() => {
      searchInputRef.value?.focus()
    })
  } else {
    searchQuery.value = ''
  }
}

const selectOption = (option: Option) => {
  emit('update:modelValue', option.value)
  searchQuery.value = ''
  isOpen.value = false
}

const selectFirstFilteredOption = () => {
  if (filteredOptions.value.length > 0) {
    selectOption(filteredOptions.value[0])
  }
}

const closeDropdown = () => {
  isOpen.value = false
  searchQuery.value = ''
}

const handleClickOutside = (event: MouseEvent) => {
  if (selectRef.value && !selectRef.value.contains(event.target as Node)) {
    closeDropdown()
  }
}

watch(isOpen, (newValue) => {
  if (newValue) {
    nextTick(() => {
      searchInputRef.value?.focus()
    })
  }
})

onMounted(() => {
  document.addEventListener('click', handleClickOutside)
})

onBeforeUnmount(() => {
  document.removeEventListener('click', handleClickOutside)
})
</script>

