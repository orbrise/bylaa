<script setup lang="ts">
import InputError from '@/components/default/InputError.vue';
import TextLink from '@/components/default/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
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
</script>

<template>
    <WebLayout
        :show-search="false"
        :box="false"
        :hide-mobile-navigation="true"
        main-class="bg-[#f8fafc] py-10 md:py-16"
    >
        <Head title="Reset password" />

        <div class="mx-auto w-full max-w-md px-4">
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm md:p-8">
                <h1 class="text-2xl font-semibold text-gray-900">Reset password</h1>
                <p class="mt-2 text-sm text-gray-600">Please enter your new password below.</p>

                <Form
                    v-bind="update.form()"
                    :transform="(data) => ({ ...data, token, email })"
                    :reset-on-success="['password', 'password_confirmation']"
                    v-slot="{ errors, processing }"
                    class="mt-6"
                >
                    <div class="grid gap-6">
                        <div class="grid gap-2">
                            <Label for="email">Email</Label>
                            <Input
                                id="email"
                                type="email"
                                name="email"
                                autocomplete="email"
                                v-model="inputEmail"
                                class="mt-1 block w-full"
                                readonly
                            />
                            <InputError :message="errors.email" class="mt-2" />
                        </div>

                        <div class="grid gap-2">
                            <Label for="password">Password</Label>
                            <Input
                                id="password"
                                type="password"
                                name="password"
                                autocomplete="new-password"
                                class="mt-1 block w-full"
                                autofocus
                                placeholder="Password"
                            />
                            <InputError :message="errors.password" />
                        </div>

                        <div class="grid gap-2">
                            <Label for="password_confirmation">
                                Confirm Password
                            </Label>
                            <Input
                                id="password_confirmation"
                                type="password"
                                name="password_confirmation"
                                autocomplete="new-password"
                                class="mt-1 block w-full"
                                placeholder="Confirm password"
                            />
                            <InputError :message="errors.password_confirmation" />
                        </div>

                        <Button
                            type="submit"
                            class="mt-2 w-full"
                            :disabled="processing"
                            data-test="reset-password-button"
                        >
                            <Spinner v-if="processing" />
                            Reset password
                        </Button>

                        <div class="text-center text-sm text-muted-foreground">
                            Back to
                            <TextLink :href="login()">log in</TextLink>
                        </div>
                    </div>
                </Form>
                </div>
            </div>
    </WebLayout>
</template>
