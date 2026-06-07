# ТЗ для разработчика — Кодирование сайта Sendd.ru на InstantCMS

## 1. Общие сведения

| Параметр | Значение |
|---|---|
| **CMS** | InstantCMS 2.18.0 (последняя стабильная версия) |
| **Хостинг** | Beget.com (PHP 8.1+, MySQL 8.0, SSH/FTP доступ) |
| **Домен** | sendd.ru |
| **Языки** | Русский (по умолчанию), Английский (ручное переключение) |
| **Аудитория** | B2B |
| **WCAG** | Уровень AA |
| **Репозиторий** | GitHub (ветка `main`) |

---

## 2. Установка и настройка InstantCMS

### 2.2 Структура URL (из списка страниц)
```
/ (Главная)
/services/        – Услуги
/services/sms/             – SMS-рассылки
/services/email/           – Email-рассылки
/services/telegram/        – Telegram-коды
/services/voicecode/       – VoiceCode
/services/api/             – API и интеграции
/price/           – Цены
/faq/             – FAQ
/about/           – О компании
/portfolio/       – Портфолио
/contacts/        – Контакты
/blog/            – Блог
/privacy-policy/  – Политика конфиденциальности
/public-oferta/   – Публичная оферта
/404              – Страница ошибки
```

### 2.3 Типы контента (Content Types)
Создать в InstantCMS следующие типы:
| Тип | Поля |
|---|---|
| **Страница** (`page`) | Заголовок, URL, Контент (WYSIWYG), SEO-заголовок, SEO-описание, Статус |
| **Услуга** (`service`) | Заголовок, Иконка (SVG), Краткое описание, Полный текст, Ссылка ЛК, Статус |
| **Тариф** (`tariff`) | Название, Цена, Единица, Список возможностей, Кнопка CTA, Тип услуги |
| **FAQ** (`faq`) | Вопрос, Ответ, Категория |
| **Статья блога** (`blog`) | Заголовок, Рубрика, Текст, Изображение, SEO-поля, Дата |
| **Кейс** (`case_study`) | Клиент, Задача, Решение, Результат, Логотип клиента |

---

## 3. Тема оформления

### 3.1 Структура папки темы
```
/templates/sendd/
├── index.html          — Главная
├── services.html       — Список услуг
├── service.html        — Одна услуга (SMS/Email/Telegram/VoiceCode)
├── price.html          — Страница тарифов с калькулятором
├── api.html            — API и интеграции
├── faq.html            — FAQ
├── about.html          — О компании
├── portfolio.html      — Портфолио
├── contacts.html       — Контакты
├── blog.html           — Список статей блога
├── blog_article.html   — Одна статья блога
├── error404.html       — Страница 404
├── privacy-policy.html — Политика конфиденциальности
├── public-oferta.html  — Публичная оферта
├── _layouts/
│   ├── base.html       — Общий каркас (header + footer)
│   └── sidebar.html    — Боковая панель (для блога)
├── _partials/
│   ├── header.html     — Шапка сайта (логотип, меню, переключатель языка)
│   ├── footer.html     — Подвал (ссылки, соцсети)
│   ├── hero.html       — Hero-секция главной страницы
│   ├── service_card.html — Карточка услуги
│   ├── pricing_table.html — Таблица тарифов
│   ├── faq_accordion.html — Аккордеон FAQ
│   ├── calculator_sms.html  — Калькулятор SMS
│   ├── calculator_email.html — Калькулятор Email
│   └── cta_banner.html    — CTA-баннер
├── assets/
│   ├── css/
│   │   ├── main.css      — Основные стили
│   │   ├── variables.css — CSS-переменные (цвета, шрифты, отступы)
│   │   ├── animations.css — Анимации и scroll-trigger
│   │   └── responsive.css — Медиазапросы (640/1024/1440px)
│   ├── js/
│   │   ├── main.js         — Инициализация компонентов
│   │   ├── i18n.js         — Переключение языков RU/EN
│   │   ├── scroll-trigger.js — IntersectionObserver анимации
│   │   ├── calculator-sms.js — Калькулятор SMS-рассылок
│   │   ├── calculator-email.js — Калькулятор Email-рассылок
│   │   └── faq-accordion.js  — Аккордеон FAQ
│   ├── fonts/
│   │   ├── Inter/           — Inter (400, 500, 600, 700)
│   │   └── Signifier/       — Signifier (500, 700)
│   └── images/
│       ├── sendd_logo.svg
│       ├── sendd_icon.svg
│       ├── sendd_wordmark.svg
│       └── icons/           — SVG-иконки услуг
├── lang/
│   ├── ru.php              — Переводы на русский
│   └── en.php              — Переводы на английский
└── theme.xml               — Метаданные темы для InstantCMS
```

