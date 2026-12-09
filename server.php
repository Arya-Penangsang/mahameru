<?php

/**
 * Laravel - Built-in Server Router with Security Hardening
 */

$uri = urldecode(
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? ''
);

// Block dotfiles like /.htaccess, /.env, /.git
if (preg_match('/^\/\./', $uri) || str_contains($uri, '/.')) {
    http_response_code(403);
    header('Content-Type: text/plain');
    echo '403 Forbidden: Access to configuration files is denied.';
    exit;
}

// Block HTTP OPTIONS if requested directly
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(405);
    header('Allow: GET, POST, PUT, DELETE, PATCH');
    exit;
}

// Serve existing static files in public directory, EXCEPT sensitive files
if ($uri !== '/' && file_exists(__DIR__.'/public'.$uri)) {
    return false;
}

require_once __DIR__.'/public/index.php';
