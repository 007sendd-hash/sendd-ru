<?php
/**
 * Sendd — single blog article
 * @var cmsTemplate $this
 */
?>
<article class="section">
    <div class="container" style="max-width: 750px;">
        <h1 class="reveal"><?php $this->pageTitle(); ?></h1>
        <p class="text-muted reveal" style="margin-top: var(--space-xs);"><?php $this->pageDescription(); ?></p>
        <div class="page-content reveal" style="margin-top: var(--space-lg); font-size: 1.0625rem; line-height: 1.8;">
            <?php $this->pageContent(); ?>
        </div>
        <div class="reveal" style="margin-top: var(--space-xl);">
            <a href="/blog/" class="btn btn-outline">&larr; <?php echo LANG_BLOG_ALL; ?></a>
        </div>
    </div>
</article>
