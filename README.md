# Центр омоложения 360° - Веб-приложение

Laravel 13 + Vue 3 + Inertia.js + Filament Admin Panel + Telegram Notifications

## 🚀 Быстрый старт

### 1. Установка зависимостей

```bash
composer install
npm install
```

### 2. Настройка окружения

Скопируйте `.env.example` в `.env` и настройте:

```bash
cp .env.example .env
php artisan key:generate
```

### 3. Настройка базы данных

```bash
php artisan migrate
php artisan db:seed --class=ProgramSeeder
```

### 4. Настройка Telegram уведомлений

Создайте бота через [@BotFather](https://t.me/BotFather) и получите токен.

В `.env` укажите:
```
TELEGRAM_BOT_TOKEN=your_bot_token
TELEGRAM_CHAT_ID=your_chat_id
```

Чтобы получить `TELEGRAM_CHAT_ID`, отправьте сообщение боту и выполните:
```bash
curl https://api.telegram.org/bot<YOUR_BOT_TOKEN>/getUpdates
```

### 5. Запуск проекта

```bash
composer run dev
```

Или запустите отдельно:
```bash
# Терминал 1 - Laravel сервер
php artisan serve

# Терминал 2 - Vite (frontend)
npm run dev

# Терминал 3 - Очередь задач (для уведомлений)
php artisan queue:work
```

### 6. Создание админа для Filament

```bash
php artisan make:filament-user
```

Админ-панель доступна по адресу: `/admin`

## 📁 Структура проекта

### Backend (Laravel)

- **Модели**: `app/Models/`
  - `Program` - Программы омоложения
  - `InvestorRequest` - Заявки от инвесторов
  - `ExpertRequest` - Заявки от экспертов
  - `ParticipantEnrollment` - Записи участников
  - `ContactMessage` - Контактные сообщения

- **API контроллеры**: `app/Http/Controllers/Api/`
- **Notifications**: `app/Notifications/` - Telegram уведомления
- **Filament Resources**: `app/Filament/Resources/` - Админ-панель

### Frontend (Vue 3)

- **Публичные страницы**: `resources/js/pages/`
  - `Home.vue` - Главная
  - `Investors.vue` - Для инвесторов
  - `Experts.vue` - Для экспертов
  - `Programs.vue` - Программы
  - `About.vue` - О проекте
  - `Partnerships.vue` - Партнёрства
  - `Contact.vue` - Контакты
  - `AboutMe.vue` - Обо мне (Татьяна Панькова)

## 🔌 API Endpoints

### Программы
- `GET /api/v1/programs` - Список программ
- `GET /api/v1/programs/{id}` - Детали программы

### Заявки
- `POST /api/v1/investor-requests` - Заявка от инвестора
- `POST /api/v1/expert-requests` - Заявка от эксперта
- `POST /api/v1/enrollments` - Запись на программу
- `POST /api/v1/contact-messages` - Контактное сообщение

## 🔧 Настройка аналитики

### Google Analytics

В `.env`:
```
GOOGLE_ANALYTICS_ID=G-XXXXXXXXXX
```

### Яндекс.Метрика

В `.env`:
```
YANDEX_METRIKA_ID=XXXXXXXX
```

## 📝 Разработка

### Форматирование кода

```bash
# PHP (Laravel Pint)
vendor/bin/pint

# JavaScript/Vue (Prettier)
npm run format
```

### Тестирование

```bash
# PHP тесты (Pest)
php artisan test

# Frontend тесты
npm run test
```

### Линтинг

```bash
# PHP
vendor/bin/pint --test

# JavaScript/Vue
npm run lint
```

## 🚢 Деплой

### Production сборка

```bash
npm run build
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Настройка очереди (Queue)

Для production используйте Supervisor или systemd для постоянного запуска worker'а:

```bash
php artisan queue:work --tries=3
```

## 📞 Контакты

- **Телефон**: +7 (999) 570-12-80
- **Email**: centr_360_eco@bk.ru
- **Telegram**: @goldmerael

## 📄 Лицензия

Proprietary - © 2026 Центр омоложения 360°
