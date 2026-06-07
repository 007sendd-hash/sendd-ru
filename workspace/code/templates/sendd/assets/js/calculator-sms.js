/**
 * Sendd — calculator-sms.js
 * SMS cost calculator for the pricing page
 */
(function () {
    'use strict';

    var countSlider = document.getElementById('sms-count');
    var freqSlider = document.getElementById('sms-freq');
    var country = document.getElementById('sms-country');
    var countVal = document.getElementById('sms-count-val');
    var freqVal = document.getElementById('sms-freq-val');
    var total = document.getElementById('sms-total');

    if (!countSlider || !total) return;

    /* Prices per SMS by country (₽) */
    var prices = { ru: 0.35, kz: 0.52, by: 0.45 };

    function format(n) { return n.toLocaleString('ru-RU'); }
    function calc() {
        var count = parseInt(countSlider.value, 10);
        var freq = parseInt(freqSlider.value, 10);
        var price = prices[country.value] || prices.ru;
        var result = Math.round(count * freq * price);
        countVal.textContent = format(count);
        freqVal.textContent = format(freq);
        total.textContent = format(result) + ' ₽';
    }

    countSlider.addEventListener('input', calc);
    freqSlider.addEventListener('input', calc);
    country.addEventListener('change', calc);
    calc();
})();
