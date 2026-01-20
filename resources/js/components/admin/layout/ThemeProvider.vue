<template>
  <slot></slot>
</template>

<script setup lang="ts">
import { ref, provide, onMounted, watch, computed } from 'vue'

type Theme = 'light' | 'dark'

// DARK MODE PERMANENTLY DISABLED - Always force light mode
const theme = ref<Theme>('light')
const isInitialized = ref(false)

const isDarkMode = computed(() => false) // Always return false - dark mode disabled

const toggleTheme = () => {
  // Dark mode disabled - do nothing or force light
  theme.value = 'light'
  document.documentElement.classList.remove('dark')
  document.documentElement.classList.add('light')
  localStorage.setItem('theme', 'light')
  console.log('[ThemeProvider] Dark mode disabled - forcing light mode')
}

onMounted(() => {
  // Always force light mode - ignore saved theme
  theme.value = 'light'
  isInitialized.value = true
  
  // Immediately remove dark class and ensure light
  document.documentElement.classList.remove('dark')
  document.documentElement.classList.add('light')
  localStorage.setItem('theme', 'light')
  
  // Set up observer to prevent dark class
  const observer = new MutationObserver(() => {
    if (document.documentElement.classList.contains('dark')) {
      document.documentElement.classList.remove('dark')
      document.documentElement.classList.add('light')
      console.log('[ThemeProvider] Prevented dark mode - removed dark class')
    }
  })
  
  observer.observe(document.documentElement, {
    attributes: true,
    attributeFilter: ['class']
  })
  
  console.log('[ThemeProvider] Dark mode disabled - light mode enforced')
})

watch([theme, isInitialized], ([newTheme, newIsInitialized]) => {
  if (newIsInitialized) {
    // Always force light mode - ignore any theme changes
    localStorage.setItem('theme', 'light')
    document.documentElement.classList.remove('dark')
    document.documentElement.classList.add('light')
    theme.value = 'light' // Force back to light
    console.log('[ThemeProvider] Theme change prevented - forcing light mode')
  }
})

provide('theme', {
  isDarkMode,
  toggleTheme,
})
</script>

<script lang="ts">
import { inject } from 'vue'

export function useTheme() {
  const theme = inject('theme')
  if (!theme) {
    throw new Error('useTheme must be used within a ThemeProvider')
  }
  return theme
}
</script>
