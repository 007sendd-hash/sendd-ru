<?php
/**
 * Sendd — main layout
 * @var cmsTemplate $this
 */

/* Language detection: URL param → cookie → CMS default */
$sendd_lang = 'ru';
if (isset($_GET['lang']) && in_array($_GET['lang'], ['ru', 'en'])) {
    $sendd_lang = $_GET['lang'];
    setcookie('sendd_lang', $sendd_lang, time() + 86400 * 365, '/', '', false, true);
} elseif (isset($_COOKIE['sendd_lang']) && in_array($_COOKIE['sendd_lang'], ['ru', 'en'])) {
    $sendd_lang = $_COOKIE['sendd_lang'];
} elseif (isset($config->language) && in_array($config->language, ['ru', 'en'])) {
    $sendd_lang = $config->language;
}

$sendd_lang_file = __DIR__ . '/lang/' . $sendd_lang . '.php';
if (file_exists($sendd_lang_file)) {
    foreach (include $sendd_lang_file as $key => $val) {
        if (!defined($key)) { define($key, $val); }
    }
}

?><!DOCTYPE html>
<html lang="<?php echo $sendd_lang; ?>">
<head>
    <title><?php $this->title(); ?></title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="<?php echo cmsForm::getCSRFToken(); ?>">
<?php if (!$config->disable_copyright) { ?>
    <meta name="generator" content="InstantCMS">
<?php } ?>
<?php
    /* SEO metadata map — set page title/desc/keywords before head() */
    $sendd_uri = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
    $sendd_meta = [
        '' => [
            'title' => defined('LANG_HERO_TITLE') ? LANG_HERO_TITLE : $config->sitename,
            'desc'  => defined('LANG_HERO_SUBTITLE') ? LANG_HERO_SUBTITLE : '',
        ],
        'about' => [
            'title' => ($sendd_lang === 'ru' ? 'О компании Sendd' : 'About Sendd') . ' — ' . $config->sitename,
            'desc'  => $sendd_lang === 'ru'
                ? 'Надёжный сервис SMS, Email и Telegram рассылок. Более 10 лет на рынке, 150+ стран покрытия, техподдержка 24/7.'
                : 'Reliable SMS, Email and Telegram messaging service. 10+ years on the market, 150+ countries, 24/7 support.',
        ],
        'price' => [
            'title' => ($sendd_lang === 'ru' ? 'Тарифы на рассылки' : 'Pricing') . ' — ' . $config->sitename,
            'desc'  => $sendd_lang === 'ru'
                ? 'Тарифы на SMS от 0,19 ₽, Email от 0,009 ₽. Калькулятор стоимости. Бесплатный тестовый период.'
                : 'SMS rates from 0.35 ₽, Email from 0.009 ₽. Cost calculator. Free trial period.',
        ],
        'api' => [
            'title' => 'API ' . ($sendd_lang === 'ru' ? 'для интеграции' : 'for integration') . ' — ' . $config->sitename,
            'desc'  => $sendd_lang === 'ru'
                ? 'REST API для SMS, Email и Telegram рассылок. SDK для PHP, Python, Node.js, Go. Webhook-уведомления.'
                : 'REST API for SMS, Email and Telegram messaging. SDK for PHP, Python, Node.js, Go. Webhook notifications.',
        ],
        'faq' => [
            'title' => ($sendd_lang === 'ru' ? 'Часто задаваемые вопросы' : 'FAQ') . ' — ' . $config->sitename,
            'desc'  => $sendd_lang === 'ru'
                ? 'Ответы на частые вопросы о SMS, Email, Telegram и VoiceCode рассылках. Доставка, тарифы, оплата, тестовый период.'
                : 'Answers to common questions about SMS, Email, Telegram and VoiceCode messaging. Delivery, pricing, payment, trial.',
        ],
        'services' => [
            'title' => ($sendd_lang === 'ru' ? 'Услуги рассылок' : 'Services') . ' — ' . $config->sitename,
            'desc'  => $sendd_lang === 'ru'
                ? 'SMS, Email, Telegram и VoiceCode рассылки. Массовые и транзакционные отправки с аналитикой доставки.'
                : 'SMS, Email, Telegram and VoiceCode messaging. Mass and transactional sending with delivery analytics.',
        ],
        'contacts' => [
            'title' => ($sendd_lang === 'ru' ? 'Контакты' : 'Contacts') . ' — ' . $config->sitename,
            'desc'  => $sendd_lang === 'ru'
                ? 'Свяжитесь с нами: email, телефон, адрес. Техподдержка 24/7. Ответим в течение 24 часов.'
                : 'Contact us: email, phone, address. 24/7 support. We reply within 24 hours.',
        ],
        'blog' => [
            'title' => ($sendd_lang === 'ru' ? 'Блог' : 'Blog') . ' — ' . $config->sitename,
            'desc'  => $sendd_lang === 'ru'
                ? 'Статьи о SMS и Email маркетинге, верификации пользователей, API-интеграциях и новостях сервиса.'
                : 'Articles about SMS and Email marketing, user verification, API integrations and service news.',
        ],
        'portfolio' => [
            'title' => ($sendd_lang === 'ru' ? 'Портфолио' : 'Portfolio') . ' — ' . $config->sitename,
            'desc'  => $sendd_lang === 'ru'
                ? 'Кейсы внедрения рассылок: SMS, Email, Telegram. Примеры проектов и результаты для бизнеса.'
                : 'Case studies of messaging implementation: SMS, Email, Telegram. Project examples and business results.',
        ],
        'privacy-policy' => [
            'title' => ($sendd_lang === 'ru' ? 'Политика конфиденциальности' : 'Privacy Policy') . ' — ' . $config->sitename,
            'desc'  => $sendd_lang === 'ru'
                ? 'Политика обработки персональных данных. Как мы собираем, храним и защищаем ваши данные.'
                : 'Personal data processing policy. How we collect, store and protect your data.',
        ],
        'public-oferta' => [
            'title' => ($sendd_lang === 'ru' ? 'Публичная оферта' : 'Public Offer') . ' — ' . $config->sitename,
            'desc'  => $sendd_lang === 'ru'
                ? 'Договор публичной оферты на оказание услуг связи. Условия и порядок оказания услуг.'
                : 'Public offer agreement for communication services. Terms and conditions of service provision.',
        ],
    ];

    /* Service sub-pages */
    if (preg_match('#^services/(sms|email|telegram|voicecode)$#', $sendd_uri, $m)) {
        $svc_names = ['sms' => 'SMS', 'email' => 'Email', 'telegram' => 'Telegram', 'voicecode' => 'VoiceCode'];
        $svc = $svc_names[$m[1]];
        $sendd_meta[$sendd_uri] = [
            'title' => $svc . ' ' . ($sendd_lang === 'ru' ? 'рассылки' : 'messaging') . ' — ' . $config->sitename,
            'desc'  => $sendd_lang === 'ru'
                ? $svc . ' рассылки с высокой доставляемостью. Персонализация, аналитика, API. Бесплатный тестовый период.'
                : $svc . ' messaging with high deliverability. Personalization, analytics, API. Free trial period.',
        ];
    }

    if (isset($sendd_meta[$sendd_uri])) {
        $this->setPageTitle($sendd_meta[$sendd_uri]['title']);
        $this->setPageKeywords($sendd_meta[$sendd_uri]['title']);
        $this->setPageDescription($sendd_meta[$sendd_uri]['desc']);
    }

    /* Google Fonts: Inter (UI) + Cormorant Garamond (headings, Signifier alternative) */
    $this->addCSS('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Cormorant+Garamond:wght@500;700&display=swap', false);

    foreach (['variables', 'main', 'animations', 'responsive'] as $css_file) {
        $this->addCSS($this->getTemplateFilePath('assets/css/' . $css_file . '.css'));
    }
    $this->addJS($this->getTemplateFilePath('assets/js/main.js'));
    $this->addJS($this->getTemplateFilePath('assets/js/i18n.js'));

    $this->head();
