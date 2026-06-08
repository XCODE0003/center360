<script setup lang="ts">
import { Head } from '@inertiajs/vue3'
import { ref } from 'vue'
import axios from 'axios'
import PublicNavigation from '@/components/PublicNavigation.vue'

const form = ref({
  name: '',
  email: '',
  phone: '',
  subject: '',
  message: '',
  type: 'general',
})

const isSubmitting = ref(false)
const successMessage = ref('')

const submitForm = async () => {
  isSubmitting.value = true
  try {
    const response = await axios.post('/api/v1/contact-messages', form.value)
    successMessage.value = response.data.message
    form.value = { name: '', email: '', phone: '', subject: '', message: '', type: 'general' }
  } finally {
    isSubmitting.value = false
  }
}
</script>

<template>
  <Head title="Контакты" />
  <PublicNavigation />
  
  <div class="min-h-screen bg-gray-50 py-20">
    <div class="mx-auto max-w-4xl px-6">
      <div class="text-center mb-16">
        <h1 class="text-5xl font-light text-gray-900 mb-8">
          Свяжитесь с нами
        </h1>
        <p class="text-gray-600 font-light">
          Работаем ежедневно 9:00–17:00 МСК
        </p>
      </div>

      <div class="grid gap-px md:grid-cols-3 mb-16">
        <a href="tel:+79995701280" class="bg-white p-8 text-center hover:bg-gray-50 transition-colors group">
          <div class="text-3xl mb-4 opacity-60 group-hover:opacity-100 transition-opacity">📞</div>
          <p class="text-sm text-gray-500 mb-2">Телефон</p>
          <p class="text-gray-900">+7 (999) 570-12-80</p>
        </a>
        <a href="mailto:centr_360_eco@bk.ru" class="bg-white p-8 text-center hover:bg-gray-50 transition-colors group">
          <div class="text-3xl mb-4 opacity-60 group-hover:opacity-100 transition-opacity">📧</div>
          <p class="text-sm text-gray-500 mb-2">Email</p>
          <p class="text-gray-900 break-all">centr_360_eco@bk.ru</p>
        </a>
        <a href="https://t.me/goldmerael" target="_blank" class="bg-white p-8 text-center hover:bg-gray-50 transition-colors group">
          <div class="text-3xl mb-4 opacity-60 group-hover:opacity-100 transition-opacity">💬</div>
          <p class="text-sm text-gray-500 mb-2">Telegram</p>
          <p class="text-gray-900">@goldmerael</p>
        </a>
      </div>

      <div class="bg-white p-12">
        <h2 class="text-3xl font-light mb-8">Задать вопрос</h2>
        <form class="space-y-6" @submit.prevent="submitForm">
          <div v-if="successMessage" class="rounded-lg bg-green-50 p-4 text-green-800 text-sm">
            {{ successMessage }}
          </div>

          <div class="grid gap-6 md:grid-cols-2">
            <div>
              <label class="block text-sm text-gray-600 mb-2">Имя *</label>
              <input v-model="form.name" type="text" required class="block w-full border-b border-gray-200 bg-transparent py-3 focus:border-gray-900 focus:outline-none" />
            </div>
            <div>
              <label class="block text-sm text-gray-600 mb-2">Email *</label>
              <input v-model="form.email" type="email" required class="block w-full border-b border-gray-200 bg-transparent py-3 focus:border-gray-900 focus:outline-none" />
            </div>
          </div>

          <div class="grid gap-6 md:grid-cols-2">
            <div>
              <label class="block text-sm text-gray-600 mb-2">Телефон</label>
              <input v-model="form.phone" type="tel" class="block w-full border-b border-gray-200 bg-transparent py-3 focus:border-gray-900 focus:outline-none" />
            </div>
            <div>
              <label class="block text-sm text-gray-600 mb-2">Тема</label>
              <input v-model="form.subject" type="text" class="block w-full border-b border-gray-200 bg-transparent py-3 focus:border-gray-900 focus:outline-none" />
            </div>
          </div>

          <div>
            <label class="block text-sm text-gray-600 mb-2">Сообщение *</label>
            <textarea v-model="form.message" rows="6" required class="block w-full border-b border-gray-200 bg-transparent py-3 focus:border-gray-900 focus:outline-none resize-none" />
          </div>

          <button type="submit" :disabled="isSubmitting" class="w-full py-4 bg-gray-900 text-white rounded-full hover:bg-gray-800 transition-all hover:scale-105">
            {{ isSubmitting ? 'Отправка...' : 'Отправить сообщение' }}
          </button>
        </form>
      </div>
    </div>
  </div>
</template>
