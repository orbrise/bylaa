<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const emit = defineEmits<{
    close: [];
    success: [];
}>();

const showRecoveryInput = ref(false);
const code = ref('');
const recoveryCode = ref('');

const form = useForm({
    code: '',
    recovery_code: '',
});

const handleSubmit = () => {
    if (showRecoveryInput.value) {
        form.recovery_code = recoveryCode.value;
        form.code = '';
    } else {
        form.code = code.value;
        form.recovery_code = '';
    }

    form.post('/two-factor-challenge', {
        preserveScroll: true,
        onSuccess: () => {
            emit('success');
            form.reset();
            code.value = '';
            recoveryCode.value = '';
        },
        onError: (errors) => {
            console.log('2FA errors:', errors);
            // Clear codes on error
            if (!showRecoveryInput.value) {
                code.value = '';
            } else {
                recoveryCode.value = '';
            }
        },
    });
};

const toggleRecoveryMode = () => {
    showRecoveryInput.value = !showRecoveryInput.value;
    form.clearErrors();
    code.value = '';
    recoveryCode.value = '';
};
</script>

<template>
    <div class="space-y-6">
        <div class="text-center mb-6">
            <h2 class="text-2xlarge font-semibold text-slate-600 mb-2">
                {{ showRecoveryInput ? 'Recovery Code' : 'Authentication Code' }}
            </h2>
            <p class="text-small text-gray-600">
                {{
                    showRecoveryInput
                        ? 'Please confirm access to your account by entering one of your emergency recovery codes.'
                        : 'Enter the authentication code provided by your authenticator application.'
                }}
            </p>
        </div>

        <template v-if="!showRecoveryInput">
            <form @submit.prevent="handleSubmit" class="space-y-4">
                <div class="relative w-full sm:w-[75%] mx-auto">
                    <input
                        v-model="code"
                        type="text"
                        maxlength="6"
                        placeholder="000000"
                        autofocus
                        :disabled="form.processing"
                        class="block w-full text-center text-2xl tracking-widest pl-0 pr-0 pt-8 pb-0 leading-tight border-b-2 border-gray-300 focus:border-teal-500 outline-none transition-colors bg-transparent peer text-gray-700 placeholder-gray-300 appearance-none"
                        :class="{ 'border-red-500 focus:border-red-500': form.errors.code }"
                    />
                    <p v-if="form.errors.code" class="mt-1 text-sm text-red-600 text-center">
                        {{ form.errors.code }}
                    </p>
                </div>

                <button
                    type="submit"
                    :disabled="!code || code.length !== 6 || form.processing"
                    class="w-full sm:w-80 mx-auto flex justify-center bgc-aed-btn text-white py-3 rounded-lg font-semibold text-large hover:bgc-aed-btn transition-colors mb-3 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    <span v-if="form.processing">Verifying...</span>
                    <span v-else>Continue</span>
                </button>

                <div class="text-center text-sm text-gray-600">
                    <span>or you can </span>
                    <button
                        type="button"
                        @click="toggleRecoveryMode"
                        class="text-blue-600 hover:text-teal-700 underline font-medium"
                    >
                        login using a recovery code
                    </button>
                </div>
            </form>
        </template>

        <template v-else>
            <form @submit.prevent="handleSubmit" class="space-y-4">
                <div class="relative w-full sm:w-[75%] mx-auto">
                    <input
                        v-model="recoveryCode"
                        type="text"
                        placeholder="Enter recovery code"
                        autofocus
                        :disabled="form.processing"
                        class="block w-full text-left pl-0 pr-0 pt-8 pb-0 leading-tight border-b-2 border-gray-300 focus:border-teal-500 outline-none transition-colors bg-transparent peer text-gray-700 placeholder-gray-300 appearance-none"
                        :class="{ 'border-red-500 focus:border-red-500': form.errors.recovery_code }"
                    />
                    <p v-if="form.errors.recovery_code" class="mt-1 text-sm text-red-600">
                        {{ form.errors.recovery_code }}
                    </p>
                </div>

                <button
                    type="submit"
                    :disabled="!recoveryCode || form.processing"
                    class="w-full sm:w-80 mx-auto flex justify-center bgc-aed-btn text-white py-3 rounded-lg font-semibold text-large hover:bgc-aed-btn transition-colors mb-3 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    <span v-if="form.processing">Verifying...</span>
                    <span v-else>Continue</span>
                </button>

                <div class="text-center text-sm text-gray-600">
                    <span>or you can </span>
                    <button
                        type="button"
                        @click="toggleRecoveryMode"
                        class="text-blue-600 hover:text-teal-700 underline font-medium"
                    >
                        login using an authentication code
                    </button>
                </div>
            </form>
        </template>
    </div>
</template>

