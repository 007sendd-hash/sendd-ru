<?php
/**
 * Sendd — about company page
 * @var cmsTemplate $this
 */
?>
<section class="section">
    <div class="container" style="max-width: 800px;">
        <h1 class="reveal"><?php $this->pageTitle(); ?></h1>
        <div class="page-content reveal" style="margin-top: var(--space-lg);">
            <?php $this->pageContent(); ?>
        </div>
    </div>
</section>
