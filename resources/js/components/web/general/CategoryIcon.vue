<script setup lang="ts">
import { computed } from 'vue';

interface Props {
    icon?: string | null;
    color?: string | null;
    name?: string;
    size?: 'small' | 'medium' | 'large';
}

const props = withDefaults(defineProps<Props>(), {
    icon: null,
    color: '#1ABCFE',
    name: '',
    size: 'medium',
});

// Helper to convert color to rgba with opacity for light background variant
const colorToRgba = (color: string, opacity: number = 0.12): string => {
    if (!color) return `rgba(100, 100, 100, ${opacity})`;

    // Handle hex colors (with or without #)
    const hexMatch = color.match(/^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i);
    if (hexMatch) {
        const r = parseInt(hexMatch[1], 16);
        const g = parseInt(hexMatch[2], 16);
        const b = parseInt(hexMatch[3], 16);
        return `rgba(${r}, ${g}, ${b}, ${opacity})`;
    }

    // Handle short hex colors (#abc -> #aabbcc)
    const shortHexMatch = color.match(/^#?([a-f\d])([a-f\d])([a-f\d])$/i);
    if (shortHexMatch) {
        const r = parseInt(shortHexMatch[1] + shortHexMatch[1], 16);
        const g = parseInt(shortHexMatch[2] + shortHexMatch[2], 16);
        const b = parseInt(shortHexMatch[3] + shortHexMatch[3], 16);
        return `rgba(${r}, ${g}, ${b}, ${opacity})`;
    }

    // Handle rgb/rgba colors - extract rgb values
    const rgbMatch = color.match(/rgba?\((\d+),\s*(\d+),\s*(\d+)(?:,\s*[\d.]+)?\)/i);
    if (rgbMatch) {
        const r = parseInt(rgbMatch[1]);
        const g = parseInt(rgbMatch[2]);
        const b = parseInt(rgbMatch[3]);
        return `rgba(${r}, ${g}, ${b}, ${opacity})`;
    }

    // Fallback: if color format is not recognized
    return `rgba(100, 100, 100, ${opacity})`;
};

// Helper for soft background colors - creates a very light variant
const getSoftColor = (color: string) => {
    return colorToRgba(color, 0.12);
};

// Check if icon is valid HTML (SVG)
const hasValidIcon = computed(() => {
    if (!props.icon || !props.icon.trim()) return false;
    const trimmedIcon = props.icon.trim();
    return trimmedIcon.includes('<svg') || trimmedIcon.includes('<SVG') || trimmedIcon.includes('<img') || trimmedIcon.includes('<IMG');
});

// Get category first letter as fallback
const categoryFirstLetter = computed(() => {
    return props.name ? props.name.charAt(0).toUpperCase() : '?';
});

// Size classes based on size prop
const sizeClasses = computed(() => {
    switch (props.size) {
        case 'small':
            return {
                outer: 'w-10 h-10 rounded-xl',
                inner: 'w-8 h-8 rounded-lg',
                icon: 'w-7 h-7 [&>svg]:w-4 [&>svg]:h-4',
                text: 'text-sm'
            };
        case 'large':
            return {
                outer: 'w-17 h-17 rounded-2xl',
                inner: 'w-10 h-10 rounded-xl',
                icon: 'w-9 h-9 [&>svg]:w-5 [&>svg]:h-5',
                text: 'text-lg'
            };
        default: // medium
            return {
                outer: 'w-17 h-17 rounded-2xl',
                inner: 'w-10 h-10 rounded-xl',
                icon: 'w-9 h-9 [&>svg]:w-5 [&>svg]:h-5',
                text: 'text-lg'
            };
    }
});
</script>

<template>
    <!-- Icon Container with layered backgrounds (from MobileCategory.vue) -->
    <div
        class="flex items-center justify-center shrink-0 relative"
        :class="sizeClasses.outer"
        :style="{ backgroundColor: getSoftColor(color || '#1ABCFE') }"
    >
        <!-- Inner vibrant color background -->
        <div
            class="flex items-center justify-center relative z-10"
            :class="sizeClasses.inner"
            :style="{ backgroundColor: color || '#1ABCFE' }"
        >
            <!-- SVG Icon -->
            <div
                v-if="hasValidIcon"
                v-html="icon"
                class="flex items-center justify-center"
                :class="sizeClasses.icon"
                :style="{ color: '#ffffff' }"
            />
            <!-- Fallback: First Letter -->
            <span v-else class="text-white font-semibold" :class="sizeClasses.text">
                {{ categoryFirstLetter }}
            </span>
        </div>
    </div>
</template>

