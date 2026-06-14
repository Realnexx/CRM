<?php
/**
 * Reyal CRM - Entry Point
 */

// Start Session with secure settings
session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
]);

// Load Configuration
require_once '../config/app.php';
require_once '../config/database.php';
require_once '../app/helpers/functions.php';

// Composer Autoloader
if (file_exists('../vendor/autoload.php')) {
    require_once '../vendor/autoload.php';
}

// Simple Router (Semi-MVC)
$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : 'dashboard';
$params = explode('/', $url);

$controllerName = 'DashboardController';
$methodName = 'index';

if (!empty($params[0])) {
    $controllerName = ucfirst($params[0]) . 'Controller';
    unset($params[0]);
}

if (!empty($params[1])) {
    $methodName = $params[1];
    unset($params[1]);
}

// Controller File Path
$controllerPath = '../app/controllers/' . $controllerName . '.php';

if (file_exists($controllerPath)) {
    require_once $controllerPath;
    
    if (class_exists($controllerName)) {
        $controller = new $controllerName();
        
        if (method_exists($controller, $methodName)) {
            call_user_func_array([$controller, $methodName], array_values($params));
        } else {
            // Method not found - 404
            http_response_code(404);
            die("Method $methodName not found in $controllerName");
        }
    } else {
        die("Controller class $controllerName not found");
    }
} else {
    // Controller not found - 404
    http_response_code(404);
    die("Controller file $controllerName.php not found");
}
