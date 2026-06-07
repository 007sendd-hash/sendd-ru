/**
 * Sendd — calculator-email.js
 * Email cost calculator for the pricing page
 */
(function () {
    'use strict';

    var countSlider = document.getElementById('email-count');
    var countVal = document.getElementById('email-count-val');
    var total = document.getElementById('email-total');
    var plan = document.getElementById('email-plan');

    if (!countSlider || !total) return;

    var planPrices = { basic: 0.018, pro: 0.014, enterprise: 0.009 };

    function format(n) { return n.toLocaleString('ru-RU'); }
    function calc() {
        var count = parseInt(countSlider.value, 10);
        var price = planPrices[plan ? plan.value : 'basic'] || planPrices.basic;
        var result = Math.round(count * price * 100) / 100;
        if (countVal) countVal.textContent = format(count);
        total.textContent = format(result) + ' ₽';
    }

    countSlider.addEventListener('input', calc);
    if (plan) plan.addEventListener('change', calc);
    calc();
})();
