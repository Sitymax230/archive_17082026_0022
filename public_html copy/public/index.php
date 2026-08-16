<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
// public/index.php
session_start();

// Подключаем автозагрузку и конфиг
require_once __DIR__ . '/../config/autoload.php';
require_once __DIR__ . '/../config/routes.php';

// Определяем метод и URI
$method = $_SERVER['REQUEST_METHOD'];
$uri = $_GET['route'] ?? 'index';

// Запускаем роутер
use App\Helpers\Router;
Router::dispatch($method, $uri);