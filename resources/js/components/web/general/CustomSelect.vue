;<script setup lang="ts">
import { ref, computed, watch, nextTick, onMounted, onBeforeUnmount } from 'vue';

interface Option {
    id: number;
    name: string;
}

interface Props {
    modelValue: number | null;
    options: Option[];
    placeholder?: string;
    disabled?: boolean;
    /** When true, use orange focus ring to match form fields (e.g. ContactTab) */
    orangeFocus?: boolean;
    /** When true, show a search input to filter options */
    searchable?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    placeholder: 'Select...',
    disabled: false,
    orangeFocus: false,
    searchable: false,
});

const emit = defineEmits<{
    'update:modelValue': [value: number | null];
}>();

const isOpen = ref(false);
const selectRef = ref<HTMLElement | null>(null);
const searchQuery = ref('');
const openAbove = ref(false);

const updateDropdownPosition = () => {
    const trigger = selectRef.value?.querySelector('button');
    if (!trigger) return;
    const rect = trigger.getBoundingClientRect();
    const spaceBelow = window.innerHeight - rect.bottom;
    const maxDropdownHeight = 192; // max-h-48
    openAbove.value = spaceBelow < maxDropdownHeight;
};

const filteredOptions = computed(() => {
    if (!props.searchable || !searchQuery.value.trim()) return props.options;
    const q = searchQuery.value.trim().toLowerCase();
    return props.options.filter((o) => o.name.toLowerCase().includes(q));
});

const selectedLabel = computed(() => {
    if (props.modelValue == null) return null;
    const val = Number(props.modelValue);
    const opt = props.options.find((o) => Number(o.id) === val);
    return opt?.name ?? null;
});

const toggleDropdown = () => {
    if (props.disabled) return;
    isOpen.value = !isOpen.value;
    if (isOpen.value) nextTick(updateDropdownPosition);
};

watch(isOpen, (open) => {
    if (!open) searchQuery.value = '';
});

const selectOption = (option: Option) => {
    const id = typeof option.id === 'number' ? option.id : Number(option.id);
    emit('update:modelValue', Number.isNaN(id) ? null : id);
    isOpen.value = false;
};

const selectEmpty = () => {
    emit('update:modelValue', null);
    isOpen.value = false;
};

const handleClickOutside = (event: MouseEvent) => {
    if (selectRef.value && !selectRef.value.contains(event.target as Node)) {
        isOpen.value = false;
    }
};

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
});

onBeforeUnmount(() => {
    document.removeEventListener('click', handleClickOutside);
});
</script>

<template>
    <div ref="selectRef" class="relative w-full">
        <button
            type="button"
            :disabled="disabled"
            @click="toggleDropdown"
            class="relative mt-1 flex w-full items-center border bg-white px-2 py-1 text-left text-small xxl:text-normal disabled:cursor-not-allowed disabled:opacity-50"
            :class="[
                orangeFocus ? 'rounded-md border-gray-normal text-black-dark focus:outline-none focus:ring-1 focus:ring-orange focus:border-transparent' : 'rounded-sm border-gray-300 text-black-dark focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-200',
                { 'text-gray-500': !selectedLabel }
            ]"
        >
            <span class="flex-1 truncate pr-6">{{ selectedLabel ?? placeholder }}</span>
            <svg
                class="absolute right-2 h-4 w-4 shrink-0 transition-transform"
                :class="{ 'rotate-180': isOpen }"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
            >
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
        </button>

        <Transition
            enter-active-class="transition duration-100 ease-out"
            enter-from-class="opacity-0 -translate-y-1"
            enter-to-class="opacity-100 translate-y-0"
            leave-active-class="transition duration-75 ease-in"
            leave-from-class="opacity-100 translate-y-0"
            leave-to-class="opacity-0 -translate-y-1"
        >
            <div
                v-if="isOpen"
                class="absolute left-0 right-0 z-50 w-full overflow-hidden rounded-sm border border-gray-200 bg-white shadow-lg"
                :class="openAbove ? 'bottom-full mb-0.5' : 'top-full mt-1'"
            >
                <div v-if="searchable" class="border-b border-gray-200 p-2">
                    <input
                        v-model="searchQuery"
                        type="text"
                        placeholder="Search..."
                        class="w-full rounded border border-gray-300 px-2 py-1.5 text-sm text-black-dark placeholder-gray-400 focus:border-orange focus:outline-none focus:ring-1 focus:ring-orange"
                        @click.stop
                    />
                </div>
                <ul class="max-h-48 overflow-y-auto py-1 scrollbar-hide" role="listbox">
                    <li
                        @click="selectEmpty"
                        class="cursor-pointer px-2 py-1.5 text-black-dark hover:bg-gray-100"
                        :class="{ 'bg-gray-50 text-blue-600': modelValue == null }"
                        role="option"
                    >
                        {{ placeholder }}
                    </li>
                    <li
                        v-for="option in filteredOptions"
                        :key="option.id"
                        @click="selectOption(option)"
                        class="cursor-pointer px-2 py-1.5 text-black-dark hover:bg-gray-100"
                        :class="{ 'bg-blue-50 text-blue-600': Number(modelValue) === Number(option.id) }"
                        role="option"
                    >
                        {{ option.name }}
                    </li>
                </ul>
            </div>
        </Transition>
    </div>
</template>
