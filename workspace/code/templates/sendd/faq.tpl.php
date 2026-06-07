<?php
/**
 * Sendd — FAQ page with accordion
 * @var cmsTemplate $this
 */
?>
<section class="section">
    <div class="container" style="max-width: 800px;">
        <h1 class="reveal text-center"><?php $this->pageTitle(); ?></h1>

        <div class="reveal-stagger" id="faq-accordion" style="margin-top: var(--space-xl);">
            <?php
            $faqs = [
                ['q' => 'Как быстро отправляются SMS?',                          'a' => 'Среднее время доставки SMS — 3–5 секунд. 98% сообщений доставляются в течение первых 10 секунд.'],
                ['q' => 'Поддерживаете ли вы международные отправки?',           'a' => 'Да, мы поддерживаем отправку SMS и голосовых кодов в 190+ стран мира. Тарифы зависят от страны назначения.'],
                ['q' => 'Можно ли использовать своё имя отправителя?',           'a' => 'Да, на тарифах «Бизнес» и «Энтерпрайз» доступна замена имени отправителя на ваше (до 11 латинских символов).'],
                ['q' => 'Как работает голосовая верификация через VoiceCode?',   'a' => 'Робот звонит на указанный номер и диктует код подтверждения. Стоимость одного звонка — от 0,50 ₽.'],
                ['q' => 'Какие способы оплаты вы принимаете?',                   'a' => 'Банковский перевод для юрлиц, оплата картой для физлиц. Работаем с НДС и без.'],
                ['q' => 'Есть ли тестовый период?',                              'a' => 'Да, при регистрации вы получаете 100 бесплатных SMS и 50 бесплатных Email для тестирования.'],
            ];
            foreach ($faqs as $faq): ?>
                <div class="faq-item" style="border-bottom: 1px solid var(--color-border);">
                    <button class="faq-question" style="
                        width: 100%; text-align: left; padding: var(--space-md) 0;
                        background: none; border: none; cursor: pointer;
                        font-family: var(--font-ui); font-size: 1.0625rem; font-weight: 600;
                        color: var(--color-text); display: flex; justify-content: space-between; align-items: center;
                    " aria-expanded="false">
                        <?php echo $faq['q']; ?>
                        <span class="faq-icon" style="transition: transform var(--transition); font-size: 1.5rem; color: var(--color-primary);">+</span>
                    </button>
                    <div class="faq-answer" style="max-height: 0; overflow: hidden; transition: max-height 0.3s ease, padding 0.3s ease;">
                        <p class="text-muted" style="padding-bottom: var(--space-md);"><?php echo $faq['a']; ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
