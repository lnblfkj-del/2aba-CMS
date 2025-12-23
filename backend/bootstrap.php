<?php
// Simple bootstrap to simulate ThinkPHP-like bootstrapping without external dependencies.
// This file enables demonstration responses even when Composer packages are unavailable.

declare(strict_types=1);

// Autoload app namespace when vendor autoload is missing (offline development scenario).
spl_autoload_register(function ($class) {
    $prefix = 'app\\';
    $baseDir = __DIR__ . '/app/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

// Simple request helper used by the demo router.
function request_method(): string
{
    return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
}

function request_path(): string
{
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    $uri = explode('?', $uri)[0];
    return rtrim($uri, '/') ?: '/';
}

function json_response(array $payload, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    exit;
}
