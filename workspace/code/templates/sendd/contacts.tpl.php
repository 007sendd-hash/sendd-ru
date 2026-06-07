<?php
/**
 * Sendd — contacts page with feedback form (SMTP)
 * @var cmsTemplate $this
 */
?>
<section class="section">
    <div class="container" style="max-width: 800px;">
        <h1 class="reveal text-center"><?php $this->pageTitle(); ?></h1>
        <p class="text-muted text-center reveal" style="max-width: 500px; margin: var(--space-sm) auto var(--space-xl);">
            Оставьте сообщение — мы ответим в течение 24 часов
        </p>

        <div class="reveal" style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-xl);">
            <div>
                <h3 style="margin-bottom: var(--space-md);"><?php echo LANG_CONTACT_TITLE; ?></h3>
                <p style="margin-bottom: var(--space-xs);"><strong>Email:</strong> <a href="mailto:001sendd@gmail.com">001sendd@gmail.com</a></p>
                <p style="margin-bottom: var(--space-xs);"><strong>Телефон:</strong> <a href="tel:+78000000000">8 (800) 000-00-00</a></p>
                <p style="margin-bottom: var(--space-xs);"><strong>Адрес:</strong> г. Москва, ул. Примерная, д. 1</p>
                <p style="margin-bottom: var(--space-xs);"><strong>ИНН:</strong> 0000000000</p>
            </div>

            <form id="contact-form" action="/contact/send" method="post" style="
                background: var(--color-bg-soft);
                border: 1px solid var(--color-border);
                border-radius: var(--radius-md);
                padding: var(--space-lg);
            ">
                <input type="hidden" name="csrf_token" value="<?php echo cmsForm::getCSRFToken(); ?>">
                <div style="margin-bottom: var(--space-sm);">
                    <label for="contact-name" style="display: block; margin-bottom: 4px; font-weight: 600;"><?php echo LANG_FORM_NAME; ?></label>
                    <input type="text" id="contact-name" name="name" required style="
                        width: 100%; padding: 10px 14px; border: 1px solid var(--color-border);
                        border-radius: var(--radius-sm); font-family: var(--font-ui); font-size: 1rem;
                    ">
                </div>
                <div style="margin-bottom: var(--space-sm);">
                    <label for="contact-email" style="display: block; margin-bottom: 4px; font-weight: 600;"><?php echo LANG_FORM_EMAIL; ?></label>
                    <input type="email" id="contact-email" name="email" required style="
                        width: 100%; padding: 10px 14px; border: 1px solid var(--color-border);
                        border-radius: var(--radius-sm); font-family: var(--font-ui); font-size: 1rem;
                    ">
                </div>
                <div style="margin-bottom: var(--space-md);">
                    <label for="contact-message" style="display: block; margin-bottom: 4px; font-weight: 600;"><?php echo LANG_FORM_MESSAGE; ?></label>
                    <textarea id="contact-message" name="message" rows="5" required style="
                        width: 100%; padding: 10px 14px; border: 1px solid var(--color-border);
                        border-radius: var(--radius-sm); font-family: var(--font-ui); font-size: 1rem;
                        resize: vertical;
                    "></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;"><?php echo LANG_FORM_SEND; ?></button>
                <div id="contact-result" style="margin-top: var(--space-sm); display: none;"></div>
            </form>
        </div>
    </div>
</section>
