<template>
  <Link href="/admin/dashboard" class="lg:hidden">
    <img class="dark:hidden" :src="asset('assets/web/images/logo/logo.svg')"alt="Logo" />
    <img class="hidden dark:block" :src="asset('assets/web/images/logo/logo.svg')" alt="Logo" />
  </Link>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
import { asset } from '@/lib/utils'
</script>
