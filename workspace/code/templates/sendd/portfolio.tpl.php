<?php
/**
 * Sendd — portfolio / case studies
 * @var cmsTemplate $this
 */
?>
<section class="section">
    <div class="container">
        <h1 class="reveal text-center"><?php $this->pageTitle(); ?></h1>
        <p class="text-muted text-center reveal" style="max-width: 600px; margin: var(--space-sm) auto var(--space-xl);">
            Примеры внедрений и кейсы наших клиентов
        </p>
        <div class="reveal-stagger" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: var(--space-md);">
            <?php for ($i = 0; $i < 6; $i++): ?>
                <div class="card--hover" style="
                    background: var(--color-bg);
                    border: 1px solid var(--color-border);
                    border-radius: var(--radius-md);
                    overflow: hidden;
                ">
                    <div style="height: 180px; background: linear-gradient(135deg, var(--color-grad-start), var(--color-grad-end)); display: flex; align-items: center; justify-content: center; color: #fff; font-size: 0.875rem;">
                        <?php echo LANG_NAV_PORTFOLIO; ?>
                    </div>
                    <div style="padding: var(--space-md);">
                        <h4 style="margin-bottom: var(--space-xs);">Кейс клиента</h4>
                        <p class="text-muted" style="font-size: 0.9375rem;">Краткое описание проекта и достигнутых результатов.</p>
                    </div>
                </div>
            <?php endfor; ?>
        </div>
    </div>
</section>