### 3.2 CSS-переменные (variables.css)
```css
:root {
  /* Палитра */
  --color-bg:          #FFFFFF;
  --color-bg-soft:     #F9F9FC;
  --color-grad-start:  #C8B8F8; /* лаванда */
  --color-grad-mid:    #F5B8CE; /* нежно-розовый */
  --color-grad-end:    #A8E6C8; /* мятный */
  --color-text:        #2B2B2B;
  --color-text-muted:  #9E8FB2;
  --color-primary:     #7B5EA7;
  --color-accent:      #3D9E72;
  --color-border:      #E8E8EE;

  /* Шрифты */
  --font-ui:           'Inter', Arial, sans-serif;
  --font-heading:      'Signifier', Georgia, serif;

  /* Отступы (8px grid) */
  --space-xs:  8px;
  --space-sm:  16px;
  --space-md:  24px;
  --space-lg:  40px;
  --space-xl:  80px;

  /* Радиусы */
  --radius-sm: 8px;
  --radius-md: 16px;
  --radius-lg: 24px;

  /* Анимации */
  --transition: 0.25s cubic-bezier(0.4, 0, 0.2, 1);
}
```

---

## 4. Двуязычность (RU/EN)

### 4.1 Механизм переключения
- Использовать встроенную мультиязычность InstantCMS (языковые пакеты EN/RU).
- По умолчанию — **русский** (`lang="ru"`).
- Переключатель в шапке: кнопка `RU | EN`.
- Выбор языка сохранять в `localStorage` и cookie.
- Все строки интерфейса (кнопки, метки, навигация) хранить в `/lang/ru.php` и `/lang/en.php`.

### 4.2 Структура lang-файлов
```php
// lang/ru.php
return [
  'nav.home'        => 'Главная',
  'nav.services'    => 'Услуги',
  'nav.price'       => 'Цены',
  'nav.api'         => 'API',
  'nav.blog'        => 'Блог',
  'nav.about'       => 'О компании',
  'nav.contacts'    => 'Контакты',
  'hero.title'      => 'Надёжные рассылки для вашего бизнеса',
  'hero.subtitle'   => 'SMS, Email, Telegram и VoiceCode — в одном сервисе',
  'hero.cta'        => 'Попробовать бесплатно',
  // ...
];
```

---

## 5. Анимации и Scroll-trigger

### 5.1 Логика GSAP, плагин ScrollTrigger и Barba.js (главная страница)
```
Пользователь прокручивает Главная в конце станицы переходил на следующую Услуги и менялся URL страницы 
→ продолжает прокручивать Услуги в конце станицы переходил на следующую Цены и менялся URL страницы
→ продолжает прокручивать Цены и переходит на API и интеграции со сменой URL страницы
```
понадобятся GSAP, плагин ScrollTrigger и Barba.js (для бесшовной смены URL и контента). Подключить через CDN

### 5.2 Микроанимации
- Кнопки: `transform: translateY(-2px)` при hover, `transition: 0.2s`.
- Карточки услуг: `box-shadow` увеличивается при hover.
- Элементы страниц: появляются с `opacity: 0 → 1` + `translateY(20px → 0)` при попадании в viewport.

---

## 6. Калькуляторы

