<template>
    <FullScreenLayout>
        <div class="relative p-6 md:bg-white z-1 dark:bg-gray-900 sm:p-0">
            <div class="relative flex flex-col justify-center w-full h-screen lg:flex-row dark:bg-gray-900">
                <div class="flex flex-col flex-1 w-full lg:w-1/2">
                    <div class="flex flex-col justify-center w-full max-w-md mx-auto">
                        <div>
                            <div class="flex justify-center my-5 md:my-10 mb-9">
                                <img
                                    class="dark:hidden"
                                    :src="asset('assets/web/images/logo/logo.svg')"
                                    alt="Logo"
                                    width="200"
                                    height="40"
                                />
                            </div>
                            <div>
                                <p
                                    class="mb-6 text-sm text-gray-light dark:text-gray-400"
                                >
                                    Enter your email and we will send you a link to reset your
                                    password.
                                </p>
                                <div
                                    v-if="status"
                                    class="mb-4 text-center text-sm font-medium text-green-600"
                                >
                                    {{ status }}
                                </div>
                                <Form @submit="handleSubmit" class="space-y-5">
                                    <div class="space-y-5">
                                        <div>
                                            <label
                                                for="email"
                                                class="mb-1.5 block text-small font-normal md:font-medium text-gray-light dark:text-gray-400"
                                            >
                                                Email<span class="text-error-500">*</span>
                                            </label>
                                            <input
                                                id="email"
                                                v-model="form.email"
                                                type="email"
                                                name="email"
                                                required
                                                autocomplete="email"
                                                autofocus
                                                placeholder="info@gmail.com"
                                                class="dark:bg-dark-900 h-10 w-full rounded-md border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-light focus:border-brand-300 focus:outline-hidden focus:ring-1 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
                                                :class="{ 'border-red-500': form.errors.email }"
                                            />
                                            <p
                                                v-if="form.errors.email"
                                                class="mt-1 text-sm text-red-500"
                                            >
                                                {{ form.errors.email }}
                                            </p>
                                        </div>
                                        <div>
                                            <button
                                                type="submit"
                                                :disabled="form.processing"
                                                class="flex items-center justify-center w-full px-4 py-3 text-sm font-medium text-white transition rounded-lg bg-brand-500 shadow-theme-xs hover:bg-brand-600 disabled:opacity-50 disabled:cursor-not-allowed"
                                            >
                                                <span v-if="form.processing">Sending...</span>
                                                <span v-else>Request to change password</span>
                                            </button>
                                        </div>
                                        <div class="text-center">
                                            <Link
                                                :href="route('admin.login')"
                                                class="text-small text-brand-500 hover:text-brand-600 dark:text-brand-400"
                                            >
                                                Back to sign in
                                            </Link>
                                        </div>
                                    </div>
                                </Form>
                            </div>
                        </div>
                    </div>
                </div>
                <div
                    class="relative items-center hidden w-full h-full min-h-0 lg:w-1/2 lg:grid bg-cover bg-center bg-no-repeat"
                    :style="{
                        backgroundImage: `url(${asset('assets/images/neww.png')})`,
                        backgroundSize: 'cover',
                        backgroundPosition: 'center',
                        backgroundRepeat: 'no-repeat',
                    }"
                />
            </div>
        </div>
    </FullScreenLayout>

    <Head title="Forgot password" />
</template>

<script setup lang="ts">
import { Form, Head, Link, useForm } from '@inertiajs/vue3'
import FullScreenLayout from '@/components/admin/layout/FullScreenLayout.vue'
import { useRoute } from '@/composables/useRoute'
import { asset } from '@/lib/utils'

const { route } = useRoute()

defineProps<{
    status?: string
}>()

const form = useForm({
    email: '',
})

const handleSubmit = () => {
    form.post(route('admin.password.email'))
}
</script>
