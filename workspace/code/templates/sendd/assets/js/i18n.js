/**
 * Sendd — i18n.js
 * Language switch RU/EN via localStorage
 */
(function () {
    'use strict';

    var LANG_STRINGS = {
        ru: {
            'nav.home': 'Главная', 'nav.services': 'Услуги', 'nav.price': 'Цены',
            'nav.api': 'API', 'nav.blog': 'Блог', 'nav.about': 'О компании', 'nav.contacts': 'Контакты',
            'hero.title': 'Надёжные рассылки для вашего бизнеса',
            'hero.subtitle': 'SMS, Email, Telegram и VoiceCode — в одном сервисе',
            'hero.cta': 'Попробовать бесплатно'
        },
        en: {
            'nav.home': 'Home', 'nav.services': 'Services', 'nav.price': 'Pricing',
            'nav.api': 'API', 'nav.blog': 'Blog', 'nav.about': 'About', 'nav.contacts': 'Contacts',
            'hero.title': 'Reliable messaging for your business',
            'hero.subtitle': 'SMS, Email, Telegram and VoiceCode — all in one service',
            'hero.cta': 'Try for free'
        }
    };

    function setLang(lang) {
        localStorage.setItem('sendd-lang', lang);
        document.documentElement.lang = lang;
        document.querySelectorAll('[data-i18n]').forEach(function (el) {
            var key = el.getAttribute('data-i18n');
            if (LANG_STRINGS[lang] && LANG_STRINGS[lang][key]) {
                el.textContent = LANG_STRINGS[lang][key];
            }
        });
        /* Update switcher UI */
        var sw = document.getElementById('lang-switch');
        if (sw) {
            sw.querySelectorAll('span:not(.separator)').forEach(function (s) {
                s.classList.toggle('active', s.textContent.trim().toUpperCase() === lang.toUpperCase());
            });
        }
    }

    var switcher = document.getElementById('lang-switch');
    if (switcher) {
        switcher.addEventListener('click', function () {
            var current = document.documentElement.lang || 'ru';
            setLang(current === 'ru' ? 'en' : 'ru');
        });
    }

    /* Restore saved language */
    var saved = localStorage.getItem('sendd-lang');
    if (saved) { setLang(saved); }
})();
