<script setup lang="ts">
import { Head } from '@inertiajs/vue3'
import { ref } from 'vue'
import axios from 'axios'
import PublicNavigation from '@/components/PublicNavigation.vue'

defineProps<{
  programs: Array<any>
}>()

const selectedProgram = ref(null)
const showModal = ref(false)

const form = ref({
  program_id: null,
  name: '',
  email: '',
  phone: '',
  selected_tier: '',
  notes: '',
})

const isSubmitting = ref(false)
const successMessage = ref('')

const formatPrice = (price: unknown): string => {
  if (price === null || price === undefined || price === '') {
    return '—'
  }

  const numericPrice = Number(price)

  if (Number.isNaN(numericPrice)) {
    return '—'
  }

  return numericPrice.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ')
}

const openModal = (program: any) => {
  selectedProgram.value = program
  form.value.program_id = program.id
  showModal.value = true
}

const submitEnrollment = async () => {
  isSubmitting.value = true
  try {
    const response = await axios.post('/api/v1/enrollments', form.value)
    successMessage.value = response.data.message
    showModal.value = false
    form.value = { program_id: null, name: '', email: '', phone: '', selected_tier: '', notes: '' }
  } finally {
    isSubmitting.value = false
  }
}
</script>

<template>
  <Head title="Программы" />
  <PublicNavigation />
  
  <div class="min-h-screen bg-gray-50 py-20">
    <div class="mx-auto max-w-6xl px-6">
      <div class="text-center mb-20">
        <h1 class="text-5xl font-light text-gray-900">
          Выберите свой путь к омоложению
        </h1>
      </div>

      <div v-if="successMessage" class="mb-8 rounded-lg bg-green-50 p-4 text-green-800 text-center">
        {{ successMessage }}
      </div>

      <div class="grid gap-12 md:grid-cols-2">
        <div v-for="program in programs" :key="program.id" class="bg-white p-12 hover:shadow-lg transition-shadow">
          <div class="mb-6">
            <span class="text-xs text-gray-500 uppercase tracking-wide">
              {{ program.duration_months }} месяцев
            </span>
          </div>
          
          <h2 class="text-3xl font-light text-gray-900 mb-4">
            {{ program.title }}
          </h2>
          
          <p class="text-gray-600 mb-8 leading-relaxed">
            {{ program.description }}
          </p>

          <div class="mb-8 space-y-2">
            <p class="text-sm text-gray-500 mb-3">Включено:</p>
            <div v-for="item in program.included_items" :key="item" class="flex items-start gap-2 text-sm text-gray-600">
              <span class="mt-1">—</span>
              <span>{{ item }}</span>
            </div>
          </div>

          <div class="mb-8 space-y-3">
            <p class="text-sm text-gray-500 mb-3">Тарифы:</p>
            <div v-for="(tier, key) in program.pricing" :key="key" class="flex justify-between items-center py-2 border-b border-gray-100">
              <span class="text-sm text-gray-900">{{ tier.name }}</span>
              <span class="font-medium">{{ formatPrice(tier.price) }} ₽</span>
            </div>
          </div>

          <button
            @click="openModal(program)"
            class="w-full py-4 bg-gray-900 text-white rounded-full hover:bg-gray-800 transition-all hover:scale-105"
          >
            Записаться
          </button>
        </div>
      </div>
    </div>

    <!-- Modal -->
    <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-6" @click.self="showModal = false">
      <div class="max-w-lg w-full bg-white rounded-2xl p-12">
        <h2 class="text-3xl font-light mb-8">Запись на программу</h2>
        <form class="space-y-6" @submit.prevent="submitEnrollment">
          <div>
            <label class="block text-sm text-gray-600 mb-2">Имя *</label>
            <input v-model="form.name" type="text" required class="block w-full border-b border-gray-200 bg-transparent py-3 focus:border-gray-900 focus:outline-none" />
          </div>
          <div>
            <label class="block text-sm text-gray-600 mb-2">Email *</label>
            <input v-model="form.email" type="email" required class="block w-full border-b border-gray-200 bg-transparent py-3 focus:border-gray-900 focus:outline-none" />
          </div>
          <div>
            <label class="block text-sm text-gray-600 mb-2">Телефон *</label>
            <input v-model="form.phone" type="tel" required class="block w-full border-b border-gray-200 bg-transparent py-3 focus:border-gray-900 focus:outline-none" />
          </div>
          <div>
            <label class="block text-sm text-gray-600 mb-2">Тариф</label>
            <select v-model="form.selected_tier" class="block w-full border-b border-gray-200 bg-transparent py-3 focus:border-gray-900 focus:outline-none">
              <option value="">Выберите тариф</option>
              <option value="basic">Базовый</option>
              <option value="optimal">Оптимальный</option>
              <option value="premium">Премиум</option>
              <option value="full">Полная программа</option>
            </select>
          </div>
          <div class="flex gap-4">
            <button type="button" @click="showModal = false" class="flex-1 py-4 border border-gray-300 text-gray-900 rounded-full hover:border-gray-900 transition-colors">
              Отмена
            </button>
            <button type="submit" :disabled="isSubmitting" class="flex-1 py-4 bg-gray-900 text-white rounded-full hover:bg-gray-800 transition-all">
              {{ isSubmitting ? 'Отправка...' : 'Отправить' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>
