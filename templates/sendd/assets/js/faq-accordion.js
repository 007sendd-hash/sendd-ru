/**
 * Sendd — faq-accordion.js
 * FAQ toggle behavior
 */
(function () {
    'use strict';

    var accordion = document.getElementById('faq-accordion');
    if (!accordion) return;

    accordion.addEventListener('click', function (e) {
        var btn = e.target.closest('.faq-question');
        if (!btn) return;

        var expanded = btn.getAttribute('aria-expanded') === 'true';
        var answer = btn.nextElementSibling;
        var icon = btn.querySelector('.faq-icon');

        /* Close all */
        accordion.querySelectorAll('.faq-question').forEach(function (b) {
            b.setAttribute('aria-expanded', 'false');
            b.nextElementSibling.style.maxHeight = '0';
            b.nextElementSibling.style.paddingBottom = '0';
            if (b.querySelector('.faq-icon')) b.querySelector('.faq-icon').textContent = '+';
        });

        if (!expanded) {
            btn.setAttribute('aria-expanded', 'true');
            answer.style.maxHeight = answer.scrollHeight + 'px';
            if (icon) icon.textContent = '−';
        }
    });
})();
