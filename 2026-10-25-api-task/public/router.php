<?php
declare(strict_types=1);
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
if ($path === '/') {
    require __DIR__ . '/index.html';
    return true;
}
if (str_starts_with($path, '/api/')) {
    require __DIR__ . '/api.php';
    return true;
}
if (is_file(__DIR__ . $path)) {
    return false;
}
http_response_code(404);
echo 'Not found';
