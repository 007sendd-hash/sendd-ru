<?php
// Create content template directory if needed
$content_dir = '/var/www/html/templates/sendd/content';
if (!is_dir($content_dir)) {
    mkdir($content_dir, 0755, true);
    echo "Created $content_dir\n";
}

// Write the smart dispatcher template
$dispatcher = <<<'TEMPLATE'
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
TEMPLATE;

file_put_contents($content_dir . '/pages_item.tpl.php', $dispatcher);
echo "Written pages_item.tpl.php\n";

// Database connection
$mysqli = new mysqli('mysql', 'icms_user', 'icms_pass_2024', 'instantcms');
if ($mysqli->connect_error) {
    die("DB connection failed: " . $mysqli->connect_error);
}

// Pages to create: slug => [title, seo_desc, seo_keys]
$pages = [
    'about' => [
        'title' => 'О компании Sendd',
        'content' => '<p>Sendd — надёжный сервис для массовых и транзакционных рассылок. Мы работаем на рынке более 10 лет и обеспечиваем доставку сообщений в более чем 150 странах мира.</p>
<p>Наша платформа позволяет отправлять SMS, Email, Telegram и VoiceCode сообщения с высокой скоростью и доставляемостью. Мы используем прямые подключения к операторам связи и современные протоколы шифрования.</p>
<h2>Наша миссия</h2>
<p>Сделать коммуникацию между бизнесом и клиентами простой, надёжной и доступной. Мы помогаем компаниям любого размера автоматизировать отправку уведомлений, верификацию пользователей и маркетинговые рассылки.</p>
<h2>Почему выбирают нас</h2>
<ul>
<li>Более 10 лет на рынке рассылок</li>
<li>Покрытие в 150+ странах</li>
<li>Техническая поддержка 24/7</li>
<li>API с SDK для популярных языков программирования</li>
<li>Честные цены без скрытых платежей</li>
<li>Бесплатный тестовый период для новых клиентов</li>
</ul>',
        'seo_desc' => 'Надёжный сервис SMS, Email и Telegram рассылок. Более 10 лет на рынке, 150+ стран покрытия, техподдержка 24/7.',
        'seo_keys' => 'рассылки, SMS рассылка, Email рассылка, Telegram рассылка, VoiceCode, сервис рассылок, Sendd',
    ],
    'price' => [
        'title' => 'Тарифы на рассылки',
        'content' => '<p>Актуальные тарифы на SMS, Email, Telegram и VoiceCode рассылки.</p>',
        'seo_desc' => 'Тарифы на SMS от 0,19 ₽, Email от 0,009 ₽. Калькулятор стоимости. Бесплатный тестовый период.',
        'seo_keys' => 'тарифы, цены, стоимость SMS, цена Email рассылки, калькулятор, Telegram, VoiceCode',
    ],
    'api' => [
        'title' => 'API для интеграции',
        'content' => '<p>REST API для интеграции сервиса рассылок в ваши приложения и системы.</p>',
        'seo_desc' => 'REST API для SMS, Email и Telegram рассылок. SDK для PHP, Python, Node.js, Go. Webhook-уведомления.',
        'seo_keys' => 'API, REST API, SMS API, Email API, Telegram API, SDK, интеграция, webhook',
    ],
    'faq' => [
        'title' => 'Часто задаваемые вопросы',
        'content' => '<p>Ответы на самые популярные вопросы о сервисе Sendd.</p>',
        'seo_desc' => 'Ответы на частые вопросы о SMS, Email, Telegram и VoiceCode рассылках. Доставка, тарифы, оплата, тестовый период.',
        'seo_keys' => 'FAQ, вопросы, ответы, SMS, Email, Telegram, VoiceCode, доставка, тарифы',
    ],
    'services' => [
        'title' => 'Услуги рассылок',
        'content' => '<p>Полный спектр услуг для массовых и транзакционных рассылок.</p>',
        'seo_desc' => 'SMS, Email, Telegram и VoiceCode рассылки. Массовые и транзакционные отправки с аналитикой доставки.',
        'seo_keys' => 'услуги, SMS рассылка, Email рассылка, Telegram бот, VoiceCode, массовые рассылки',
    ],
    'contacts' => [
        'title' => 'Контакты',
        'content' => '<p>Свяжитесь с нами удобным способом.</p>',
        'seo_desc' => 'Свяжитесь с нами: email, телефон, адрес. Техподдержка 24/7. Ответим в течение 24 часов.',
        'seo_keys' => 'контакты, связь, поддержка, email, телефон, адрес',
    ],
    'blog' => [
        'title' => 'Блог',
        'content' => '<p>Статьи и новости о SMS и Email маркетинге, верификации пользователей и API-интеграциях.</p>',
        'seo_desc' => 'Статьи о SMS и Email маркетинге, верификации пользователей, API-интеграциях и новостях сервиса.',
        'seo_keys' => 'блог, статьи, SMS маркетинг, Email маркетинг, верификация, API интеграция',
    ],
    'portfolio' => [
        'title' => 'Портфолио',
        'content' => '<p>Примеры успешных проектов и кейсов внедрения рассылок.</p>',
        'seo_desc' => 'Кейсы внедрения рассылок: SMS, Email, Telegram. Примеры проектов и результаты для бизнеса.',
        'seo_keys' => 'портфолио, кейсы, проекты, SMS, Email, Telegram, внедрение',
    ],
    'privacy-policy' => [
        'title' => 'Политика конфиденциальности',
        'content' => '<h2>1. Общие положения</h2>
<p>Настоящая Политика конфиденциальности определяет порядок обработки и защиты персональных данных пользователей сервиса Sendd.</p>
<h2>2. Какие данные мы собираем</h2>
<p>Мы собираем только те данные, которые необходимы для оказания услуг: имя, email, номер телефона, платёжные реквизиты.</p>
<h2>3. Как мы используем данные</h2>
<p>Собранные данные используются исключительно для: регистрации и аутентификации, оказания услуг связи, выставления счетов, технической поддержки.</p>
<h2>4. Защита данных</h2>
<p>Мы применяем современные методы шифрования и организационные меры для защиты ваших данных от несанкционированного доступа.</p>
<h2>5. Передача данных третьим лицам</h2>
<p>Мы не передаём ваши персональные данные третьим лицам, за исключением случаев, предусмотренных законодательством РФ.</p>',
        'seo_desc' => 'Политика обработки персональных данных. Как мы собираем, храним и защищаем ваши данные.',
        'seo_keys' => 'политика конфиденциальности, персональные данные, защита данных, обработка данных',
    ],
    'public-oferta' => [
        'title' => 'Публичная оферта',
        'content' => '<h2>1. Предмет договора</h2>
<p>Настоящий договор является публичной офертой и определяет условия оказания услуг связи сервисом Sendd.</p>
<h2>2. Термины и определения</h2>
<p>Исполнитель — сервис Sendd. Заказчик — физическое или юридическое лицо, акцептовавшее настоящую оферту.</p>
<h2>3. Порядок оказания услуг</h2>
<p>Услуги оказываются после регистрации и пополнения баланса. Доставка сообщений осуществляется в соответствии с выбранным тарифом.</p>
<h2>4. Права и обязанности сторон</h2>
<p>Исполнитель обязуется обеспечить качественную доставку сообщений. Заказчик обязуется использовать сервис в законных целях.</p>
<h2>5. Ответственность сторон</h2>
<p>Стороны несут ответственность в соответствии с законодательством РФ и условиями настоящего договора.</p>
<h2>6. Реквизиты</h2>
<p>Полные реквизиты исполнителя указаны в разделе «Контакты» на сайте sendd.ru.</p>',
        'seo_desc' => 'Договор публичной оферты на оказание услуг связи. Условия и порядок оказания услуг.',
        'seo_keys' => 'публичная оферта, договор, условия, оказание услуг связи',
    ],
    'services-sms' => [
        'title' => 'SMS рассылки',
        'content' => '<p>SMS рассылки с высокой доставляемостью для бизнеса любого размера.</p>',
        'seo_desc' => 'SMS рассылки с высокой доставляемостью. Персонализация, аналитика, API. Бесплатный тестовый период.',
        'seo_keys' => 'SMS, рассылка, массовая рассылка, транзакционные SMS, уведомления',
    ],
    'services-email' => [
        'title' => 'Email рассылки',
        'content' => '<p>Массовые и транзакционные Email рассылки с персонализацией и аналитикой.</p>',
        'seo_desc' => 'Email рассылки с высокой доставляемостью. Персонализация, аналитика, API. Бесплатный тестовый период.',
        'seo_keys' => 'Email, рассылка, email маркетинг, транзакционные письма, шаблоны',
    ],
    'services-telegram' => [
        'title' => 'Telegram рассылки',
        'content' => '<p>Массовые рассылки через Telegram с персонализацией и аналитикой доставки.</p>',
        'seo_desc' => 'Telegram рассылки с высокой доставляемостью. Персонализация, аналитика, API. Бесплатный тестовый период.',
        'seo_keys' => 'Telegram, бот, рассылка, мессенджер, уведомления, чат-бот',
    ],
    'services-voicecode' => [
        'title' => 'VoiceCode рассылки',
        'content' => '<p>Голосовая верификация пользователей через VoiceCode с высокой доставляемостью.</p>',
        'seo_desc' => 'VoiceCode рассылки с высокой доставляемостью. Голосовая верификация, аналитика, API. Бесплатный тестовый период.',
        'seo_keys' => 'VoiceCode, голосовая верификация, звонок, код подтверждения, безопасность',
    ],
];

