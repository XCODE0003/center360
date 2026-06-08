<script setup lang="ts">
import { Head } from '@inertiajs/vue3'
import { ref } from 'vue'
import axios from 'axios'
import PublicNavigation from '@/components/PublicNavigation.vue'

const form = ref({
  name: '',
  academic_degree: '',
  expertise_area: '',
  email: '',
  phone: '',
  research_interests: '',
  message: '',
})

const isSubmitting = ref(false)
const successMessage = ref('')

const submitForm = async () => {
  isSubmitting.value = true
  try {
    const response = await axios.post('/api/v1/expert-requests', form.value)
    successMessage.value = response.data.message
    form.value = { name: '', academic_degree: '', expertise_area: '', email: '', phone: '', research_interests: '', message: '' }
  } finally {
    isSubmitting.value = false
  }
}
</script>

<template>
  <Head title="Для экспертов" />
  <PublicNavigation />
  
  <div class="min-h-screen bg-gray-50 py-20">
    <div class="mx-auto max-w-4xl px-6">
      <div class="text-center mb-16">
        <h1 class="text-5xl font-light text-gray-900 mb-4">
          Присоединяйтесь к научной революции
        </h1>
        <p class="text-xl text-gray-600 font-light">
          В области омоложения и геронтологии
        </p>
      </div>

      <div class="grid gap-px md:grid-cols-2 mb-16">
        <div class="bg-white p-12">
          <h3 class="text-xl font-light mb-4">Наши исследования</h3>
          <p class="text-gray-600 text-sm leading-relaxed">Биомаркеры старения, эпигенетика, нейропластичность</p>
        </div>
        <div class="bg-white p-12">
          <h3 class="text-xl font-light mb-4">Партнёры</h3>
          <p class="text-gray-600 text-sm leading-relaxed">РАН, МГМУ им. Сеченова, Salk Institute</p>
        </div>
      </div>

      <div class="bg-white p-12">
        <h2 class="text-3xl font-light mb-8">Заявка эксперта</h2>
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
              <label class="block text-sm text-gray-600 mb-2">Учёная степень</label>
              <input v-model="form.academic_degree" type="text" class="block w-full border-b border-gray-200 bg-transparent py-3 focus:border-gray-900 focus:outline-none" />
            </div>
          </div>

          <div>
            <label class="block text-sm text-gray-600 mb-2">Область экспертизы *</label>
            <input v-model="form.expertise_area" type="text" required class="block w-full border-b border-gray-200 bg-transparent py-3 focus:border-gray-900 focus:outline-none" />
          </div>

          <div class="grid gap-6 md:grid-cols-2">
            <div>
              <label class="block text-sm text-gray-600 mb-2">Email *</label>
              <input v-model="form.email" type="email" required class="block w-full border-b border-gray-200 bg-transparent py-3 focus:border-gray-900 focus:outline-none" />
            </div>
            <div>
              <label class="block text-sm text-gray-600 mb-2">Телефон *</label>
              <input v-model="form.phone" type="tel" required class="block w-full border-b border-gray-200 bg-transparent py-3 focus:border-gray-900 focus:outline-none" />
            </div>
          </div>

          <div>
            <label class="block text-sm text-gray-600 mb-2">Научные интересы</label>
            <textarea v-model="form.research_interests" rows="3" class="block w-full border-b border-gray-200 bg-transparent py-3 focus:border-gray-900 focus:outline-none resize-none" />
          </div>

          <button type="submit" :disabled="isSubmitting" class="w-full py-4 bg-gray-900 text-white rounded-full hover:bg-gray-800 transition-all hover:scale-105">
            {{ isSubmitting ? 'Отправка...' : 'Обсудить проект' }}
          </button>
        </form>
      </div>
    </div>
  </div>
</template>
