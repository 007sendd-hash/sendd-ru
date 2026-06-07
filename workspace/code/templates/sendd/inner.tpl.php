<?php
/**
 * Sendd — generic inner page
 * @var cmsTemplate $this
 */
?>
<article class="section">
    <div class="container" style="max-width: 800px;">
        <h1 class="reveal"><?php $this->pageTitle(); ?></h1>
        <div class="page-content reveal" style="margin-top: var(--space-md);">
            <?php $this->pageContent(); ?>
        </div>
    </div>
</article>
