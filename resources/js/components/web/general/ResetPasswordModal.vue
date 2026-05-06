<script setup lang="ts">
import InputError from '@/components/default/InputError.vue';
import TextLink from '@/components/default/TextLink.vue';
import ButtonLoader from '@/components/web/general/ButtonLoader.vue';
import { login } from '@/routes/country';
import { update } from '@/routes/country/password';
import { Form } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { asset } from '@/lib/utils';

const props = defineProps<{
    show: boolean;
    token: string;
    email: string;
}>();

const emit = defineEmits<{
    close: [];
}>();

const inputEmail = ref(props.email);

watch(
    () => props.email,
    (v: string) => {
        inputEmail.value = v;
    },
);

const showPassword = ref(false);
const showPasswordConfirmation = ref(false);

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
                            class="bg-white rounded-3xl shadow-2xl w-full max-w-md relative pointer-events-auto max-h-[calc(100vh-32px)]"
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

                            <div class="py-6  overflow-y-auto scrollbar-hide px-4 sm:px-6">
                                <div class="flex shrink-0 items-center gap-2 justify-center mr-3 py-5">
                                    <img
                                        :src="asset('web/images/logo/logo.svg')"
                                        alt="Bylaa"
                                        class="h-10 shrink-0 object-contain"
                                    />
                                </div>
                                <h2 class="text-xxlarge font-medium text-black-light text-center">Reset password</h2>
                                <p class="text-nsmall text-gray-normal text-center">
                                    Please enter your new password below.
                                </p>

                                <Form
                                    v-bind="update.form()"
                                    :transform="(data) => ({ ...data, token, email: inputEmail })"
                                    :reset-on-success="['password', 'password_confirmation']"
                                    v-slot="{ errors, processing }"
                                    class=" w-80 mx-auto mt-3"
                                >
                                    <div class="grid gap-6">
                                        <div class="relative">
                                            <input
                                                id="reset-modal-email"
                                                name="email"
                                                type="email"
                                                autocomplete="email"
                                                v-model="inputEmail"
                                                readonly
                                                placeholder=" "
                                                class="block w-full appearance-none border-b-2 border-gray-lightest bg-transparent pb-0 pl-0 pr-0 pt-5 text-left indent-1 leading-tight text-black-light outline-none transition-colors peer placeholder:text-transparent focus:border-blue-500"
                                                :class="{ 'border-red-500 focus:border-red-500': errors.email }"
                                            />
                                            <label
                                                for="reset-modal-email"
                                                class="pointer-events-none absolute left-0 top-0 text-small text-grey-lighter transition-all duration-200 peer-placeholder-shown:top-6 peer-placeholder-shown:text-base peer-focus:top-2 peer-focus:text-sm"
                                                :class="{
                                                    'text-red-500 peer-focus:text-red-500': errors.email,
                                                }"
                                            >
                                                Email
                                            </label>
                                            <InputError :message="errors.email" />
                                        </div>

                                        <div class="relative">
                                            <input
                                                id="reset-modal-password"
                                                name="password"
                                                :type="showPassword ? 'text' : 'password'"
                                                autocomplete="new-password"
                                                autofocus
                                                placeholder=" "
                                                class="block w-full appearance-none border-b-2 border-gray-lightest bg-transparent pb-0 pt-8 text-left indent-1 leading-tight text-black-light outline-none transition-colors peer placeholder:text-transparent focus:border-blue-500"
                                                :class="{ 'border-red-500 focus:border-red-500': errors.password }"
                                            />
                                            <label
                                                for="reset-modal-password"
                                                class="pointer-events-none absolute left-0 top-0 text-small text-grey-lighter transition-all duration-200 peer-placeholder-shown:top-6 peer-placeholder-shown:text-base peer-focus:top-2 peer-focus:text-sm"
                                                :class="{
                                                    'text-red-500 peer-focus:text-red-500': errors.password,
                                                }"
                                            >
                                                Password
                                            </label>
                                            <button
                                                type="button"
                                                class="absolute right-1.5 top-6 text-gray-500 transition-colors hover:text-gray-700"
                                                @click="showPassword = !showPassword"
                                            >
                                                <svg
                                                    v-if="!showPassword"
                                                    class="h-5 w-5"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    viewBox="0 0 24 24"
                                                >
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                                                    />
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                                                    />
                                                </svg>
                                                <svg
                                                    v-else
                                                    class="h-5 w-5"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    viewBox="0 0 24 24"
                                                >
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"
                                                    />
                                                </svg>
                                            </button>
                                            <InputError :message="errors.password" />
                                        </div>

                                        <div class="relative">
                                            <input
                                                id="reset-modal-password-confirmation"
                                                name="password_confirmation"
                                                :type="showPasswordConfirmation ? 'text' : 'password'"
                                                autocomplete="new-password"
                                                placeholder=" "
                                                class="block w-full appearance-none border-b-2 border-gray-lightest bg-transparent pb-0 pl-0 pr-12 pt-8 text-left indent-1 leading-tight text-black-light outline-none transition-colors peer placeholder:text-transparent focus:border-blue-500"
                                                :class="{
                                                    'border-red-500 focus:border-red-500': errors.password_confirmation,
                                                }"
                                            />
                                            <label
                                                for="reset-modal-password-confirmation"
                                                class="pointer-events-none absolute left-0 top-0 text-small text-grey-lighter transition-all duration-200 peer-placeholder-shown:top-6 peer-placeholder-shown:text-base peer-focus:top-2 peer-focus:text-sm"
                                                :class="{
                                                    'text-red-500 peer-focus:text-red-500': errors.password_confirmation,
                                                }"
                                            >
                                                Confirm Password
                                            </label>
                                            <button
                                                type="button"
                                                class="absolute right-1.5 top-6 text-gray-500 transition-colors hover:text-gray-700"
                                                @click="showPasswordConfirmation = !showPasswordConfirmation"
                                            >
                                                <svg
                                                    v-if="!showPasswordConfirmation"
                                                    class="h-5 w-5"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    viewBox="0 0 24 24"
                                                >
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                                                    />
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                                                    />
                                                </svg>
                                                <svg
                                                    v-else
                                                    class="h-5 w-5"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    viewBox="0 0 24 24"
                                                >
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"
                                                    />
                                                </svg>
                                            </button>
                                            <InputError :message="errors.password_confirmation" />
                                        </div>

                                        <button
                                            type="submit"
                                            class="mt-2 flex w-full items-center justify-center gap-2 bgc-blue py-2 text-white rounded-sm font-medium transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                                            :disabled="processing"
                                            data-test="reset-password-button"
                                        >
                                            <ButtonLoader v-if="processing" class="shrink-0" />
                                            <span>Reset password</span>
                                        </button>

                                        <div class="flex items-center w-80 md:w-full mx-auto">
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
                                            <TextLink :href="login()" class="text-orange">log in</TextLink>
                                        </div>
                                    </div>
                                </Form>
                            </div>
                        </div>
                    </Transition>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>

<style scoped>
input:-webkit-autofill,
input:-webkit-autofill:hover,
input:-webkit-autofill:focus,
input:-webkit-autofill:active {
    -webkit-box-shadow: 0 0 0 30px transparent inset !important;
    box-shadow: 0 0 0 30px transparent inset !important;
    transition: background-color 5000s ease-in-out 0s;
}
</style>
