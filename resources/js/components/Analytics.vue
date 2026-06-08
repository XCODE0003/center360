<script setup lang="ts">
import { onMounted } from 'vue'

const props = defineProps<{
  googleAnalyticsId?: string
  yandexMetrikaId?: string
}>()

onMounted(() => {
  // Google Analytics
  if (props.googleAnalyticsId) {
    const script = document.createElement('script')
    script.async = true
    script.src = `https://www.googletagmanager.com/gtag/js?id=${props.googleAnalyticsId}`
    document.head.appendChild(script)

    script.onload = () => {
      window.dataLayer = window.dataLayer || []
      function gtag(...args: any[]) {
        window.dataLayer.push(args)
      }
      gtag('js', new Date())
      gtag('config', props.googleAnalyticsId)
    }
  }

  // Яндекс.Метрика
  if (props.yandexMetrikaId) {
    ;(function(m, e, t, r, i, k, a) {
      m[i] = m[i] || function() {
        ;(m[i].a = m[i].a || []).push(arguments)
      }
      m[i].l = 1 * new Date()
      k = e.createElement(t)
      a = e.getElementsByTagName(t)[0]
      k.async = 1
      k.src = r
      a.parentNode.insertBefore(k, a)
    })(window, document, 'script', 'https://mc.yandex.ru/metrika/tag.js', 'ym')

    window.ym(props.yandexMetrikaId, 'init', {
      clickmap: true,
      trackLinks: true,
      accurateTrackBounce: true,
      webvisor: true
    })
  }
})
</script>

<template>
  <div />
</template>
