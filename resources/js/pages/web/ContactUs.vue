<template>
    <WebLayout :show-navbar="false" :show-search="false">
        <Head :title="pageTitle">
            <meta v-if="pageDescription" name="description" :content="pageDescription" />
            <meta v-if="pageKeywords" name="keywords" :content="pageKeywords" />
        </Head>
        <div class="container mx-auto px-4 py-7">
            <!-- Page Title -->
            <div class="mb-3 text-center">
                <h1 class="text-2xlarge font-medium text-black-dark">{{ pageTitle }}</h1>
            </div>

            <div class="mx-auto w-full">
                <div class="grid grid-cols-1 gap-8">
                    <!-- Left Column - Contact Form -->
                    <div class="space-y-6 py-8 bgc-main rounded-lg w-full max-w-5xl mx-auto px-4 md:px-0">
                        <div>
                            <h2 class="mb-2 text-xlarge font-medium text-black-dark text-center">Send us a message
                            </h2>
                            <p class="w-full max-w-lg mx-auto text-small text-black-dark text-center">
                                Do you have a question? A complaint? Or need any help to choose the right product from
                                Bylaa. Feel free to contact us.
                            </p>
                        </div>
                        <form @submit.prevent="submitForm" class="space-y-3">
                            <div class="flex flex-col md:flex-row justify-center items-center gap-4 md:gap-8">
                                <div class="w-full md:w-92">
                                    <input v-model="form.name" type="text" placeholder="Enter your name" required
                                        class="w-full rounded-sm border border-grey-lightest bg-white px-3 py-1.5 text-black-dark placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20" />
                                </div>

                                <div class="w-full md:w-92">
                                    <input v-model="form.enquiry" type="text" placeholder="Enquiry about" required
                                        class="w-full rounded-sm border border-grey-lightest bg-white px-3 py-1.5 text-black-dark placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20" />
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row justify-center items-center gap-4 md:gap-8">
                                <div class="w-full md:w-92">
                                    <input v-model="form.email" type="email" placeholder="Enter your email" required
                                        class="w-full rounded-sm border border-grey-lightest bg-white px-3 py-1.5 text-black-dark placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20" />
                                </div>
                                <div class="w-full md:w-92">
                                    <input v-model="form.phone" type="tel" placeholder="Enter your contact number"
                                        required
                                        class="w-full rounded-sm border border-grey-lightest bg-white px-3 py-1.5 text-black-dark placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20" />
                                </div>
                            </div>
                            <div class="w-full max-w-3xl mx-auto">
                                <textarea v-model="form.message" rows="6" placeholder="Enter your message" required
                                    class="w-full rounded-sm border border-grey-lightest bg-white px-4 py-2 text-black-dark placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 resize-none"></textarea>
                            </div>
                            <div class="flex my-2 px-4 md:px-0">
                                <button type="submit" :disabled="loading"
                                    class="w-full md:w-96 mx-auto rounded-sm bgc-light-purple py-2 font-medium text-white transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                                    <span v-if="!loading">Send a message</span>
                                    <span v-else>Sending...</span>
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Right Column - Contact Information -->
                    <div class="space-y-8 py-8 bgc-main rounded-lg w-full max-w-5xl mx-auto px-4 md:px-0">
                        <!-- Help Section -->
                        <div class="w-full max-w-3xl mx-auto">
                            <div>
                                <h2 class="mb-4 text-center text-xlarge font-medium text-black-dark">
                                    Hi! We are always here to help you.
                                </h2>

                                <div class="space-y-3">
                                    <!-- Hotline -->
                                    <div
                                        class="flex items-center gap-1 border border-grey-lightest   px-2 py-1 rounded-sm bg-white">
                                        <div class="flex h-12 w-12 items-center justify-center  ">
                                            <svg width="29" height="29" viewBox="0 0 29 29" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M27.0789 18.5526V14.2895C27.0789 12.6099 26.7481 10.9468 26.1054 9.39515C25.4627 7.84346 24.5206 6.43356 23.333 5.24595C22.1454 4.05834 20.7355 3.11627 19.1838 2.47354C17.6321 1.83081 15.969 1.5 14.2895 1.5C12.6099 1.5 10.9468 1.83081 9.39515 2.47354C7.84346 3.11627 6.43356 4.05834 5.24595 5.24595C4.05834 6.43356 3.11627 7.84346 2.47354 9.39515C1.83081 10.9468 1.5 12.6099 1.5 14.2895V18.5526"
                                                    stroke="#A9B2BE" stroke-width="3" stroke-linecap="round" />
                                                <path
                                                    d="M1.49918 18.5519V17.1309H0.078125V18.5519H1.49918ZM1.49918 19.973H5.76234V17.1309H1.49918V19.973ZM5.76234 19.973V24.2361H8.60444V19.973H5.76234ZM2.92023 24.2361V18.5519H0.078125V24.2361H2.92023ZM4.34128 25.6572C3.9644 25.6572 3.60295 25.5075 3.33645 25.241C3.06995 24.9745 2.92023 24.613 2.92023 24.2361H0.078125C0.078125 25.3668 0.527278 26.4511 1.32678 27.2506C2.12627 28.0501 3.21062 28.4993 4.34128 28.4993V25.6572ZM5.76234 24.2361C5.76234 24.613 5.61262 24.9745 5.34612 25.241C5.07962 25.5075 4.71817 25.6572 4.34128 25.6572V28.4993C5.47194 28.4993 6.55629 28.0501 7.35579 27.2506C8.15529 26.4511 8.60444 25.3668 8.60444 24.2361H5.76234ZM5.76234 19.973H8.60444C8.60444 19.2192 8.30501 18.4963 7.77201 17.9633C7.23901 17.4303 6.51611 17.1309 5.76234 17.1309V19.973ZM27.0781 18.5519H28.4992V17.1309H27.0781V18.5519ZM22.815 19.973H27.0781V17.1309H22.815V19.973ZM25.6571 18.5519V24.2361H28.4992V18.5519H25.6571ZM22.815 24.2361V19.973H19.9729V24.2361H22.815ZM24.236 25.6572C23.8591 25.6572 23.4977 25.5075 23.2312 25.241C22.9647 24.9745 22.815 24.613 22.815 24.2361H19.9729C19.9729 25.3668 20.422 26.4511 21.2215 27.2506C22.021 28.0501 23.1054 28.4993 24.236 28.4993V25.6572ZM25.6571 24.2361C25.6571 24.613 25.5074 24.9745 25.2409 25.241C24.9744 25.5075 24.6129 25.6572 24.236 25.6572V28.4993C25.3667 28.4993 26.451 28.0501 27.2505 27.2506C28.05 26.4511 28.4992 25.3668 28.4992 24.2361H25.6571ZM22.815 17.1309C22.0612 17.1309 21.3383 17.4303 20.8053 17.9633C20.2723 18.4963 19.9729 19.2192 19.9729 19.973H22.815V17.1309Z"
                                                    fill="#A9B2BE" />
                                            </svg>

                                        </div>
                                        <div class="leading-0">
                                            <p class="text-nsmall text-black-dark">Hotline:</p>
                                            <a href="tel:+971557648438"
                                                class="text-small text-black-light hover:text-blue">
                                                +971 55 764 8438
                                            </a>
                                        </div>
                                    </div>

                                    <!-- SMS / WhatsApp -->
                                    <div
                                        class="flex items-center gap-1 border border-grey-lightest px-2 py-1 rounded-sm bg-white ">
                                        <div class="flex h-12 w-12 items-center justify-center">
                                            <svg width="29" height="28" viewBox="0 0 29 28" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M8.72222 8.85294H20.2778M8.72222 14.7353H17.3889M23.1667 1.5C24.3159 1.5 25.4181 1.96481 26.2308 2.79218C27.0435 3.61954 27.5 4.74169 27.5 5.91176V17.6765C27.5 18.8465 27.0435 19.9687 26.2308 20.7961C25.4181 21.6234 24.3159 22.0882 23.1667 22.0882H15.9444L8.72222 26.5V22.0882H5.83333C4.68406 22.0882 3.58186 21.6234 2.7692 20.7961C1.95655 19.9687 1.5 18.8465 1.5 17.6765V5.91176C1.5 4.74169 1.95655 3.61954 2.7692 2.79218C3.58186 1.96481 4.68406 1.5 5.83333 1.5H23.1667Z"
                                                    stroke="#A9B2BE" stroke-width="3" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>

                                        </div>
                                        <div class="leading-0">
                                            <p class="text-nsmall text-black-dark">SMS / Whatsapp:</p>
                                            <a href="https://wa.me/971557648438" target="_blank"
                                                class="text-small  text-black-light hover:text-blue">
                                                +971 55 764 8438
                                            </a>
                                        </div>
                                    </div>

                                    <!-- Email -->
                                    <div
                                        class="flex items-center gap-1 border border-grey-lightest px-2 py-1 rounded-sm bg-white">
                                        <div class="flex h-12 w-12 items-center justify-center">
                                            <svg width="28" height="23" viewBox="0 0 28 23" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M28 2.875C28 1.29375 26.74 0 25.2 0H2.8C1.26 0 0 1.29375 0 2.875V20.125C0 21.7062 1.26 23 2.8 23H25.2C26.74 23 28 21.7062 28 20.125V2.875ZM25.2 2.875L14 10.0625L2.8 2.875H25.2ZM25.2 20.125H2.8V5.75L14 12.9375L25.2 5.75V20.125Z"
                                                    fill="#A9B2BE" />
                                            </svg>

                                        </div>
                                        <div class="leading-0">
                                            <p class="text-nsmall text-black-dark">Email:</p>
                                            <a href="mailto:support@bylaa.com"
                                                class="text-small text-black-light hover:text-blue">
                                                support@bylaa.com
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Connect with us Section -->
                            <div>
                                <h3 class="my-5 text-xlarge text-center font-medium text-black-dark">Connect with us
                                </h3>
                                <div class="flex gap-4 justify-center">
                                    <!-- Facebook -->
                                    <a href="https://www.facebook.com" target="_blank" rel="noopener noreferrer"
                                        class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#1877F2] text-white transition-opacity hover:opacity-90"
                                        aria-label="Facebook">
                                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                            <path
                                                d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z" />
                                        </svg>
                                    </a>

                                    <!-- Twitter/X -->
                                    <a href="https://www.twitter.com" target="_blank" rel="noopener noreferrer"
                                        class="flex h-10 w-10 items-center justify-center rounded-lg bg-black text-white transition-opacity hover:opacity-90"
                                        aria-label="Twitter">
                                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                            <path
                                                d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                                        </svg>
                                    </a>

                                    <!-- Instagram -->
                                    <a href="https://www.instagram.com" target="_blank" rel="noopener noreferrer"
                                        class="flex h-10 w-10 items-center justify-center rounded-lg bg-gradient-to-br from-[#F56040] via-[#E1306C] to-[#C13584] text-white transition-opacity hover:opacity-90"
                                        aria-label="Instagram">
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2"
                                            viewBox="0 0 24 24">
                                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
                                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
                                        </svg>
                                    </a>

                                    <!-- LinkedIn -->
                                    <a href="https://www.linkedin.com" target="_blank" rel="noopener noreferrer"
                                        class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#0A66C2] text-white transition-opacity hover:opacity-90"
                                        aria-label="LinkedIn">
                                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                            <path
                                                d="M4.98 3.5c0 1.381-1.11 2.5-2.48 2.5s-2.48-1.119-2.48-2.5c0-1.38 1.11-2.5 2.48-2.5s2.48 1.12 2.48 2.5zm.02 4.5h-5v16h5v-16zm7.482 0h-4.938v16h4.938v-8.399c0-4.67 6.029-5.052 6.029 0v8.399h4.939v-10.131c0-7.88-8.922-7.593-11.018-3.714v-2.155z" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </WebLayout>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'
