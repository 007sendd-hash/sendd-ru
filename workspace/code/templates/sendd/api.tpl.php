<?php
/**
 * Sendd — API page
 * @var cmsTemplate $this
 */
?>
<section class="section">
    <div class="container" style="max-width: 900px;">
        <h1 class="reveal"><?php $this->pageTitle(); ?></h1>
        <p class="text-muted reveal" style="font-size: 1.125rem; margin-top: var(--space-xs);">
            <?php $this->pageDescription(); ?>
        </p>
        <div class="reveal" style="margin-top: var(--space-lg);">
            <?php $this->pageContent(); ?>
        </div>

        <div class="reveal-stagger" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: var(--space-md); margin-top: var(--space-xl);">
            <?php
            $features = [
                ['title' => 'REST API',        'text' => 'Полный REST API с JSON-ответами. Интеграция за 15 минут.'],
                ['title' => 'SDK',             'text' => 'Готовые библиотеки для PHP, Python, Node.js, Go.'],
                ['title' => 'Webhooks',        'text' => 'Мгновенные уведомления о статусах доставки на ваш сервер.'],
                ['title' => 'Документация',    'text' => 'Подробная документация с примерами кода и песочницей.'],
                ['title' => 'Безопасность',    'text' => 'HTTPS, IP-whitelist, подпись запросов HMAC-SHA256.'],
                ['title' => 'Масштабирование', 'text' => 'До 10 000 запросов/сек. Авто-шардирование нагрузки.'],
            ];
            foreach ($features as $f): ?>
                <div style="padding: var(--space-md); border: 1px solid var(--color-border); border-radius: var(--radius-md);">
                    <h4 style="margin-bottom: var(--space-xs);"><?php echo $f['title']; ?></h4>
                    <p class="text-muted"><?php echo $f['text']; ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
