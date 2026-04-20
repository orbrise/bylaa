<script setup lang="ts">
import InputError from '@/components/default/InputError.vue';
import TextLink from '@/components/default/TextLink.vue';
import ButtonLoader from '@/components/web/general/ButtonLoader.vue';
import WebLayout from '@/layouts/WebLayout.vue';
import { login } from '@/routes';
import { email } from '@/routes/password';
import { Form, Head } from '@inertiajs/vue3';

defineProps<{
    status?: string;
}>();
</script>

<template>
    <WebLayout
        :show-search="false"
        :box="false"
        :hide-mobile-navigation="true"
        :show-navbar="false"
        main-class="py-10 md:py-16"
    >
        <Head title="Forgot password" />

        <div class="mx-auto w-full max-w-md px-4">
            <div class="  bg-white p-6  md:px-8 md:py-10">
                <h1 class="text-4xl font-semibold text-black-light text-center">Forgot password</h1>
                <p class="mt-4 text-nsmall text-black-light text-center">Enter your email to receive a password reset link.</p>

                <div
                    v-if="status"
                    class="mt-4 rounded-md border border-green-200 bg-green-50 px-3 py-2 text-sm font-medium text-green-700"
                >
                    {{ status }}
                </div>

                <Form v-bind="email.form()" v-slot="{ errors, processing }" class="mt-2">
                    <div class="grid gap-2">
                        <div class="relative">
                            <input
                                id="email"
                                name="email"
                                type="email"
                                autocomplete="off"
                                autofocus
                                placeholder=" "
                                class="peer block w-full appearance-none bg-transparent pt-8 pb-0 pl-0 pr-0 text-left indent-2 text-black-dark leading-tight outline-none transition-colors placeholder:text-transparent rounded-none border-0 border-b border-gray-lightest shadow-none focus-visible:ring-0 focus-visible:ring-offset-0 focus:border-blue-500"
                                :class="{ 'border-red-500 focus:border-red-500': errors.email }"
                            />
                            <label
                                for="email"
                                class="pointer-events-none absolute left-0 top-1 text-small text-grey-lighter transition-all duration-200 peer-placeholder-shown:top-6 peer-placeholder-shown:text-base peer-focus:top-2 peer-focus:text-sm"
                                :class="{ 'text-red-500 peer-focus:text-red-500': errors.email }"
                            >
                                Email address
                            </label>
                        </div>
                        <InputError :message="errors.email" />
                    </div>

                    <div class="mt-6 flex items-center justify-start">
                        <button
                            type="submit"
                            class="flex w-full items-center justify-center gap-2 text-medium py-2 bgc-blue text-white rounded-sm font-medium transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                            :disabled="processing"
                            data-test="email-password-reset-link-button"
                        >
                            <ButtonLoader v-if="processing" class="shrink-0" />
                            <span>Email password reset link</span>
                        </button>
                    </div>
                </Form>

                    <div class="py-2 flex items-center  w-80 md:w-full mx-auto ">
            <div class="flex-1 border-t-2 border-gray-lightest"></div>

            <span class="mx-3 text-large text-black-light bg-white">
                or
            </span>

            <div class="flex-1 border-t-2 border-gray-lightest"></div>
        </div>
        <div class="mt-2 space-x-1 text-center text-sm text-muted-foreground">
                    <span class="text-lg text-black-light" > Return to  </span>
                    <TextLink class="text-blue hover:text-blue   hover:underline text-lg " :href="login()">log in</TextLink>
                </div>
            </div>
        </div>
    </WebLayout>
</template>
