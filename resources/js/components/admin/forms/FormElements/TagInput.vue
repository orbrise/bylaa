<template>
  <div class="relative" ref="rootRef">
    <div
      class="min-h-11 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700"
      @click="focusInput"
    >
      <div class="flex flex-wrap items-center gap-2">
        <span
          v-for="tag in modelValue"
          :key="tag"
          class="inline-flex items-center gap-1 rounded-full border border-brand-300 bg-brand-50 px-2.5 py-1 text-xs text-brand-700 dark:border-brand-500/40 dark:bg-brand-500/20 dark:text-brand-200"
        >
          {{ tag }}
          <button type="button" class="text-brand-700 dark:text-brand-200" @click.stop="removeTag(tag)">×</button>
        </span>
        <input
          ref="inputRef"
          v-model="query"
          type="text"
          :placeholder="modelValue.length ? '' : placeholder"
          class="h-7 min-w-[140px] flex-1 border-0 bg-transparent p-0 text-sm text-gray-800 placeholder:text-gray-400 focus:outline-none dark:text-white dark:placeholder:text-gray-400"
          @keydown.enter.stop.prevent="addFromQuery"
          @keypress.enter.stop.prevent
          @keyup.enter.stop.prevent
          @keydown.stop="handleKeydown"
          @keydown.backspace="removeLastOnBackspace"
          @focus="isOpen = true"
        />
      </div>
    </div>

    <div
      v-if="isOpen && filteredOptions.length"
      class="absolute z-20 mt-1 max-h-56 w-full overflow-y-auto rounded-lg border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800"
    >
      <button
        v-for="option in filteredOptions"
        :key="option"
        type="button"
        class="block w-full px-3 py-2 text-left text-sm text-gray-700 hover:bg-gray-50 dark:text-gray-200 dark:hover:bg-gray-700"
        @click="addTag(option)"
      >
        {{ option }}
      </button>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed, ref } from 'vue'
import { onClickOutside } from '@vueuse/core'

interface Props {
  modelValue: string[]
  options: string[]
  placeholder?: string
}

const props = withDefaults(defineProps<Props>(), {
  placeholder: 'Type tag and press Enter',
})

const emit = defineEmits<{
  (e: 'update:modelValue', value: string[]): void
}>()

const rootRef = ref<HTMLElement | null>(null)
const inputRef = ref<HTMLInputElement | null>(null)
const query = ref('')
const isOpen = ref(false)

const filteredOptions = computed(() => {
  const q = query.value.trim().toLowerCase()
  return props.options
    .filter((name) => !props.modelValue.includes(name))
    .filter((name) => (q ? name.toLowerCase().includes(q) : true))
    .slice(0, 8)
})

onClickOutside(rootRef, () => {
  isOpen.value = false
})

const normalize = (value: string): string => value.trim().replace(/\s+/g, ' ')

const addTag = (rawValue: string) => {
  const normalized = normalize(rawValue)
  if (!normalized) return
  if (props.modelValue.includes(normalized)) {
    query.value = ''
    return
  }
  emit('update:modelValue', [...props.modelValue, normalized])
  query.value = ''
  isOpen.value = true
}

const addFromQuery = () => addTag(query.value)

const handleKeydown = (event: KeyboardEvent) => {
  if (event.key !== ',') return
  event.preventDefault()
  addFromQuery()
}

const removeTag = (tag: string) => {
  emit('update:modelValue', props.modelValue.filter((item) => item !== tag))
}

const removeLastOnBackspace = () => {
  if (query.value !== '' || props.modelValue.length === 0) return
  emit('update:modelValue', props.modelValue.slice(0, -1))
}

const focusInput = () => {
  inputRef.value?.focus()
  isOpen.value = true
}
</script>
