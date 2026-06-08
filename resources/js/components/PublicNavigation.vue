<script setup lang="ts">
import { Link } from '@inertiajs/vue3'
</script>

<template>
  <nav class="border-b border-gray-100 bg-white/80 backdrop-blur-md sticky top-0 z-50">
    <div class="mx-auto max-w-6xl px-6">
      <div class="flex h-20 justify-between items-center">
        <Link href="/" class="flex items-center gap-3 text-gray-900 hover:text-gray-600 transition-colors">
          <img src="/logo.png" alt="Логотип Центр 360°" class="h-14 w-14 rounded-md object-contain" />
          <span class="text-2xl font-light tracking-tight">Центр 360°</span>
        </Link>
        <div class="hidden md:flex items-center gap-8 text-sm">
          <Link href="/about" class="text-gray-600 hover:text-gray-900 transition-colors">О проекте</Link>
          <Link href="/programs" class="text-gray-600 hover:text-gray-900 transition-colors">Программы</Link>
          <Link href="/investors" class="text-gray-600 hover:text-gray-900 transition-colors">Инвесторам</Link>
          <Link href="/experts" class="text-gray-600 hover:text-gray-900 transition-colors">Экспертам</Link>
          <Link href="/about-me" class="text-gray-600 hover:text-gray-900 transition-colors">Обо мне</Link>
          <Link href="/contact" class="px-6 py-2 bg-gray-900 text-white rounded-full hover:bg-gray-700 transition-colors">
            Контакты
          </Link>
        </div>
      </div>
    </div>
  </nav>
</template>
