/**
 * Sendd — scroll-trigger.js
 * GSAP + ScrollTrigger for scroll-based page transitions
 *
 * TZ requirement (§5.1): seamless URL changes as user scrolls
 * Главная → Услуги → Цены → API/Блог
 *
 * Requires GSAP + ScrollTrigger + Barba.js loaded via CDN.
 * Intended as an enhancement — site functions without it.
 */
(function () {
    'use strict';

    /* Only on desktop, and only if GSAP/Barba are loaded */
    if (window.innerWidth < 1024) return;
    if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') return;

    gsap.registerPlugin(ScrollTrigger);

    /* Pin sections and animate transitions between pages */
    document.querySelectorAll('.scroll-section').forEach(function (section) {
        ScrollTrigger.create({
            trigger: section,
            start: 'top top',
            end: 'bottom bottom',
            pin: true,
            pinSpacing: true
        });
    });

    /* URL sync on scroll (marker approach) */
    var sections = document.querySelectorAll('[data-page-url]');
    if (sections.length && typeof barba !== 'undefined') {
        sections.forEach(function (section) {
            ScrollTrigger.create({
                trigger: section,
                start: 'top center',
                onEnter: function () {
                    var url = section.getAttribute('data-page-url');
                    if (url && window.location.pathname !== url) {
                        history.replaceState(null, '', url);
                    }
                },
                onLeaveBack: function () {
                    var url = section.getAttribute('data-page-url');
                    /* Revert handled by previous section's onEnter */
                }
            });
        });
    }
})();
