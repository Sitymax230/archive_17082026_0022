#!/usr/bin/env php
<?php
// cron/clean_temp_files.php
$tempDir = __DIR__ . '/../public/assets/uploads/temp/';
$files = glob($tempDir . 'share_*.jpg');
$now = time();
foreach ($files as $file) {
    if (filemtime($file) < $now - 86400) { // старше 1 дня
        unlink($file);
    }
}