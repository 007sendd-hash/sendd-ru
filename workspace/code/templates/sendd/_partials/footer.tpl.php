<?php
/**
 * Sendd — footer partial
 * @var cmsTemplate $this
 */
?>
<footer class="footer section--soft">
    <div class="container">
        <div class="footer__grid">
            <div class="footer__col">
                <h4 class="footer__heading"><?php echo LANG_FOOTER_SERVICES; ?></h4>
                <ul>
                    <li><a href="/services-sms/">SMS</a></li>
                    <li><a href="/services-email/">Email</a></li>
                    <li><a href="/services-telegram/">Telegram</a></li>
                    <li><a href="/services-voicecode/">VoiceCode</a></li>
                    <li><a href="/api/">API</a></li>
                </ul>
            </div>
            <div class="footer__col">
                <h4 class="footer__heading"><?php echo LANG_FOOTER_COMPANY; ?></h4>
                <ul>
                    <li><a href="/about/"><?php echo LANG_NAV_ABOUT; ?></a></li>
                    <li><a href="/portfolio/"><?php echo LANG_NAV_PORTFOLIO; ?></a></li>
                    <li><a href="/blog/"><?php echo LANG_NAV_BLOG; ?></a></li>
                    <li><a href="/contacts/"><?php echo LANG_NAV_CONTACTS; ?></a></li>
                </ul>
            </div>
            <div class="footer__col">
                <h4 class="footer__heading"><?php echo LANG_FOOTER_HELP; ?></h4>
                <ul>
                    <li><a href="/faq/">FAQ</a></li>
                    <li><a href="/price/"><?php echo LANG_NAV_PRICE; ?></a></li>
                    <li><a href="/privacy-policy/"><?php echo LANG_NAV_PRIVACY; ?></a></li>
                    <li><a href="/public-oferta/"><?php echo LANG_NAV_OFERTA; ?></a></li>
                </ul>
            </div>
            <div class="footer__col footer__col--brand">
                <img src="<?php echo $this->getTemplateFilePath('assets/images/sendd_logo.webp'); ?>"
                     alt="Sendd"
                     width="120"
                     height="40"
                     class="footer__logo"
                     loading="lazy">
                <p class="text-muted">&copy; <?php echo date('Y'); ?> Sendd. <?php echo LANG_FOOTER_RIGHTS; ?></p>
            </div>
        </div>
    </div>
</footer>
