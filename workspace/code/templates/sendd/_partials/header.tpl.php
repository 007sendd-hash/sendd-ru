<?php
/**
 * Sendd — header partial
 * Logo, navigation, language switch (real page reload)
 * @var cmsTemplate $this
 */
$current_lang = $sendd_lang ?? 'ru';
$other_lang = $current_lang === 'ru' ? 'en' : 'ru';
$switch_url = '?lang=' . $other_lang;
if (!empty($_SERVER['QUERY_STRING'])) {
    $switch_url = preg_replace('/lang=(ru|en)/', 'lang=' . $other_lang, $_SERVER['QUERY_STRING']);
    if (strpos($switch_url, 'lang=') === false) {
        $switch_url = '?' . $_SERVER['QUERY_STRING'] . '&lang=' . $other_lang;
    } else {
        $switch_url = '?' . $switch_url;
    }
}
?>
<header class="header">
    <div class="container">
        <div class="header__inner">
            <a href="/" class="header__logo" aria-label="Sendd — на главную">
                <img src="<?php echo $this->getTemplateFilePath('assets/images/sendd_logo.webp'); ?>"
                     alt="Sendd"
                     width="135"
                     height="45">
            </a>

            <nav class="header__nav" aria-label="<?php echo defined('LANG_NAV_MAIN') ? LANG_NAV_MAIN : 'Main menu'; ?>">
                <button class="header__burger" aria-expanded="false" aria-controls="main-menu" aria-label="<?php echo defined('LANG_MENU_TOGGLE') ? LANG_MENU_TOGGLE : 'Menu'; ?>">
                    <span></span><span></span><span></span>
                </button>
                <ul id="main-menu" class="header__menu">
                    <li><a href="/"        class="header__link"><?php echo defined('LANG_NAV_HOME')     ? LANG_NAV_HOME     : 'Home'; ?></a></li>
                    <li><a href="/services/" class="header__link"><?php echo defined('LANG_NAV_SERVICES') ? LANG_NAV_SERVICES : 'Services'; ?></a></li>
                    <li><a href="/price/"   class="header__link"><?php echo defined('LANG_NAV_PRICE')    ? LANG_NAV_PRICE    : 'Pricing'; ?></a></li>
                    <li><a href="/api/"     class="header__link"><?php echo defined('LANG_NAV_API')      ? LANG_NAV_API      : 'API'; ?></a></li>
                    <li><a href="/blog/"    class="header__link"><?php echo defined('LANG_NAV_BLOG')     ? LANG_NAV_BLOG     : 'Blog'; ?></a></li>
                    <li><a href="/about/"   class="header__link"><?php echo defined('LANG_NAV_ABOUT')    ? LANG_NAV_ABOUT    : 'About'; ?></a></li>
                    <li><a href="/contacts/" class="header__link"><?php echo defined('LANG_NAV_CONTACTS')? LANG_NAV_CONTACTS : 'Contacts'; ?></a></li>
                </ul>
            </nav>

            <div class="header__actions">
                <a href="<?php echo $switch_url; ?>" class="header__lang-switch" aria-label="<?php echo defined('LANG_SWITCH_LANG') ? LANG_SWITCH_LANG : 'Switch language'; ?>">
                    <span class="<?php echo $current_lang === 'ru' ? 'active' : ''; ?>">RU</span>
                    <span class="separator">|</span>
                    <span class="<?php echo $current_lang === 'en' ? 'active' : ''; ?>">EN</span>
                </a>
            </div>
        </div>
    </div>
</header>
