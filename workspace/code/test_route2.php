<?php
require_once '/var/www/html/bootstrap.php';

$core = cmsCore::getInstance();
$core->route('/about/');
$core->defineController();

echo 'ctype_default from config: ';
var_dump(cmsConfig::get('ctype_default'));

$controller = cmsCore::getController($core->controller, $core->request);

// Same request object?
echo 'Same request? ' . ($core->request === $controller->request ? 'YES' : 'NO') . "\n";

// Call parseRoute
$action_name = $controller->parseRoute($core->uri);
echo 'parseRoute returned: ' . $action_name . "\n";

// Check what was set on the request
echo 'ctype_name from $controller->request: ';
var_dump($controller->request->get('ctype_name'));
echo 'slug from $controller->request: ' . $controller->request->get('slug') . "\n";

// Check route definition
$routes = $controller->loadRoutes();
foreach ($routes as $i => $route) {
    if (isset($route['ctype_name'])) {
        echo "Route $i ctype_name value: ";
        var_dump($route['ctype_name']);
        break;
    }
}
