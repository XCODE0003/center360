<script setup lang="ts">
import { Head } from '@inertiajs/vue3'
import PublicNavigation from '@/components/PublicNavigation.vue'
</script>

<template>
  <Head title="Партнёрства" />
  <PublicNavigation />
  
  <div class="min-h-screen bg-gray-50 py-20">
    <div class="mx-auto max-w-5xl px-6">
      <div class="text-center mb-20">
        <h1 class="text-5xl font-light text-gray-900">
          Вместе мы создаём будущее здоровья
        </h1>
      </div>

      <div class="mb-20">
        <h2 class="text-3xl font-light mb-12 text-center">Ключевые партнёры</h2>
        <div class="grid gap-px md:grid-cols-2">
          <div class="bg-white p-12 hover:bg-gray-50 transition-colors">
            <h3 class="text-xl font-medium mb-3">IT BRAIN</h3>
            <p class="text-sm text-gray-600">Технологический партнёр</p>
          </div>
          <div class="bg-white p-12 hover:bg-gray-50 transition-colors">
            <h3 class="text-xl font-medium mb-3">Семейное единство</h3>
            <p class="text-sm text-gray-600">Партнёр по образовательным программам</p>
          </div>
          <div class="bg-white p-12 hover:bg-gray-50 transition-colors">
            <h3 class="text-xl font-medium mb-3">Сила мозга</h3>
            <p class="text-sm text-gray-600">Нейропластичность и когнитивное здоровье</p>
          </div>
          <div class="bg-white p-12 hover:bg-gray-50 transition-colors">
            <h3 class="text-xl font-medium mb-3">Код женщины</h3>
            <p class="text-sm text-gray-600">Женское здоровье и омоложение</p>
          </div>
        </div>
      </div>

      <div class="bg-white p-12">
        <h2 class="text-3xl font-light mb-8">Как стать партнёром</h2>
        <div class="space-y-6">
          <div>
            <h3 class="font-medium mb-3">Формы сотрудничества:</h3>
            <div class="space-y-2 text-gray-600">
              <p>Ко-брендинговые программы</p>
              <p>Интеграция сервисов</p>
              <p>Совместные исследования</p>
            </div>
          </div>
          <div class="pt-6">
            <a href="/contact" class="inline-block px-10 py-4 bg-gray-900 text-white rounded-full hover:bg-gray-800 transition-all hover:scale-105">
              Обсудить партнёрство
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
