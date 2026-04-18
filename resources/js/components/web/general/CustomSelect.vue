<script setup lang="ts">
import { ref, computed, watch, onMounted, onBeforeUnmount, nextTick } from 'vue';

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
}

const props = withDefaults(defineProps<Props>(), {
    placeholder: 'Select...',
    disabled: false,
    orangeFocus: false,
});

const emit = defineEmits<{
    'update:modelValue': [value: number | null];
}>();

const isOpen = ref(false);
const selectRef = ref<HTMLElement | null>(null);
const triggerRef = ref<HTMLButtonElement | null>(null);
const dropdownRef = ref<HTMLElement | null>(null);

const dropdownStyle = ref<Record<string, string>>({});

const selectedLabel = computed(() => {
    if (props.modelValue == null) return null;
    const opt = props.options.find((o) => o.id === props.modelValue);
    return opt?.name ?? null;
});

const MENU_MAX_PX = 192; // matches max-h-48

function collectScrollableAncestors(el: HTMLElement | null): EventTarget[] {
    const out: EventTarget[] = [];
    let node: HTMLElement | null = el;
    while (node) {
        const style = window.getComputedStyle(node);
        const oy = style.overflowY;
        const ox = style.overflowX;
        if (
            oy === 'auto' ||
            oy === 'scroll' ||
            oy === 'overlay' ||
            ox === 'auto' ||
            ox === 'scroll' ||
            ox === 'overlay'
        ) {
            out.push(node);
        }
        node = node.parentElement;
    }
    out.push(window);
    return out;
}

let removePositionListeners: (() => void) | null = null;

function updateDropdownPosition() {
    const btn = triggerRef.value;
    if (!btn || !isOpen.value) return;

    const rect = btn.getBoundingClientRect();
    const margin = 4;
    const spaceBelow = window.innerHeight - rect.bottom - margin;
    const spaceAbove = rect.top - margin;
    const openUpward =
        spaceBelow < Math.min(MENU_MAX_PX, 120) && spaceAbove > spaceBelow;

    if (openUpward) {
        dropdownStyle.value = {
            position: 'fixed',
            left: `${rect.left}px`,
            width: `${rect.width}px`,
            bottom: `${window.innerHeight - rect.top + margin}px`,
            top: 'auto',
            zIndex: '1200',
        };
    } else {
        dropdownStyle.value = {
            position: 'fixed',
            left: `${rect.left}px`,
            width: `${rect.width}px`,
            top: `${rect.bottom + margin}px`,
            bottom: 'auto',
            zIndex: '1200',
        };
    }
}

function bindPositionListeners() {
    removePositionListeners?.();

    const onScrollOrResize = () => {
        updateDropdownPosition();
    };

    const targets = collectScrollableAncestors(triggerRef.value);
    const seen = new Set<EventTarget>();
    targets.forEach((t) => {
        if (seen.has(t)) return;
        seen.add(t);
        t.addEventListener('scroll', onScrollOrResize, { passive: true });
    });
    window.addEventListener('resize', onScrollOrResize, { passive: true });

    removePositionListeners = () => {
        seen.forEach((t) => {
            t.removeEventListener('scroll', onScrollOrResize);
        });
        window.removeEventListener('resize', onScrollOrResize);
        removePositionListeners = null;
    };
}

watch(isOpen, async (open: boolean) => {
    if (!open) {
        removePositionListeners?.();
        dropdownStyle.value = {};
        return;
    }
    await nextTick();
    updateDropdownPosition();
    bindPositionListeners();
});

const toggleDropdown = () => {
    if (props.disabled) return;
    isOpen.value = !isOpen.value;
};

const selectOption = (option: Option) => {
    emit('update:modelValue', option.id);
    isOpen.value = false;
};

const selectEmpty = () => {
    emit('update:modelValue', null);
    isOpen.value = false;
};

const handleClickOutside = (event: MouseEvent) => {
    const target = event.target as Node;
    if (selectRef.value?.contains(target)) return;
    if (dropdownRef.value?.contains(target)) return;
    isOpen.value = false;
};

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
});

onBeforeUnmount(() => {
    document.removeEventListener('click', handleClickOutside);
    removePositionListeners?.();
});
</script>

<template>
    <div ref="selectRef" class="relative w-full">
        <button
            ref="triggerRef"
            type="button"
            :disabled="disabled"
            @click="toggleDropdown"
            class="relative  mt-1 flex w-full items-center border bg-white px-2 py-1 text-left disabled:cursor-not-allowed disabled:opacity-50"
            :class="[
                orangeFocus ? 'rounded-md border-gray-normal text-black-light focus:outline-none focus:ring-1 focus:ring-orange focus:border-transparent' : 'rounded-sm border-gray-300 text-black-dark focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-200',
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

        <Teleport to="body">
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
                    ref="dropdownRef"
                    class="overflow-hidden rounded-sm border border-gray-200 bg-white shadow-lg transition-opacity duration-75"
                    :class="{ 'pointer-events-none opacity-0': !dropdownStyle.left }"
                    :style="dropdownStyle"
                >
                    <ul class="max-h-48 overflow-y-auto py-1 scrollbar-hide" role="listbox">
                        <li
                            @click="selectEmpty"
                            class="cursor-pointer px-2 py-1.5 text-black-dark hover:bg-gray-100"
                            :class="{ 'bg-blue-50 text-blue-600': modelValue == null }"
                            role="option"
                        >
                            {{ placeholder }}
                        </li>
                        <li
                            v-for="option in options"
                            :key="option.id"
                            @click="selectOption(option)"
                            class="cursor-pointer px-2 py-1.5 text-black-dark hover:bg-gray-100"
                            :class="{ 'bg-blue-50 text-blue-600': modelValue === option.id }"
                            role="option"
                        >
                            {{ option.name }}
                        </li>
                    </ul>
                </div>
            </Transition>
        </Teleport>
    </div>
</template>
