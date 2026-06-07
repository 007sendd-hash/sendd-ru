<?php
/**
 * Add clean URL routes to content controller routes.php
 * Run inside Docker container: docker exec icms_php php /tmp/add_route.php
 */

$content = file_get_contents('/var/www/html/system/controllers/content/routes.php');

// Route 1: Clean URL for default content type pages (e.g. /about/, /price/)
$insert = '        /* Clean URL route for default content type pages (e.g. /about/, /price/) */
        [
            \'pattern\'   => \'/^\/?(?!pages$|albums$)([a-z0-9\-_]+)\/?$/i\',
            \'action\'    => \'item_view\',
            \'ctype_name\' => cmsConfig::get(\'ctype_default\'),
            1           => \'slug\'
        ],
        /* Clean URL: ctype_name/slug for item pages (e.g. pages/about/) */
        [
            \'pattern\'   => \'/^([a-z0-9_]+)\/([a-z0-9\-_]+)\/?$/i\',
            \'action\'    => \'item_view\',
            1           => \'ctype_name\',
            2           => \'slug\'
        ],
';

$target = "        [
            'pattern'   => '/^([a-z0-9_]+)\-([a-z0-9_]+)\/([a-z0-9\-\/]+)\$/i',
            'action'    => 'category_view',";

$result = str_replace($target, $insert . $target, $content, $count);
echo "Replacements: $count" . PHP_EOL;

if ($count > 0) {
    file_put_contents('/var/www/html/system/controllers/content/routes.php', $result);
    echo "Routes added successfully" . PHP_EOL;
} else {
    echo "Target not found - routes may already exist" . PHP_EOL;
}