$user_id = 1;
$category_id = 1;

$stmt = $mysqli->prepare(
    'INSERT INTO icms_con_pages (title, content, slug, seo_keys, seo_desc, seo_title, is_pub, user_id, category_id, date_pub)
     VALUES (?, ?, ?, ?, ?, ?, 1, ?, ?, NOW())
     ON DUPLICATE KEY UPDATE title=VALUES(title), content=VALUES(content), seo_keys=VALUES(seo_keys), seo_desc=VALUES(seo_desc), seo_title=VALUES(seo_title), is_pub=1'
);

foreach ($pages as $slug => $data) {
    $slug_bind = $slug;
    $title = $data['title'];
    $content = $data['content'];
    $seo_keys = $data['seo_keys'];
    $seo_desc = $data['seo_desc'];
    $seo_title = $data['title'] . ' — Sendd';

    $stmt->bind_param('ssssssii', $title, $content, $slug_bind, $seo_keys, $seo_desc, $seo_title, $user_id, $category_id);

    if ($stmt->execute()) {
        echo "Created page: $slug (id=" . $mysqli->insert_id . ")\n";
    } else {
        echo "Error for $slug: " . $stmt->error . "\n";
    }
}

$stmt->close();
$mysqli->close();

echo "\nAll pages created successfully!\n";
