<template>
  <WebLayout :show-navbar="false" :show-search="false">
    <Head title="Contact Us - Bylaa" />
    <meta name="description" content="Get in touch with Bylaa. Contact information and support details." />

    <div class="container mx-auto px-4 py-8">
      <!-- Page Title -->
      <div class="mb-8 text-center">
        <h1 class="text-3xl font-bold text-gray-900">Contact Us</h1>
      </div>

      <div class="mx-auto max-w-6xl">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
          <!-- Left Column - Contact Form -->
          <div class="space-y-6">
            <div>
              <h2 class="mb-2 text-2xl font-semibold text-gray-900">Send us a message</h2>
              <p class="text-gray-600">
                Do you have a question? A complaint? Or need any help to choose the right product from Bylaa. Feel free to contact us.
              </p>
            </div>

            <form @submit.prevent="submitForm" class="space-y-4">
              <div>
                <input
                  v-model="form.name"
                  type="text"
                  placeholder="Enter your name"
                  required
                  class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20"
                />
              </div>

              <div>
                <input
                  v-model="form.enquiry"
                  type="text"
                  placeholder="Enquiry about"
                  required
                  class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20"
                />
              </div>

              <div>
                <input
                  v-model="form.email"
                  type="email"
                  placeholder="Enter your email"
                  required
                  class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20"
                />
              </div>

              <div>
                <input
                  v-model="form.phone"
                  type="tel"
                  placeholder="Enter your contact number"
                  required
                  class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20"
                />
              </div>

              <div>
                <textarea
                  v-model="form.message"
                  rows="6"
                  placeholder="Enter your message"
                  required
                  class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 resize-none"
                ></textarea>
              </div>

              <button
                type="submit"
                :disabled="loading"
                class="w-full rounded-lg bg-purple-600 px-6 py-3 font-medium text-white transition-colors hover:bg-purple-700 disabled:opacity-50 disabled:cursor-not-allowed"
              >
                <span v-if="!loading">Send a message</span>
                <span v-else>Sending...</span>
              </button>
            </form>
          </div>

          <!-- Right Column - Contact Information -->
          <div class="space-y-8">
            <!-- Help Section -->
            <div>
              <h2 class="mb-4 text-2xl font-semibold text-gray-900">
                Hi! We are always here to help you.
              </h2>

              <div class="space-y-4">
                <!-- Hotline -->
                <div class="flex items-center gap-4">
                  <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-blue-100">
                    <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                  </div>
                  <div>
                    <p class="text-sm text-gray-600">Hotline:</p>
                    <a href="tel:+971557648438" class="text-lg font-medium text-gray-900 hover:text-brand-600">
                      +971 55 764 8438
                    </a>
                  </div>
                </div>

                <!-- SMS / WhatsApp -->
                <div class="flex items-center gap-4">
                  <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-green-100">
                    <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                  </div>
                  <div>
                    <p class="text-sm text-gray-600">SMS / Whatsapp:</p>
                    <a href="https://wa.me/971557648438" target="_blank" class="text-lg font-medium text-gray-900 hover:text-brand-600">
                      +971 55 764 8438
                    </a>
                  </div>
                </div>

                <!-- Email -->
                <div class="flex items-center gap-4">
                  <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-purple-100">
                    <svg class="h-6 w-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                  </div>
                  <div>
                    <p class="text-sm text-gray-600">Email:</p>
                    <a href="mailto:support@bylaa.com" class="text-lg font-medium text-gray-900 hover:text-brand-600">
                      support@bylaa.com
                    </a>
                  </div>
                </div>
              </div>
            </div>

            <!-- Connect with us Section -->
            <div>
              <h3 class="mb-4 text-xl font-semibold text-gray-900">Connect with us</h3>
              <div class="flex gap-4">
                <!-- Facebook -->
                <a
                  href="https://www.facebook.com"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="flex h-12 w-12 items-center justify-center rounded-lg bg-[#1877F2] text-white transition-opacity hover:opacity-90"
                  aria-label="Facebook"
                >
                  <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z" />
                  </svg>
                </a>

                <!-- Twitter/X -->
                <a
                  href="https://www.twitter.com"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="flex h-12 w-12 items-center justify-center rounded-lg bg-black text-white transition-opacity hover:opacity-90"
                  aria-label="Twitter"
                >
                  <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                  </svg>
                </a>

                <!-- Instagram -->
                <a
                  href="https://www.instagram.com"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="flex h-12 w-12 items-center justify-center rounded-lg bg-gradient-to-br from-[#F56040] via-[#E1306C] to-[#C13584] text-white transition-opacity hover:opacity-90"
                  aria-label="Instagram"
                >
                  <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
                    <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                    <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
                  </svg>
                </a>

                <!-- LinkedIn -->
                <a
                  href="https://www.linkedin.com"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="flex h-12 w-12 items-center justify-center rounded-lg bg-[#0A66C2] text-white transition-opacity hover:opacity-90"
                  aria-label="LinkedIn"
                >
                  <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M4.98 3.5c0 1.381-1.11 2.5-2.48 2.5s-2.48-1.119-2.48-2.5c0-1.38 1.11-2.5 2.48-2.5s2.48 1.12 2.48 2.5zm.02 4.5h-5v16h5v-16zm7.482 0h-4.938v16h4.938v-8.399c0-4.67 6.029-5.052 6.029 0v8.399h4.939v-10.131c0-7.88-8.922-7.593-11.018-3.714v-2.155z" />
                  </svg>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </WebLayout>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { Head, router, useForm } from '@inertiajs/vue3'
import WebLayout from '@/layouts/WebLayout.vue'
import { useRoute } from '@/composables/useRoute'
import { useSweetAlert } from '@/composables/useSweetAlert'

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

