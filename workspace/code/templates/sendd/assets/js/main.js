/**
 * Sendd — main.js
 * Mobile menu toggle, reveal animations, header scroll state
 */
(function () {
    'use strict';

    /* ---------- Mobile menu ---------- */
    var burger = document.querySelector('.header__burger');
    var menu = document.getElementById('main-menu');
    if (burger && menu) {
        burger.addEventListener('click', function () {
            var expanded = burger.getAttribute('aria-expanded') === 'true';
            burger.setAttribute('aria-expanded', !expanded);
            menu.classList.toggle('is-open');
        });
    }

    /* ---------- Header scroll ---------- */
    var header = document.querySelector('.header');
    if (header) {
        window.addEventListener('scroll', function () {
            var scrolled = window.scrollY > 10;
            header.classList.toggle('header--scrolled', scrolled);
        });
    }

    /* ---------- Scroll-triggered reveals ---------- */
    var reveals = document.querySelectorAll('.reveal');
    if (reveals.length && 'IntersectionObserver' in window) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                }
            });
        }, { threshold: 0.15, rootMargin: '0px 0px -50px 0px' });

        reveals.forEach(function (el) { observer.observe(el); });

        /* Stagger children */
        document.querySelectorAll('.reveal-stagger > *').forEach(function (child) {
            var staggerObserver = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                    }
                });
            }, { threshold: 0.1, rootMargin: '0px 0px -30px 0px' });
            staggerObserver.observe(child);
        });
    } else if (reveals.length) {
        /* Fallback: show all reveals immediately */
        reveals.forEach(function (el) { el.classList.add('is-visible'); });
    }
})();
