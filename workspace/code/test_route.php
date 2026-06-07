<?php
require_once '/var/www/html/bootstrap.php';

$core = cmsCore::getInstance();

// Simulate request to /about/
$core->route('/about/');
$core->defineController();
echo 'Controller: ' . $core->controller . "\n";
echo 'Action: ' . $core->uri_action . "\n";
echo 'URI: [' . $core->uri . "]\n";

$controller = cmsCore::getController($core->controller, $core->request);
echo 'Controller class: ' . get_class($controller) . "\n";

// Now call the content controller's route method
$route_uri = $core->uri_action;
echo 'Route URI passed to content->route(): ' . $route_uri . "\n";

// Parse route manually
$action_name = $controller->parseRoute($core->uri);
echo 'parseRoute returned: ';
var_dump($action_name);

if ($action_name) {
    echo 'slug from request: ' . $core->request->get('slug', 'N/A') . "\n";
    echo 'ctype_name from request: ' . json_encode($core->request->get('ctype_name', 'N/A')) . "\n";
}

// Also let's check the routes directly
echo "\n--- Routes check ---\n";
$routes = $controller->loadRoutes();
foreach ($routes as $i => $route) {
    $pattern = $route['pattern'];
    $action = $route['action'];
    if (preg_match($pattern, $core->uri, $m)) {
        echo "MATCH route[$i]: $pattern -> $action, slug={$m[1]}\n";
    }
}
