<script setup lang="ts">
import InputError from '@/components/default/InputError.vue';
import TextLink from '@/components/default/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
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
        main-class="bg-[#f8fafc] py-10 md:py-16"
    >
        <Head title="Forgot password" />

        <div class="mx-auto w-full max-w-md px-4">
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm md:p-8">
                <h1 class="text-2xl font-semibold text-gray-900">Forgot password</h1>
                <p class="mt-2 text-sm text-gray-600">Enter your email to receive a password reset link.</p>

                <div
                    v-if="status"
                    class="mt-4 rounded-md border border-green-200 bg-green-50 px-3 py-2 text-sm font-medium text-green-700"
                >
                    {{ status }}
                </div>

                <Form v-bind="email.form()" v-slot="{ errors, processing }" class="mt-6">
                    <div class="grid gap-2">
                        <Label for="email">Email address</Label>
                        <Input
                            id="email"
                            type="email"
                            name="email"
                            autocomplete="off"
                            autofocus
                            placeholder="email@example.com"
                        />
                        <InputError :message="errors.email" />
                    </div>

                    <div class="mt-6 flex items-center justify-start">
                        <Button
                            class="w-full"
                            :disabled="processing"
                            data-test="email-password-reset-link-button"
                        >
                            <Spinner v-if="processing" />
                            Email password reset link
                        </Button>
                    </div>
                </Form>

                <div class="mt-6 space-x-1 text-center text-sm text-muted-foreground">
                    <span>Or, return to</span>
                    <TextLink :href="login()">log in</TextLink>
                </div>
            </div>
        </div>
    </WebLayout>
</template>