?>
    <link rel="icon" href="<?php echo $this->getTemplateFilePath('assets/images/sendd_icon.webp'); ?>" type="image/webp">
</head>
<body id="<?php echo $device_type; ?>_device_type" data-device="<?php echo $device_type; ?>" class="<?php if(!empty($body_classes)) { ?><?php html(implode(' ', $body_classes)); ?><?php } ?>">

    <a href="#main-content" class="skip-link"><?php echo defined('LANG_SKIP_TO_CONTENT') ? LANG_SKIP_TO_CONTENT : 'Skip to content'; ?></a>

    <?php include __DIR__ . '/_partials/header.tpl.php'; ?>

    <main id="main-content">
        <?php
        $messages = cmsUser::getSessionMessages();
        if ($messages): ?>
            <div class="container" style="padding-top: var(--space-sm);">
                <?php foreach($messages as $message): ?>
                    <div style="padding: var(--space-sm); margin-bottom: 4px; background: <?php echo $message['class'] === 'error' ? '#ffe8e8' : '#e8f5e9'; ?>; border-radius: var(--radius-sm);">
                        <?php echo $message['text']; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($config->show_breadcrumbs && $core->uri && $this->isBreadcrumbs()): ?>
            <nav class="container" aria-label="Breadcrumb" style="padding-top: var(--space-sm);">
                <?php $this->breadcrumbs(['strip_last' => false]); ?>
            </nav>
        <?php endif; ?>

        <?php if ($this->isBody()): ?>
            <?php $this->block('before_body'); ?>
            <?php $this->body(); ?>
        <?php else: ?>
            <?php
            /* Clean URL router — map URLs to template files */
            $sendd_page = $sendd_uri ?: 'index';

            /* Service detail pages: /services/{slug}/ */
            if (preg_match('#^services/(sms|email|telegram|voicecode)$#', $sendd_page, $m)) {
                $sendd_template = __DIR__ . '/service.tpl.php';
            } else {
                $sendd_template = __DIR__ . '/' . $sendd_page . '.tpl.php';
            }

            if (file_exists($sendd_template)) {
                include $sendd_template;
            } else {
                include __DIR__ . '/404.tpl.php';
            }
            ?>
    </main>

    <?php include __DIR__ . '/_partials/footer.tpl.php'; ?>

    <?php if ($config->debug && cmsUser::isAdmin()): ?>
        <?php $this->renderAsset('ui/debug', ['core' => $core]); ?>
    <?php endif; ?>

    <script nonce="<?php echo $this->nonce; ?>"><?php echo $this->getLangJS('LANG_LOADING', 'LANG_ALL'); ?></script>
    <?php $this->printJavascriptTags(); ?>
    <?php $this->bottom(); ?>
</body>
</html>
