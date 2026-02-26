<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ref, onMounted, onUnmounted } from 'vue';
import { useRoute } from '@/composables/useRoute';

const { route } = useRoute();

interface CategoryItem {
    id: number;
    name: string;
    slug: string;
}

interface Props {
    categories: CategoryItem[];
}

const props = defineProps<Props>();

const seeAllMenuRef = ref<HTMLElement | null>(null);

const handleClickOutside = (event: MouseEvent) => {
    const target = event.target as HTMLElement;

    // Don't interfere with Inertia Link clicks - check if clicked element is a link or inside a link
    if (target.closest('a[href]')) {
        return;
    }

    if (
        seeAllMenuRef.value &&
        !seeAllMenuRef.value.contains(event.target as Node)
    ) {
    }
};

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
});

onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
});
</script>
<template>
    <!-- Navigation Bar -->
    <nav class="relative z-[100] myboxpd" style="background-color: white">
        <div class="container mx-auto  ">
            <!-- CATEGORY ROW -->
            <div class="scrollbar-hide hidden md:flex flex-nowrap pt-2 pb-1
         overflow-x-auto overflow-visible
         cursor-grab active:cursor-grabbing
         justify-start text-normal xxl:text-large lg:justify-between">
                <!-- Categories -->
                <Link v-for="(category, index) in categories" :key="category.id" :href="route('listing', { slug: category.slug })"
                    :class="[
                        'relative text-normal xxl:text-large text-bgc-nav flex shrink-0 items-center px-2.5 py-1 pb-2 transition-colors hover:text-bgc-nav',
                        index === 0 ? ' pl-0' : '',
                        'before:absolute before:-top-2 before:left-1/2 before:-translate-x-1/2 before:h-[2px] before:w-0 before:bg-[#ff7262] before:z-[20] before:transition-all hover:before:w-[80%]'
                    ]">
                    {{ category.name }}
                </Link>


            </div>
        </div>



    </nav>
</template>
