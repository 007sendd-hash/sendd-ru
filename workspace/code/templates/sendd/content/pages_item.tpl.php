<?php
/**
 * Sendd — content/pages_item.tpl.php
 * Smart dispatcher: custom template per slug, or default inner page
 * @var cmsTemplate $this
 */

$custom_tpl = $this->getTemplateFilePath($item['slug'] . '.tpl.php');

if (file_exists($custom_tpl)) {
    include $custom_tpl;
} else {
?>
<article class="section">
    <div class="container" style="max-width: 800px;">
        <h1 class="reveal"><?php html($item['title']); ?></h1>
        <?php if (!empty($item['seo_desc'])): ?>
            <p class="text-muted reveal" style="font-size: 1.125rem; margin-top: var(--space-xs);">
                <?php html($item['seo_desc']); ?>
            </p>
        <?php endif; ?>
        <div class="page-content reveal" style="margin-top: var(--space-lg); font-size: 1rem; line-height: 1.7;">
            <?php echo $item['content']; ?>
        </div>
    </div>
</article>
<?php } ?>
