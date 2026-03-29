<?php

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

session_name(SESSION_NAME);
session_start();

spl_autoload_register(function (string $class): void {
    $paths = [
        __DIR__ . '/../app/controllers/' . $class . '.php',
        __DIR__ . '/../app/models/'      . $class . '.php',
    ];
    foreach ($paths as $file) {
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

$routes = require_once __DIR__ . '/../routes/web.php';

$method = $_SERVER['REQUEST_METHOD'];
$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$base = str_replace('/public/index.php', '', $_SERVER['SCRIPT_NAME']);
$base = str_replace('/public', '', $base);
$uri  = str_replace($base, '', $uri);
$uri  = '/' . trim($uri, '/');
if ($uri === '//') $uri = '/';

$routeKey = $method . ' ' . $uri;

$uriClean = strtok($uri, '?');
$routeKeyClean = $method . ' ' . $uriClean;

if (isset($routes[$routeKey])) {
    [$controllerName, $action] = $routes[$routeKey];
} elseif (isset($routes[$routeKeyClean])) {
    [$controllerName, $action] = $routes[$routeKeyClean];
} else {
    // 404
    http_response_code(404);
    require_once __DIR__ . '/../app/views/layouts/404.php';
    exit;
}

$controller = new $controllerName();
$controller->$action();
