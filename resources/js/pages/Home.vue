<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import PublicNavigation from '@/components/PublicNavigation.vue'

const features = [
  {
    title: '92% точности',
    description: 'Карта старения на основе лабораторных данных к 2027 году',
    icon: '🎯',
  },
  {
    title: 'ИИ-аватар 24/7',
    description: 'Адаптирует рекомендации к вашим потребностям к 2028 году',
    icon: '🤖',
  },
  {
    title: '50 000+ пользователей',
    description: 'Прогноз на 2031 год',
    icon: '👥',
  },
]

const ecosystemBlocks = [
  { title: 'Лаборатория', description: 'Биомаркеры и анализы' },
  { title: 'Цифровой хаб', description: 'ИИ-аватар и персональные рекомендации' },
  { title: 'Клиника', description: 'Медицинское сопровождение' },
  { title: 'Образование', description: 'Обучающие программы' },
]
</script>

<template>
  <Head title="Центр омоложения 360°" />

  <div class="min-h-screen bg-gray-50">
    <PublicNavigation />

    <!-- Hero Section -->
    <div class="relative py-32">
      <div class="mx-auto max-w-4xl px-6 text-center">
        <h1 class="text-6xl font-light tracking-tight text-gray-900 sm:text-7xl">
          Центр омоложения 360°
        </h1>
        <p class="mx-auto mt-8 max-w-2xl text-xl text-gray-600 font-light leading-relaxed">
          Наука + технологии + персонализация = радикальное продление качества жизни
        </p>
        <div class="mt-12 flex flex-wrap items-center justify-center gap-4">
          <Link
            href="/programs"
            class="px-8 py-4 bg-gray-900 text-white rounded-full hover:bg-gray-800 transition-all hover:scale-105"
          >
            Записаться на программу
          </Link>
          <Link
            href="/investors"
            class="px-8 py-4 border border-gray-300 text-gray-900 rounded-full hover:border-gray-900 transition-all"
          >
            Для инвесторов
          </Link>
          <Link
            href="/experts"
            class="px-8 py-4 border border-gray-300 text-gray-900 rounded-full hover:border-gray-900 transition-all"
          >
            Для экспертов
          </Link>
        </div>
      </div>
    </div>

    <!-- Features Section -->
    <div class="py-32 bg-white">
      <div class="mx-auto max-w-6xl px-6">
        <h2 class="text-4xl font-light text-center text-gray-900 mb-20">
          Почему это работает
        </h2>
        <div class="grid gap-12 lg:grid-cols-3">
          <div
            v-for="feature in features"
            :key="feature.title"
            class="text-center group"
          >
            <div class="mb-6 text-5xl opacity-60 group-hover:opacity-100 transition-opacity">
              {{ feature.icon }}
            </div>
            <h3 class="text-xl font-medium text-gray-900 mb-3">
              {{ feature.title }}
            </h3>
            <p class="text-gray-600 leading-relaxed">
              {{ feature.description }}
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- Ecosystem Blocks -->
    <div class="py-32 bg-gray-50">
      <div class="mx-auto max-w-6xl px-6">
        <h2 class="text-4xl font-light text-center text-gray-900 mb-20">
          4 блока экосистемы
        </h2>
        <div class="grid gap-px sm:grid-cols-2">
          <div
            v-for="block in ecosystemBlocks"
            :key="block.title"
            class="bg-white p-12 hover:bg-gray-50 transition-colors group"
          >
            <h3 class="text-xl font-medium text-gray-900 mb-3 group-hover:text-gray-600 transition-colors">
              {{ block.title }}
            </h3>
            <p class="text-gray-600 leading-relaxed">
              {{ block.description }}
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- CTA Section -->
    <div class="bg-gray-900 py-32">
      <div class="mx-auto max-w-4xl px-6 text-center">
        <h2 class="text-5xl font-light text-white mb-6">
          Готовы начать путь к омоложению?
        </h2>
        <p class="text-xl text-gray-400 mb-12 font-light">
          Выберите программу, которая подходит именно вам
        </p>
        <Link
          href="/programs"
          class="inline-block px-10 py-4 bg-white text-gray-900 rounded-full hover:bg-gray-100 transition-all hover:scale-105"
        >
          Посмотреть программы
        </Link>
      </div>
    </div>

    <!-- Footer -->
    <footer class="border-t border-gray-200 bg-white py-20">
      <div class="mx-auto max-w-6xl px-6">
        <div class="grid gap-12 md:grid-cols-4 mb-16">
          <div class="md:col-span-2">
            <h3 class="text-2xl font-light text-gray-900 mb-4">
              Центр 360°
            </h3>
            <p class="text-gray-600 font-light">
              Экосистема активного долголетия
            </p>
          </div>
          <div>
            <h4 class="text-sm font-medium text-gray-900 mb-4">Навигация</h4>
            <ul class="space-y-3 text-sm">
              <li><Link href="/about" class="text-gray-600 hover:text-gray-900">О проекте</Link></li>
              <li><Link href="/programs" class="text-gray-600 hover:text-gray-900">Программы</Link></li>
              <li><Link href="/about-me" class="text-gray-600 hover:text-gray-900">Обо мне</Link></li>
            </ul>
          </div>
          <div>
            <h4 class="text-sm font-medium text-gray-900 mb-4">Контакты</h4>
            <ul class="space-y-3 text-sm text-gray-600">
              <li><a href="tel:+79995701280" class="hover:text-gray-900">+7 (999) 570-12-80</a></li>
              <li><a href="mailto:centr_360_eco@bk.ru" class="hover:text-gray-900">centr_360_eco@bk.ru</a></li>
              <li><a href="https://t.me/goldmerael" target="_blank" class="hover:text-gray-900">Telegram</a></li>
            </ul>
          </div>
        </div>
        <div class="pt-8 border-t border-gray-100 text-center text-sm text-gray-500">
          <p>© 2026 Центр омоложения 360°</p>
        </div>
      </div>
    </footer>
  </div>
</template>
