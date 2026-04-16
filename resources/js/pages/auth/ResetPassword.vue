<script setup lang="ts">
import InputError from '@/components/default/InputError.vue';
import TextLink from '@/components/default/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import WebLayout from '@/layouts/WebLayout.vue';
import { login } from '@/routes';
import { update } from '@/routes/password';
import { Form, Head } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps<{
    token: string;
    email: string;
}>();

const inputEmail = ref(props.email);
const showPassword = ref(false);
const showPasswordConfirmation = ref(false);
</script>

<template>
    <WebLayout
        :show-search="false"
        :box="false"
        :hide-mobile-navigation="true"
        :show-navbar="false"
        main-class="py-10 md:py-16"
    >
        <Head title="Reset password" />

        <div class="mx-auto w-full max-w-md px-4">
            <div class="bg-white p-6 md:px-8 md:py-16">
                <h1 class="text-3xl font-semibold text-black-light text-center">Reset password</h1>
                <p class="mt-2 text-small text-black-light text-center">Please enter your new password below.</p>

                <Form
                    v-bind="update.form()"
                    :transform="(data) => ({ ...data, token, email: inputEmail })"
                    :reset-on-success="['password', 'password_confirmation']"
                    v-slot="{ errors, processing }"
                    class="mt-6"
                >
                    <div class="grid gap-6 ">
                        <!-- Email (readonly; same floating label pattern as RegisterForm email) -->
                        <div class="relative">
                            <input
                                id="email"
                                name="email"
                                type="email"
                                autocomplete="email"
                                v-model="inputEmail"
                                readonly
                                placeholder=" "
                                class="block w-full appearance-none border-b-2 border-gray-lightest bg-transparent pb-0 pl-0 pr-0 pt-5 text-left indent-1.5 leading-tight text-black-light outline-none transition-colors peer placeholder:text-transparent focus:border-blue-500"
                                :class="{ 'border-red-500 focus:border-red-500': errors.email }"
                            />
                            <label
                                for="email"
                                class="pointer-events-none absolute left-0 top-0 text-small text-grey-lighter transition-all duration-200 peer-placeholder-shown:top-6 peer-placeholder-shown:text-base peer-focus:top-2 peer-focus:text-sm"
                                :class="{ 'text-red-500 peer-focus:text-red-500': errors.email }"
                            >
                                Email
                            </label>
                            <InputError :message="errors.email" />
                        </div>

                        <!-- Password (same as RegisterForm.vue) -->
                        <div class="relative">
                            <input
                                id="password"
                                name="password"
                                :type="showPassword ? 'text' : 'password'"
                                autocomplete="new-password"
                                autofocus
                                placeholder=" "
                                class="block w-full appearance-none border-b-2 border-gray-lightest bg-transparent pb-0 pt-8 text-left indent-1.5 leading-tight text-black-light outline-none transition-colors peer placeholder:text-transparent focus:border-blue-500"
                                :class="{ 'border-red-500 focus:border-red-500': errors.password }"
                            />
                            <label
                                for="password"
                                class="pointer-events-none absolute left-0 top-0 text-small text-grey-lighter transition-all duration-200 peer-placeholder-shown:top-6 peer-placeholder-shown:text-base peer-focus:top-2 peer-focus:text-sm"
                                :class="{ 'text-red-500 peer-focus:text-red-500': errors.password }"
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
                                <svg v-else class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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

                        <!-- Confirm password (same as RegisterForm.vue) -->
                        <div class="relative">
                            <input
                                id="password_confirmation"
                                name="password_confirmation"
                                :type="showPasswordConfirmation ? 'text' : 'password'"
                                autocomplete="new-password"
                                placeholder=" "
                                class="block w-full appearance-none border-b-2 border-gray-lightest bg-transparent pb-0 pl-0 pr-12 pt-8 text-left indent-1.5 leading-tight text-black-light outline-none transition-colors peer placeholder:text-transparent focus:border-blue-500"
                                :class="{ 'border-red-500 focus:border-red-500': errors.password_confirmation }"
                            />
                            <label
                                for="password_confirmation"
                                class="pointer-events-none absolute left-0 top-0 text-small text-grey-lighter transition-all duration-200 peer-placeholder-shown:top-6 peer-placeholder-shown:text-base peer-focus:top-2 peer-focus:text-sm"
                                :class="{ 'text-red-500 peer-focus:text-red-500': errors.password_confirmation }"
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
                                <svg v-else class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                            class="mt-2 w-full bgc-blue text-white py-2 rounded-sm font-medium transition-colors  disabled:opacity-50 disabled:cursor-not-allowed"
                            :disabled="processing"
                            data-test="reset-password-button"
                        >
                            <Spinner v-if="processing" />
                            Reset password
                        </button>

                    <div class="flex items-center  w-80 md:w-full mx-auto ">
            <div class="flex-1 border-t-2 border-gray-lightest"></div>

            <span class="mx-3 text-large text-black-light bg-white">
                or
            </span>

            <div class="flex-1 border-t-2 border-gray-lightest"></div>
        </div>

                        <div class="text-center text-medium text-blue cursor-pointer -mt-2">
                            Back to
                            <TextLink :href="login()">log in</TextLink>
                        </div>
                    </div>
                </Form>
            </div>
        </div>
    </WebLayout>
</template>

<style scoped>
/* Override browser autofill background (same as RegisterForm.vue) */
input:-webkit-autofill,
input:-webkit-autofill:hover,
input:-webkit-autofill:focus,
input:-webkit-autofill:active {
    -webkit-box-shadow: 0 0 0 30px transparent inset !important;
    box-shadow: 0 0 0 30px transparent inset !important;
    transition: background-color 5000s ease-in-out 0s;
}
</style>
