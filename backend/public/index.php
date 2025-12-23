<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

$routes = require __DIR__ . '/../routes.php';
$method = request_method();
$path = request_path();
$key = $method . ' ' . $path;

if (isset($routes[$key])) {
    [$controllerClass, $action] = $routes[$key];
    $controller = new $controllerClass();

    // Extract numeric id from query for demo purposes.
    $id = isset($_GET['id']) ? (int) $_GET['id'] : null;
    $response = ($id !== null) ? $controller->$action($id) : $controller->$action();
    json_response($response);
}

json_response([
    'code' => 404,
    'message' => 'Route not found in demo router. Please ensure ThinkPHP routing is configured in production.',
    'data' => null,
], 404);
