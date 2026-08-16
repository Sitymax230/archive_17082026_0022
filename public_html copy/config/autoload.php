<?php
// config/autoload.php

spl_autoload_register(function ($class) {
    // Префикс для пространства имён приложения (не используем, просто файлы)
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/../app/';

    // Если класс не начинается с App\, пропускаем
    if (strpos($class, $prefix) !== 0) {
        return;
    }

    // Убираем префикс
    $relative_class = substr($class, strlen($prefix));
    // Заменяем namespace на путь
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

// Подгружаем конфиг
$config = require __DIR__ . '/config.php';
// Сохраняем в глобальную переменную для доступа из любого места
$GLOBALS['config'] = $config;