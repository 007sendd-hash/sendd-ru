<?php
/**
 * Sendd — services list
 * @var cmsTemplate $this
 */
?>
<section class="section">
    <div class="container">
        <h1 class="reveal text-center"><?php $this->pageTitle(); ?></h1>
        <p class="text-muted text-center reveal" style="max-width: 600px; margin: var(--space-sm) auto var(--space-xl);">
            Полный спектр инструментов для коммуникации с вашими клиентами
        </p>
        <div class="reveal-stagger" style="display: grid; gap: var(--space-lg); max-width: 900px; margin: 0 auto;">
            <?php
            $items = [
                ['href' => '/services/sms/',       'icon' => 'sms',   'title' => 'SMS-рассылки',     'text' => 'Персонализированные SMS с открываемостью 98%. Поддержка отправительских имён.'],
                ['href' => '/services/email/',     'icon' => 'email', 'title' => 'Email-рассылки',   'text' => 'Массовые email-кампании с A/B-тестированием, шаблонами и аналитикой доставки.'],
                ['href' => '/services/telegram/',  'icon' => 'tg',    'title' => 'Telegram-коды',    'text' => 'Верификация пользователей через Telegram — быстро, безопасно и без SMS-трафика.'],
                ['href' => '/services/voicecode/', 'icon' => 'voice', 'title' => 'VoiceCode',         'text' => 'Голосовая верификация: робот звонит и диктует код. Надёжность 99,9%.'],
                ['href' => '/services/api/',       'icon' => 'api',   'title' => 'API и интеграции', 'text' => 'REST API с готовыми SDK для PHP, Python, Node.js. Webhook-уведомления о статусах.'],
            ];
            foreach ($items as $item): ?>
                <a href="<?php echo $item['href']; ?>" class="card--hover" style="
                    display: flex; gap: var(--space-md); align-items: flex-start;
                    padding: var(--space-md); border: 1px solid var(--color-border);
                    border-radius: var(--radius-md); text-decoration: none; color: inherit;
                ">
                    <img src="<?php echo $this->getTemplateFilePath('assets/images/icons/' . $item['icon'] . '.svg'); ?>"
                         alt="" width="40" height="40" style="flex-shrink: 0;" loading="lazy">
                    <div>
                        <h3 style="font-size: 1.25rem; margin-bottom: 4px;"><?php echo $item['title']; ?></h3>
                        <p class="text-muted"><?php echo $item['text']; ?></p>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
