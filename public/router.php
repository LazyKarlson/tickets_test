<?php
// Роутер для встроенного PHP сервера

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Если запрос начинается с /api, перенаправляем на api.php
if (strpos($uri, '/api') === 0) {
    require __DIR__ . '/api.php';
    return true;
}

// Для статических файлов возвращаем false (PHP сервер обработает их сам)
if (file_exists(__DIR__ . $uri) && is_file(__DIR__ . $uri)) {
    return false;
}

// Для всех остальных запросов возвращаем index.html
if ($uri === '/' || !file_exists(__DIR__ . $uri)) {
    if (file_exists(__DIR__ . '/index.html')) {
        require __DIR__ . '/index.html';
        return true;
    }
}

return false;

