<?php
/**
 * Sendd — pricing page with calculator anchor
 * @var cmsTemplate $this
 */
?>
<section class="section">
    <div class="container">
        <h1 class="reveal text-center"><?php $this->pageTitle(); ?></h1>
        <p class="text-muted text-center reveal" style="max-width: 600px; margin: var(--space-sm) auto var(--space-xl);">
            Выберите тариф под свои задачи. Все тарифы включают техническую поддержку 24/7.
        </p>

        <!-- Tariff cards -->
        <div class="reveal-stagger" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: var(--space-md); margin-bottom: var(--space-xl);">
            <?php
            $tariffs = [
                ['name' => 'Старт',    'price' => '0,35', 'unit' => '₽ / SMS',   'features' => ['До 10 000 SMS/мес', 'Базовая аналитика', 'Email-поддержка']],
                ['name' => 'Бизнес',   'price' => '0,28', 'unit' => '₽ / SMS',   'features' => ['До 100 000 SMS/мес', 'Расширенная аналитика', 'Приоритетная поддержка', 'Своё имя отправителя']],
                ['name' => 'Энтерпрайз','price' => '0,19', 'unit' => '₽ / SMS',   'features' => ['От 100 000 SMS/мес', 'Выделенный сервер', 'Персональный менеджер', 'SLA 99,99%', 'API-интеграция']],
            ];
            foreach ($tariffs as $i => $t): ?>
                <div class="card--hover" style="
                    background: var(--color-bg);
                    border: 1px solid var(--color-border);
                    border-radius: var(--radius-md);
                    padding: var(--space-lg) var(--space-md);
                    text-align: center;
                    <?php if ($i === 1): ?>border-color: var(--color-primary); box-shadow: 0 4px 20px rgba(123,94,167,0.1);<?php endif; ?>
                ">
                    <h3 style="font-size: 1.25rem;"><?php echo $t['name']; ?></h3>
                    <div style="font-size: 2.5rem; font-weight: 700; margin: var(--space-sm) 0 4px; color: var(--color-primary);">
                        <?php echo $t['price']; ?>
                    </div>
                    <div class="text-muted" style="margin-bottom: var(--space-md);"><?php echo $t['unit']; ?></div>
                    <ul style="text-align: left; margin-bottom: var(--space-lg);">
                        <?php foreach ($t['features'] as $f): ?>
                            <li style="padding: 4px 0;">&#10003; <?php echo $f; ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <a href="/contacts/" class="btn <?php echo $i === 1 ? 'btn-primary' : 'btn-outline'; ?>"><?php echo LANG_FORM_SEND; ?></a>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Calculator launcher -->
        <div id="calculator-sms" class="reveal" style="
            background: var(--color-bg-soft);
            border: 1px solid var(--color-border);
            border-radius: var(--radius-lg);
            padding: var(--space-xl) var(--space-lg);
            text-align: center;
        ">
            <h2><?php echo LANG_PRICE_TITLE; ?> SMS</h2>
            <p class="text-muted" style="margin: var(--space-sm) 0 var(--space-md);">Рассчитайте стоимость SMS-рассылки</p>
            <div id="sms-calc-app" style="max-width: 500px; margin: 0 auto;">
                <div style="margin-bottom: var(--space-md);">
                    <label for="sms-count" style="display: block; margin-bottom: var(--space-xs); font-weight: 600;">Количество номеров: <span id="sms-count-val">1 000</span></label>
                    <input type="range" id="sms-count" min="100" max="100000" step="100" value="1000" style="width: 100%;">
                </div>
                <div style="margin-bottom: var(--space-md);">
                    <label for="sms-freq" style="display: block; margin-bottom: var(--space-xs); font-weight: 600;">Отправок в месяц: <span id="sms-freq-val">1</span></label>
                    <input type="range" id="sms-freq" min="1" max="30" step="1" value="1" style="width: 100%;">
                </div>
                <div style="margin-bottom: var(--space-lg);">
                    <label for="sms-country" style="display: block; margin-bottom: var(--space-xs); font-weight: 600;">Страна назначения</label>
                    <select id="sms-country" style="width: 100%; padding: 8px 12px; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-family: var(--font-ui);">
                        <option value="ru">Россия</option>
                        <option value="kz">Казахстан</option>
                        <option value="by">Беларусь</option>
                    </select>
                </div>
                <div style="font-size: 1.25rem; margin-bottom: var(--space-md);">
                    <strong><?php echo LANG_PRICE_TITLE; ?>:</strong> <span id="sms-total" style="color: var(--color-primary);">350 ₽</span>
                </div>
                <a href="https://sms.sendd.ru/" class="btn btn-accent">Заказать SMS</a>
            </div>
        </div>
    </div>
</section>
