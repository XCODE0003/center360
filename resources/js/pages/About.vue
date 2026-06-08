<script setup lang="ts">
import { Head } from '@inertiajs/vue3'
import PublicNavigation from '@/components/PublicNavigation.vue'
</script>

<template>
  <Head title="О проекте" />
  <PublicNavigation />
  
  <div class="min-h-screen bg-gray-50 py-20">
    <div class="mx-auto max-w-4xl px-6">
      <div class="text-center mb-20">
        <h1 class="text-5xl font-light text-gray-900">
          Как мы меняем правила игры
        </h1>
      </div>

      <div class="space-y-px">
        <div class="bg-white p-12">
          <h2 class="text-2xl font-light mb-6">Суть прорыва</h2>
          <p class="text-gray-600 leading-relaxed">
            Мы переходим от лечения симптомов к управлению механизмами старения через создание 
            цифрового двойника здоровья и персонализированных программ омоложения.
          </p>
        </div>

        <div class="bg-white p-12">
          <h2 class="text-2xl font-light mb-8">4 блока экосистемы</h2>
          <div class="grid gap-8 md:grid-cols-2">
            <div>
              <h3 class="font-medium mb-2">Лаборатория</h3>
              <p class="text-sm text-gray-600">Анализ биомаркеров старения</p>
            </div>
            <div>
              <h3 class="font-medium mb-2">Цифровой хаб</h3>
              <p class="text-sm text-gray-600">ИИ-аватар и персональные рекомендации</p>
            </div>
            <div>
              <h3 class="font-medium mb-2">Клиника</h3>
              <p class="text-sm text-gray-600">Медицинское сопровождение</p>
            </div>
            <div>
              <h3 class="font-medium mb-2">Образование</h3>
              <p class="text-sm text-gray-600">Обучающие программы</p>
            </div>
          </div>
        </div>

        <div class="bg-white p-12">
          <h2 class="text-2xl font-light mb-6">Технологии</h2>
          <div class="space-y-3 text-gray-600">
            <p>ИИ-аватар для персонализированных рекомендаций</p>
            <p>Блокчейн для безопасного хранения данных</p>
            <p>AR/VR для визуализации прогресса</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
