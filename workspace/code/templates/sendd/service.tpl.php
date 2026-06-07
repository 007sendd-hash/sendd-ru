<?php
/**
 * Sendd — single service detail
 * @var cmsTemplate $this
 */
?>
<article class="section">
    <div class="container" style="max-width: 800px;">
        <h1 class="reveal"><?php $this->pageTitle(); ?></h1>
        <p class="text-muted reveal" style="font-size: 1.125rem; margin-top: var(--space-xs);"><?php $this->pageDescription(); ?></p>
        <div class="page-content reveal" style="margin-top: var(--space-lg);">
            <?php $this->pageContent(); ?>
        </div>
        <div class="reveal" style="margin-top: var(--space-xl); display: flex; gap: var(--space-sm); flex-wrap: wrap;">
            <a href="/price/" class="btn btn-primary"><?php echo LANG_NAV_PRICE; ?></a>
            <a href="/contacts/" class="btn btn-outline"><?php echo LANG_NAV_CONTACTS; ?></a>
        </div>
    </div>
</article>
