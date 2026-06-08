<!DOCTYPE html>
<html lang="ru">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        {{-- SEO Meta Tags --}}
        <title>Центр омоложения 360° - Наука + технологии + персонализация</title>
        <meta name="description" content="Радикальное продление качества жизни через научные методики, технологии и персонализированный подход. Программы естественного омоложения от экспертов.">
        <meta name="keywords" content="омоложение, антиэйдж, центр омоложения, естественное омоложение, продление жизни, здоровое старение, биохакинг">
        <meta name="author" content="Татьяна Панькова">

        {{-- Open Graph --}}
        <meta property="og:title" content="Центр омоложения 360°">
        <meta property="og:description" content="Наука + технологии + персонализация = радикальное продление качества жизни">
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ config('app.url') }}">
        <meta property="og:image" content="{{ config('app.url') }}/og-image.jpg">

        {{-- Twitter Card --}}
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="Центр омоложения 360°">
        <meta name="twitter:description" content="Наука + технологии + персонализация = радикальное продление качества жизни">

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.ts'])
        <x-inertia::head>
            <title>{{ config('app.name', 'Laravel') }}</title>
        </x-inertia::head>
    </head>
    <body class="font-sans antialiased">
        <x-inertia::app />
    </body>
</html>
