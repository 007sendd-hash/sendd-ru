<?php
/**
 * Sendd — blog listing
 * @var cmsTemplate $this
 */
?>
<section class="section">
    <div class="container" style="max-width: 900px;">
        <h1 class="reveal text-center"><?php $this->pageTitle(); ?></h1>
        <div class="reveal-stagger" style="display: grid; gap: var(--space-lg); margin-top: var(--space-xl);">
            <?php for ($i = 0; $i < 5; $i++): ?>
                <article class="card--hover" style="
                    display: flex; gap: var(--space-md); padding: var(--space-md);
                    border: 1px solid var(--color-border); border-radius: var(--radius-md);
                ">
                    <div style="
                        flex-shrink: 0; width: 200px; height: 140px;
                        background: linear-gradient(135deg, var(--color-grad-start), var(--color-grad-mid));
                        border-radius: var(--radius-sm);
                    "></div>
                    <div>
                        <time datetime="2026-01-01" class="text-muted" style="font-size: 0.875rem;">01.01.2026</time>
                        <h3 style="font-size: 1.25rem; margin: 4px 0 var(--space-xs);">
                            <a href="/blog/article-slug.html">Заголовок статьи</a>
                        </h3>
                        <p class="text-muted">Краткое описание статьи — первые несколько предложений, которые заинтересуют читателя перейти к полному тексту.</p>
                        <a href="/blog/article-slug.html" style="font-weight: 600; font-size: 0.9375rem;"><?php echo LANG_BLOG_READMORE; ?> &rarr;</a>
                    </div>
                </article>
            <?php endfor; ?>
        </div>
    </div>
</section>
