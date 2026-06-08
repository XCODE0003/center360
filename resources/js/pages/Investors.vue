<script setup lang="ts">
import { Head } from '@inertiajs/vue3'
import { ref } from 'vue'
import axios from 'axios'
import PublicNavigation from '@/components/PublicNavigation.vue'

const form = ref({
  name: '',
  company: '',
  email: '',
  phone: '',
  investment_amount: null,
  message: '',
})

const isSubmitting = ref(false)
const successMessage = ref('')
const errors = ref<Record<string, string[]>>({})

const submitForm = async () => {
  isSubmitting.value = true
  errors.value = {}
  successMessage.value = ''

  try {
    const response = await axios.post('/api/v1/investor-requests', form.value)
    successMessage.value = response.data.message
    form.value = { name: '', company: '', email: '', phone: '', investment_amount: null, message: '' }
  } catch (error: any) {
    if (error.response?.data?.errors) {
      errors.value = error.response.data.errors
    }
  } finally {
    isSubmitting.value = false
  }
}
</script>

<template>
  <Head title="Для инвесторов" />

  <PublicNavigation />

  <div class="min-h-screen bg-gray-50 py-20">
    <div class="mx-auto max-w-4xl px-6">
      <div class="text-center mb-16">
        <h1 class="text-5xl font-light text-gray-900 mb-4">
          Инвестируйте в рынок longevity
        </h1>
        <p class="text-xl text-gray-600 font-light">
          12% роста ежегодно
        </p>
      </div>

      <div class="space-y-px mb-16">
        <div class="bg-white p-12 hover:bg-gray-50 transition-colors">
          <h2 class="text-2xl font-light text-gray-900 mb-6">Экономика проекта</h2>
          <div class="space-y-3 text-gray-600">
            <p>ROI: 25–35% годовых (2029–2034)</p>
            <p>LTV: 45 000 ₽ (офлайн), 12 000 ₽/год (онлайн)</p>
            <p>CAC ≤ 3 000 ₽</p>
            <p>50 000+ пользователей к 2031 году</p>
          </div>
        </div>
      </div>

      <div class="bg-white p-12">
        <h2 class="text-3xl font-light text-gray-900 mb-8">Заявка инвестора</h2>
        <form class="space-y-6" @submit.prevent="submitForm">
          <div v-if="successMessage" class="rounded-lg bg-green-50 p-4 text-green-800 text-sm">
            {{ successMessage }}
          </div>

          <div>
            <label class="block text-sm text-gray-600 mb-2">Имя *</label>
            <input
              v-model="form.name"
              type="text"
              required
              class="block w-full border-b border-gray-200 bg-transparent py-3 text-gray-900 placeholder-gray-400 focus:border-gray-900 focus:outline-none focus:ring-0"
              placeholder="Иван Иванов"
            />
            <p v-if="errors.name" class="mt-2 text-sm text-red-600">{{ errors.name[0] }}</p>
          </div>

          <div>
            <label class="block text-sm text-gray-600 mb-2">Компания</label>
            <input
              v-model="form.company"
              type="text"
              class="block w-full border-b border-gray-200 bg-transparent py-3 text-gray-900 placeholder-gray-400 focus:border-gray-900 focus:outline-none focus:ring-0"
              placeholder="ООО «Инвестиции»"
            />
          </div>

          <div>
            <label class="block text-sm text-gray-600 mb-2">Email *</label>
            <input
              v-model="form.email"
              type="email"
              required
              class="block w-full border-b border-gray-200 bg-transparent py-3 text-gray-900 placeholder-gray-400 focus:border-gray-900 focus:outline-none focus:ring-0"
              placeholder="ivan@example.com"
            />
            <p v-if="errors.email" class="mt-2 text-sm text-red-600">{{ errors.email[0] }}</p>
          </div>

          <div>
            <label class="block text-sm text-gray-600 mb-2">Телефон *</label>
            <input
              v-model="form.phone"
              type="tel"
              required
              class="block w-full border-b border-gray-200 bg-transparent py-3 text-gray-900 placeholder-gray-400 focus:border-gray-900 focus:outline-none focus:ring-0"
              placeholder="+7 (999) 123-45-67"
            />
            <p v-if="errors.phone" class="mt-2 text-sm text-red-600">{{ errors.phone[0] }}</p>
          </div>

          <div>
            <label class="block text-sm text-gray-600 mb-2">Сумма инвестиций (₽)</label>
            <input
              v-model.number="form.investment_amount"
              type="number"
              class="block w-full border-b border-gray-200 bg-transparent py-3 text-gray-900 placeholder-gray-400 focus:border-gray-900 focus:outline-none focus:ring-0"
              placeholder="1000000"
            />
          </div>

          <div>
            <label class="block text-sm text-gray-600 mb-2">Сообщение</label>
            <textarea
              v-model="form.message"
              rows="4"
              class="block w-full border-b border-gray-200 bg-transparent py-3 text-gray-900 placeholder-gray-400 focus:border-gray-900 focus:outline-none focus:ring-0 resize-none"
              placeholder="Расскажите о ваших интересах..."
            />
          </div>

          <button
            type="submit"
            :disabled="isSubmitting"
            class="w-full py-4 bg-gray-900 text-white rounded-full hover:bg-gray-800 disabled:opacity-50 transition-all hover:scale-105 disabled:hover:scale-100"
          >
            {{ isSubmitting ? 'Отправка...' : 'Получить финансовую модель' }}
          </button>
        </form>
      </div>
    </div>
  </div>
</template>
