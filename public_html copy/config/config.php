<?php
// config/config.php

return [
    'db' => [
        'host'     => getenv('DB_HOST') ?: 'localhost',
        'name'     => getenv('DB_NAME') ?: 'k91140vj_rz10',
        'user'     => getenv('DB_USER') ?: 'k91140vj_rz10',
        'pass'     => getenv('DB_PASS') ?: 'kJnke*w3wg&U',
        'charset'  => getenv('DB_CHARSET') ?: 'utf8mb4',
    ],
    'email' => [
        'host'     => getenv('SMTP_HOST') ?: 'smtp.yandex.ru',
        'port'     => getenv('SMTP_PORT') ?: 465,
        'user'     => getenv('SMTP_USER') ?: 'no-reply@remzona.ru',
        'pass'     => getenv('SMTP_PASS') ?: '',
        'secure'   => getenv('SMTP_SECURE') ?: 'ssl',
    ],
    'site' => [
        'url'      => getenv('SITE_URL') ?: 'http://remzona10.local/',
        'upload'   => getenv('UPLOAD_DIR') ?: 'uploads/',
    ],
    'session' => [
        'name' => 'remzona_sid',
        'lifetime' => 86400 * 7, // 7 дней
    ],
];