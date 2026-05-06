<script setup lang="ts">
import InputError from '@/components/default/InputError.vue';
import TextLink from '@/components/default/TextLink.vue';
import ButtonLoader from '@/components/web/general/ButtonLoader.vue';
import { login } from '@/routes/country';
import { email } from '@/routes/country/password';
import { Form } from '@inertiajs/vue3';
import { asset } from '@/lib/utils';

defineProps<{
    show: boolean;
    status?: string;
}>();

const emit = defineEmits<{
    close: [];
}>();

const closeModal = () => {
    emit('close');
};
</script>

<template>
    <Teleport to="body">
        <Transition
            enter-active-class="transition-opacity duration-200"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition-opacity duration-200"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-show="show"
                class="fixed inset-0 z-10001 bg-black/50"
                @click.self="closeModal"
            >
                <div
                    class="fixed inset-0 z-10002 flex items-start sm:items-center justify-center p-4 pointer-events-none"
                >
                    <Transition
                        enter-active-class="transition-all duration-200 ease-out"
                        enter-from-class="opacity-0 scale-95 translate-y-4"
                        enter-to-class="opacity-100 scale-100 translate-y-0"
                        leave-active-class="transition-all duration-200 ease-in"
                        leave-from-class="opacity-100 scale-100 translate-y-0"
                        leave-to-class="opacity-0 scale-95 translate-y-4"
                    >
                        <div
                            v-show="show"
                            class="bg-white rounded-3xl shadow-2xl w-full max-w-md relative pointer-events-auto max-h-[calc(100vh-20px)]"
                            @click.stop
                        >
                            <button
                                type="button"
                                @click="closeModal"
                                class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 transition-colors z-10"
                            >
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12"
                                    />
                                </svg>
                            </button>

                            <div class=" w-[85%] mx-auto py-6 overflow-y-auto scrollbar-hide ">
                                <div class="flex shrink-0 items-center gap-2 justify-center mr-3 py-6">
                                    <img
                                        :src="asset('web/images/logo/logo.svg')"
                                        alt="Bylaa"
                                        class="h-10 shrink-0 object-contain"
                                    />
                                </div>
                                <h2 class="text-xxlarge font-medium text-black-light text-center">Forgot password</h2>
                                <p class="text-small text-gray-normal text-center">
                                    Enter your email to receive a password reset link.
                                </p>

                                <div
                                    v-if="status"
                                    class="mt-4 rounded-md border border-green-200 bg-green-50 px-3 py-2 text-sm font-medium text-green-700"
                                >
                                    {{ status }}
                                </div>

                                <Form v-bind="email.form()" v-slot="{ errors, processing }" class=" w-80 mx-auto mt-3">
                                    <div class="grid gap-2">
                                        <div class="relative">
                                            <input
                                                id="forgot-modal-email"
                                                name="email"
                                                type="email"
                                                autocomplete="off"
                                                autofocus
                                                placeholder=" "
                                                class="peer block w-full appearance-none bg-transparent pt-8 pb-0 pl-0 pr-0 text-left indent-2 text-black-dark leading-tight outline-none transition-colors placeholder:text-transparent rounded-none border-0 border-b border-gray-lightest shadow-none focus-visible:ring-0 focus-visible:ring-offset-0 focus:border-blue-500"
                                                :class="{ 'border-red-500 focus:border-red-500': errors.email }"
                                            />
                                            <label
                                                for="forgot-modal-email"
                                                class="pointer-events-none absolute left-0 top-1 text-small text-grey-lighter transition-all duration-200 peer-placeholder-shown:top-6 peer-placeholder-shown:text-base peer-focus:top-2 peer-focus:text-sm"
                                                :class="{
                                                    'text-red-500 peer-focus:text-red-500': errors.email,
                                                }"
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

                                <div class="py-2 flex items-center w-80 mx-auto">
                                    <div class="flex-1 border-t-2 border-gray-lightest" />
                                    <span class="mx-3 text-large text-black-light bg-white">or</span>
                                    <div class="flex-1 border-t-2 border-gray-lightest" />
                                </div>
                                <div
                                            class="flex items-center justify-center gap-2 py-2 text-lg text-black-light"
                                        >
                                            <svg
                                                class="shrink-0"
                                                width="7"
                                                height="12"
                                                viewBox="0 0 7 12"
                                                fill="none"
                                                xmlns="http://www.w3.org/2000/svg"
                                                aria-hidden="true"
                                            >
                                                <path
                                                    d="M2.54513 6L7 1.33312L5.72744 -2.50354e-07L2.62268e-07 6L5.72744 12L7 10.6669L2.54513 6Z"
                                                    fill="#445F77"
                                                />
                                            </svg>
                                            <span>Return to</span>
                                    <TextLink class="text-orange text-lg" :href="login()">log in</TextLink>
                                </div>
                            </div>
                        </div>
                    </Transition>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>
