<?php
/**
 * Sendd — homepage / frontpage
 * @var cmsTemplate $this
 */
?>
<!-- Hero -->
<section class="hero section--gradient" style="position: relative; overflow: hidden;">
    <div class="hero__decor hero__decor--1"></div>
    <div class="hero__decor hero__decor--2"></div>
    <div class="hero__decor hero__decor--3"></div>
    <div class="container" style="position: relative; z-index: 1;">
        <div class="hero__content text-center reveal" style="padding: 120px 0 100px;">
            <h1 class="hero__title"><?php echo LANG_HERO_TITLE; ?></h1>
            <p class="hero__subtitle text-muted" style="font-size: 1.25rem; max-width: 600px; margin: var(--space-md) auto;">
                <?php echo LANG_HERO_SUBTITLE; ?>
            </p>
            <a href="/price/" class="btn btn-primary" style="margin-top: var(--space-md); font-size: 1.125rem; padding: 16px 40px;">
                <?php echo LANG_HERO_CTA; ?>
            </a>
        </div>
    </div>
</section>

<!-- Services -->
<section id="services" class="section reveal">
    <div class="container">
        <h2 class="text-center"><?php echo LANG_SERVICES_TITLE; ?></h2>
        <div class="grid-4" style="display: grid; gap: var(--space-md); margin-top: var(--space-lg);">
            <?php $services = [
                ['icon' => 'sms',   'title' => 'SMS',         'desc' => 'Массовые и транзакционные SMS-рассылки с высокой доставляемостью.'],
                ['icon' => 'email', 'title' => 'Email',       'desc' => 'Email-рассылки с персонализацией и подробной аналитикой.'],
                ['icon' => 'tg',    'title' => 'Telegram',    'desc' => 'Верификация через Telegram-ботов и коды подтверждения.'],
                ['icon' => 'voice', 'title' => 'VoiceCode',   'desc' => 'Голосовые коды верификации по телефону — быстро и надёжно.'],
            ];
            foreach ($services as $svc): ?>
                <a href="/services/<?php echo $svc['icon']; ?>/" class="card--hover" style="
                    background: var(--color-bg);
                    border: 1px solid var(--color-border);
                    border-radius: var(--radius-md);
                    padding: var(--space-lg) var(--space-md);
                    text-align: center;
                    text-decoration: none;
                    color: inherit;
                ">
                    <img src="<?php echo $this->getTemplateFilePath('assets/images/icons/' . $svc['icon'] . '.svg'); ?>"
                         alt="" width="48" height="48" style="margin: 0 auto var(--space-sm);" loading="lazy">
                    <h3 style="font-size: 1.25rem; margin-bottom: var(--space-xs);"><?php echo $svc['title']; ?></h3>
                    <p class="text-muted"><?php echo $svc['desc']; ?></p>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA Banner -->
<section class="section reveal">
    <div class="container text-center">
        <h2><?php echo LANG_HERO_TITLE; ?></h2>
        <p class="text-muted" style="max-width: 600px; margin: var(--space-sm) auto var(--space-lg);">
            Подключите рассылки за 5 минут. Техподдержка 24/7. Бесплатный тестовый период.
        </p>
        <a href="/contacts/" class="btn btn-accent"><?php echo LANG_FORM_SEND; ?></a>
    </div>
</section>