### 6.1 Калькулятор SMS (`calculator-sms.js`)
Входные данные (из файла «смс тарифы на май 2026.doc»):
- Укажите количество номеров (слайдер и/или поле ввода).
- Укажите как часто будите отправлять сообщения в течение месяца (слайдер и/или поле ввода).
- Страна назначения (выпадающий список, по умолчанию Россия).

Выходные данные:
- Стоимость одного сообщения (₽).
- Итоговая стоимость (₽).
- Кнопка «Заказать» → ссылка на `https://sms.sendd.ru/`.

### 6.2 Калькулятор Email (`calculator-email.js`)
Входные данные (из файла «email tarif.xlsx»):
- Количество email адресов (слайдер).
- Тариф.

Выходные данные:
- Стоимость одного письма (₽).
- Итоговая стоимость (₽).
- Кнопка «Заказать» → ссылка на `https://email.sendd.ru/`.

---

## 7. SEO-настройки (встроенные в InstantCMS)

Для каждой страницы через админку заполнить:
- `<title>` — до 60 символов, включая ключевое слово.
- `<meta name="description">` — до 160 символов.
- `<link rel="canonical">`.
- Open Graph теги (`og:title`, `og:description`, `og:image`).
- Robots: `index, follow` для всех страниц кроме `/privacy-policy/`, `/public-oferta/`.

---

## 8. Производительность

- Все изображения — WebP, lazy-load (`loading="lazy"`).
- CSS и JS минифицировать (через Gulp или вручную).
- Шрифты подключать через `@font-face` с `font-display: swap`.
- Включить кэширование на Beget (LiteSpeed Cache или `.htaccess`).
- Целевые показатели Lighthouse: Performance ≥ 90, Accessibility ≥ 90, SEO ≥ 90.

---

## 9. Безопасность

- Защита `/admin/` через `.htaccess` (ограничение по IP или пароль).
- HTTPS (SSL-сертификат бесплатный от Beget).
- Защита форм: встроенный CSRF-токен InstantCMS + reCAPTCHA v3.
- Регулярные бэкапы через панель Beget.

---
надо создать формы обратной связи, куда посетитель сайта сможет записать свои вопросы или пожелания и отправить. 
Форма должна отправить два письма - первое самому пользователю с комментарием ваше сообщение отправлено и будет рассмотрено в ближайшее врем 
и второе сообщение отправляется на адрес 001sendd@gmail.com

Все письма должны отправляться с адреса 001sendd@gmail.com.

Параметры SMTP/IMAP вынесены в `.env` (см. `.env.example`):
- `SMTP_HOST`, `SMTP_PORT`, `SMTP_USER`, `SMTP_PASSWORD`, `SMTP_FROM`, `CONTACT_INBOX`

Эталонные значения у Beget:
- IMAP-сервер: imap.beget.com (порты 143 / SSL 993)
- SMTP-сервер: smtp.beget.com (порты 25/2525 / SSL 465)

ВАЖНО: пароль почты НИКОГДА не коммитим в репозиторий и не храним в ТЗ.
Перед публикацией текущий пароль `Key*2NBa$stD%5Us` (был указан здесь
ранее в открытом виде) считается скомпрометированным — необходимо
сменить его в панели Beget/Gmail и поместить новый только в `.env`.

---
сайтов конкурентов для сбора информации:
https://smsc.ru/
https://www.unisender.com/
https://smsdar.ru/
https://smsgold.ru/
https://stream-telecom.ru/
https://sendsay.ru/
https://rusender.ru/

---
Логотип в файле Logo-Sendd.png папке \task\
Глобальные правки с ним не делаем только косметические исправления приводим в единую цветовую гамму, без добавления новых элементов.

---
Интеграция не требуется. 
Кнопки переходы связанные с смс/Telegram/VoiceCode должны вести на https://lk.alfasms.info/
Кнопки перехода связанные с email должны вести на https://e.alfasms.info/ 

---
Сайт должен корректно открываться в популярных браузерах: Google Chrome, Яндекс Браузер, Microsoft Edge, Mozilla Firefox, Safari 
accessibility - WCAG AA будет достаточно.
скорости загрузки до 1,7 секунд или меньше. 