import { Head, router, useForm } from '@inertiajs/vue3'
import WebLayout from '@/layouts/WebLayout.vue'
import { useRoute } from '@/composables/useRoute'
import { useSweetAlert } from '@/composables/useSweetAlert'

interface PageProps {
    id?: number
    title?: string
    slug?: string
    meta_title?: string | null
    meta_description?: string | null
    meta_keywords?: string | null
}

const props = withDefaults(defineProps<{ page?: PageProps | null }>(), { page: null })

const pageTitle = computed(() => props.page?.meta_title?.trim() || props.page?.title?.trim() || 'Contact Us - Bylaa')
const pageDescription = computed(() => props.page?.meta_description?.trim() || undefined)
const pageKeywords = computed(() => props.page?.meta_keywords?.trim() || undefined)

const { route } = useRoute()
const { success, error } = useSweetAlert()

const form = useForm({
    name: '',
    enquiry: '',
    email: '',
    phone: '',
    message: '',
})

const loading = ref(false)

const submitForm = () => {
    loading.value = true

    form.post(route('contact.submit'), {
        preserveScroll: true,
        onSuccess: () => {
            success('Your message has been sent successfully! We will get back to you soon.', 'Message Sent!')
            form.reset()
            loading.value = false
        },
        onError: () => {
            error('Failed to send message. Please check the form and try again.', 'Error')
            loading.value = false
        },
    })
}
</script>
