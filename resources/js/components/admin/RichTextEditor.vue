<template>
  <div class="rich-text-editor">
    <!-- Toggle Button -->
    <div class="mb-2 flex justify-end">
      <button
        type="button"
        @click="toggleSourceView"
        class="flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600"
      >
        <svg v-if="!showSource" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
        </svg>
        <svg v-else class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
        </svg>
        <span>{{ showSource ? 'Visual Editor' : 'HTML Code' }}</span>
      </button>
    </div>

    <!-- Visual Editor -->
    <QuillEditor
      v-if="!showSource"
      :content="modelValue"
      contentType="html"
      :options="editorOptions"
      @update:content="handleUpdate"
      class="bg-white dark:bg-gray-700"
    />

    <!-- HTML Source Editor -->
    <textarea
      v-else
      :value="modelValue"
      @input="handleSourceUpdate"
      class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 font-mono text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
      style="min-height: 300px;"
      placeholder="Enter HTML code..."
    />
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { QuillEditor } from '@vueup/vue-quill'
import '@vueup/vue-quill/dist/vue-quill.snow.css'

interface Props {
  modelValue: string
  placeholder?: string
}

const props = withDefaults(defineProps<Props>(), {
  modelValue: '',
  placeholder: 'Enter content...',
})

const emit = defineEmits<{
  'update:modelValue': [value: string]
}>()

const showSource = ref(false)

const toggleSourceView = () => {
  showSource.value = !showSource.value
}

const editorOptions = {
  placeholder: props.placeholder,
  theme: 'snow',
  modules: {
    toolbar: [
      [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
      ['bold', 'italic', 'underline', 'strike'],
      [{ 'list': 'ordered'}, { 'list': 'bullet' }],
      [{ 'script': 'sub'}, { 'script': 'super' }],
      [{ 'indent': '-1'}, { 'indent': '+1' }],
      [{ 'color': [] }, { 'background': [] }],
      [{ 'align': [] }],
      ['link', 'image'],
      ['clean']
    ]
  }
}

const handleUpdate = (content: string) => {
  emit('update:modelValue', content)
}

const handleSourceUpdate = (event: Event) => {
  const target = event.target as HTMLTextAreaElement
  emit('update:modelValue', target.value)
}
</script>

<style scoped>
.rich-text-editor :deep(.ql-container) {
  min-height: 300px;
  font-size: 14px;
}

.rich-text-editor :deep(.ql-editor) {
  min-height: 300px;
}

.rich-text-editor :deep(.ql-toolbar) {
  border-top-left-radius: 0.5rem;
  border-top-right-radius: 0.5rem;
  border-bottom: 1px solid rgb(209 213 219);
}

.rich-text-editor :deep(.ql-container) {
  border-bottom-left-radius: 0.5rem;
  border-bottom-right-radius: 0.5rem;
}

.rich-text-editor :deep(.ql-editor.ql-blank::before) {
  color: rgb(156 163 175);
  font-style: normal;
}
</style>

