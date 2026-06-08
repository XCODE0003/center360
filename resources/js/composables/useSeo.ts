export interface SeoData {
  title?: string
  description?: string
  keywords?: string
  ogImage?: string
  ogType?: string
}

export function useSeo(data: SeoData = {}) {
  const defaults = {
    title: 'Центр омоложения 360°',
    description: 'Экосистема активного долголетия. Наука + технологии + персонализация = радикальное продление качества жизни',
    keywords: 'омоложение, долголетие, геронтология, персональные программы, здоровье',
    ogImage: '/images/og-image.jpg',
    ogType: 'website',
  }

  return {
    title: data.title ? `${data.title} - ${defaults.title}` : defaults.title,
    description: data.description || defaults.description,
    keywords: data.keywords || defaults.keywords,
    ogImage: data.ogImage || defaults.ogImage,
    ogType: data.ogType || defaults.ogType,
  }
}
