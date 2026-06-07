<?php
require_once '/var/www/html/bootstrap.php';

$core = cmsCore::getInstance();
$core->route('/about/');
$core->defineController();

echo "Testing full chain for /about/\n";
echo 'Controller: ' . $core->controller . "\n";
echo 'Action: ' . $core->uri_action . "\n";
echo 'URI: [' . $core->uri . "]\n";

// This is what executeAction does when it can't find action 'about'
$controller = cmsCore::getController($core->controller, $core->request);

// Simulate what executeAction does:
// $route_uri = $action_name = 'about'
$result = $controller->route('about');
echo 'route() returned: ';
var_dump($result);

// The route should set template output
$template = cmsTemplate::getInstance();
echo 'Template has body: ' . ($template->isBody() ? 'YES' : 'NO') . "\n";
if ($template->isBody()) {
    echo "Body set!\n";
} else {
    echo "No body - this is the 404 issue\n";
}
