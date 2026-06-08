<script setup lang="ts">
import { Head } from '@inertiajs/vue3'
import PublicNavigation from '@/components/PublicNavigation.vue'
</script>

<template>
  <Head title="Обо мне" />
  <PublicNavigation />
  
  <div class="min-h-screen bg-gray-50 py-20">
    <div class="mx-auto max-w-4xl px-6">
      <div class="text-center mb-16">
        <h1 class="text-5xl font-light text-gray-900 mb-4">
          Татьяна Панькова
        </h1>
        <p class="text-xl text-gray-600 font-light">
          Эксперт в естественном омоложении и личностном развитии
        </p>
      </div>

      <div class="space-y-px">
        <div class="bg-white p-12">
          <h2 class="text-2xl font-light mb-6">Профессиональная база</h2>
          <div class="space-y-3 text-gray-600">
            <p>Высшее медицинское сестринское образование</p>
            <p>Профессиональная переподготовка в области психологического консультирования</p>
            <p>Сертификация по фейспластике</p>
            <p>Экспертиза в остеофасциальной пластике</p>
            <p>Навыки косметолога-эстетиста</p>
          </div>
        </div>

        <div class="bg-white p-12">
          <h2 class="text-2xl font-light mb-8">Подход и методы работы</h2>
          <div class="grid gap-8 md:grid-cols-3">
            <div>
              <h3 class="font-medium mb-3">Медицинская точность</h3>
              <p class="text-sm text-gray-600 leading-relaxed">
                Техники с учётом анатомии и физиологических особенностей
              </p>
            </div>
            <div>
              <h3 class="font-medium mb-3">Эстетическая эффективность</h3>
              <p class="text-sm text-gray-600 leading-relaxed">
                Видимые результаты: снижение отечности, повышение тонуса кожи
              </p>
            </div>
            <div>
              <h3 class="font-medium mb-3">Коучинговая поддержка</h3>
              <p class="text-sm text-gray-600 leading-relaxed">
                От постановки цели до формирования устойчивых привычек
              </p>
            </div>
          </div>
        </div>

        <div class="bg-white p-12">
          <h2 class="text-2xl font-light mb-8">Что предлагаю</h2>
          <div class="space-y-6">
            <div class="border-l-2 border-gray-900 pl-6">
              <h3 class="font-medium mb-2">Персональные программы</h3>
              <p class="text-sm text-gray-600">Фейспластика и остеофасциальные практики</p>
            </div>
            <div class="border-l-2 border-gray-200 pl-6">
              <h3 class="font-medium mb-2">Консультации</h3>
              <p class="text-sm text-gray-600">Естественное омоложение без инъекций</p>
            </div>
            <div class="border-l-2 border-gray-200 pl-6">
              <h3 class="font-medium mb-2">Коучинговое сопровождение</h3>
              <p class="text-sm text-gray-600">Закрепление результатов и формирование привычек</p>
            </div>
            <div class="border-l-2 border-gray-200 pl-6">
              <h3 class="font-medium mb-2">Обучающие курсы</h3>
              <p class="text-sm text-gray-600">От базовых техник до углублённых методик</p>
            </div>
          </div>
        </div>
      </div>

      <div class="mt-12 bg-gray-900 text-white p-12 text-center rounded-2xl">
        <h2 class="text-3xl font-light mb-4">Готовы начать?</h2>
        <p class="text-gray-400 mb-8">Запишитесь на консультацию</p>
        <a href="/contact" class="inline-block px-10 py-4 bg-white text-gray-900 rounded-full hover:bg-gray-100 transition-all hover:scale-105">
          Связаться со мной
        </a>
      </div>
    </div>
  </div>
</template>
