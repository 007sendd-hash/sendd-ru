<?php
/**
 * Sendd — 404 error page
 * @var cmsTemplate $this
 */
?>
<section class="section" style="min-height: 60vh; display: flex; align-items: center; text-align: center;">
    <div class="container">
        <h1 style="font-size: 5rem; color: var(--color-primary);">404</h1>
        <h2><?php echo LANG_404_TITLE; ?></h2>
        <p class="text-muted" style="max-width: 500px; margin: var(--space-sm) auto var(--space-lg);"><?php echo LANG_404_TEXT; ?></p>
        <a href="/" class="btn btn-primary"><?php echo LANG_404_LINK; ?></a>
    </div>
</section>
