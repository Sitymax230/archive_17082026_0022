<?php
/**
 * check.php – полная диагностика проекта RemZona10 (v3.0)
 * - Проверяет наличие файлов, папок
 * - Явно подключает контроллеры, модели, хелперы и проверяет классы/методы
 * - Проверяет конфиг, .env, расширения PHP, БД, маршруты
 * - Выводит подробный отчёт с возможностью сворачивания
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

$rootDir = __DIR__ . '/..';
if (!is_dir($rootDir . '/app')) {
    $rootDir = __DIR__;
}

// Подключаем автозагрузку (она может не сработать, но мы будем подключать файлы явно)
$autoloadPath = $rootDir . '/config/autoload.php';
if (file_exists($autoloadPath)) {
    require_once $autoloadPath;
}

// Подключаем конфиг
$configPath = $rootDir . '/config/config.php';
if (file_exists($configPath)) {
    $GLOBALS['config'] = require $configPath;
} else {
    $GLOBALS['config'] = [];
}

// Подключаем маршруты
$routesPath = $rootDir . '/config/routes.php';
if (file_exists($routesPath)) {
    require_once $routesPath;
}

// --- Функции проверки ---

function checkFile($path) {
    global $rootDir;
    $full = $rootDir . '/' . $path;
    $exists = file_exists($full);
    $status = $exists ? '✅' : '❌';
    $color = $exists ? 'green' : 'red';
    return "<tr><td>$path</td><td style='color:$color; font-weight:bold;'>$status</td></tr>";
}

function checkDir($path) {
    global $rootDir;
    $full = $rootDir . '/' . $path;
    $exists = is_dir($full);
    $status = $exists ? '✅' : '❌';
    $color = $exists ? 'green' : 'red';
    return "<tr><td>$path</td><td style='color:$color; font-weight:bold;'>$status</td></tr>";
}

/**
 * Проверяет класс и его методы, явно подключая файл, если он существует.
 */
function checkClassWithFile($file, $class, $methods = []) {
    global $rootDir;
    $full = $rootDir . '/' . $file;
    $fileExists = file_exists($full);
    $classLoaded = false;
    $classExists = false;
    $methodStatus = [];

    if ($fileExists) {
        // Пытаемся подключить файл
        try {
            require_once $full;
            $classExists = class_exists($class, false);
            if ($classExists && !empty($methods)) {
                foreach ($methods as $method) {
                    $methodStatus[$method] = method_exists($class, $method);
                }
            }
        } catch (Throwable $e) {
            // Если ошибка при подключении – помечаем
            $classLoaded = false;
        }
    }

    $html = "<tr><td><strong>" . basename($file) . "</strong><br><span style='font-size:12px;color:#6c757d;'>" . $class . "</span></td>";
    // Файл
    $html .= "<td style='color:" . ($fileExists ? 'green' : 'red') . ";font-weight:bold;'>" . ($fileExists ? '✅' : '❌') . "</td>";
    // Класс
    $html .= "<td style='color:" . ($classExists ? 'green' : 'red') . ";font-weight:bold;'>" . ($classExists ? '✅' : '❌') . "</td>";
    // Методы
    if (empty($methods)) {
        $html .= "<td>—</td>";
    } else {
        $html .= "<td>";
        foreach ($methods as $method) {
            $exists = $methodStatus[$method] ?? false;
            $html .= "<span style='color:" . ($exists ? 'green' : 'red') . ";font-weight:bold;'>" . ($exists ? '✅' : '❌') . "</span> $method ";
        }
        $html .= "</td>";
    }
    $html .= "</tr>";
    return $html;
}

function checkExtension($name) {
    $loaded = extension_loaded($name);
    $status = $loaded ? '✅' : '❌';
    $color = $loaded ? 'green' : 'red';
    return "<tr><td>$name</td><td style='color:$color; font-weight:bold;'>$status</td></tr>";
}

function checkDatabase() {
    global $rootDir;
    $configPath = $rootDir . '/config/config.php';
    if (!file_exists($configPath)) {
        return "<tr><td>Подключение к БД</td><td style='color:red;'>❌ config.php не найден</td></tr>";
    }
    $config = require $configPath;
    if (!isset($config['db'])) {
        return "<tr><td>Подключение к БД</td><td style='color:red;'>❌ параметры БД отсутствуют</td></tr>";
    }
    $db = $config['db'];
    try {
        $pdo = new PDO("mysql:host={$db['host']};dbname={$db['name']};charset={$db['charset']}", $db['user'], $db['pass']);
        return "<tr><td>Подключение к БД</td><td style='color:green; font-weight:bold;'>✅ Успешно</td></tr>";
    } catch (PDOException $e) {
        return "<tr><td>Подключение к БД</td><td style='color:red;'>❌ Ошибка: " . htmlspecialchars($e->getMessage()) . "</td></tr>";
    }
}

function checkRoute($method, $path, $handler) {
    $status = '❌';
    $color = 'red';
    $details = '';
    if (is_string($handler) && strpos($handler, '@') !== false) {
        list($controller, $action) = explode('@', $handler);
        $controllerClass = 'App\\Controllers\\' . $controller;
        if (class_exists($controllerClass)) {
            if (method_exists($controllerClass, $action)) {
                $status = '✅';
                $color = 'green';
                $details = ' (контроллер и метод существуют)';
            } else {
                $details = ' (метод ' . $action . ' не найден)';
            }
        } else {
            $details = ' (контроллер ' . $controllerClass . ' не найден)';
        }
    } elseif (is_callable($handler)) {
        $status = '✅';
        $color = 'green';
        $details = ' (callable)';
    } else {
        $details = ' (неизвестный обработчик)';
    }
    return "<tr><td>$method</td><td>$path</td><td>" . htmlspecialchars($handler) . "</td><td style='color:$color; font-weight:bold;'>$status $details</td></tr>";
}

function checkConfig() {
    global $rootDir;
    $configPath = $rootDir . '/config/config.php';
    if (!file_exists($configPath)) return "<tr><td>config.php</td><td style='color:red;'>❌ файл не найден</td></tr>";
    $config = require $configPath;
    $keys = ['db', 'email', 'site'];
    $allOk = true;
    $details = [];
    foreach ($keys as $k) {
        if (!isset($config[$k])) {
            $allOk = false;
            $details[] = "отсутствует секция '$k'";
        }
    }
    if ($allOk) {
        return "<tr><td>config.php</td><td style='color:green;font-weight:bold;'>✅ все обязательные секции присутствуют</td></tr>";
    } else {
        return "<tr><td>config.php</td><td style='color:red;'>❌ " . implode(', ', $details) . "</td></tr>";
    }
}

function checkEnv() {
    global $rootDir;
    $envPath = $rootDir . '/.env';
    if (!file_exists($envPath)) {
        return "<tr><td>.env</td><td style='color:orange;'>⚠️ файл не найден (но может использоваться config.php)</td></tr>";
    }
    $content = file_get_contents($envPath);
    $vars = ['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASS', 'SMTP_HOST', 'SMTP_USER'];
    $missing = [];
    foreach ($vars as $v) {
        if (strpos($content, "$v=") === false) {
            $missing[] = $v;
        }
    }
    if (empty($missing)) {
        return "<tr><td>.env</td><td style='color:green;font-weight:bold;'>✅ найден, все ключевые переменные присутствуют</td></tr>";
    } else {
        return "<tr><td>.env</td><td style='color:orange;'>⚠️ отсутствуют переменные: " . implode(', ', $missing) . "</td></tr>";
    }
}

// --- Получение маршрутов ---
$routes = [];
try {
    $reflection = new ReflectionClass('App\\Helpers\\Router');
    $prop = $reflection->getProperty('routes');
    $prop->setAccessible(true);
    $routes = $prop->getValue();
} catch (Exception $e) {}

// --- Списки для проверки ---

// 1. Папки
$dirs = ['app', 'config', 'public', 'public/assets', 'public/assets/css', 'public/assets/js',
         'public/assets/images', 'public/assets/uploads', 'public/assets/uploads/cars',
         'public/assets/uploads/reports', 'public/assets/uploads/products', 'public/assets/uploads/temp',
         'cron', 'sql', 'app/Views', 'app/Views/layouts', 'app/Views/public', 'app/Views/account',
         'app/Views/branch', 'app/Views/master', 'app/Views/admin'];

// 2. Файлы (общие)
$files = [
    '.env', '.htaccess', 'README.md',
    'config/config.php', 'config/routes.php', 'config/autoload.php',
    'public/index.php', 'public/.htaccess',
    'public/assets/css/style.css', 'public/assets/css/admin.css', 'public/assets/css/bootstrap.min.css',
    'public/assets/js/main.js', 'public/assets/js/admin.js', 'public/assets/js/chat.js', 'public/assets/js/share.js',
    'app/Helpers/EmailSender.php', 'app/Helpers/ImageGenerator.php', 'app/Helpers/UploadHelper.php',
    'app/Helpers/SecurityHelper.php', 'app/Helpers/Router.php',
    'app/Models/Database.php', 'app/Models/Model.php',
    'cron/remind_requests.php', 'cron/send_mileage_reminders.php', 'cron/clean_temp_files.php',
    'sql/schema.sql',
];

// 3. Контроллеры (файл → класс → методы)
$controllerChecks = [
    ['app/Controllers/Controller.php', 'App\\Controllers\\Controller', []],
    ['app/Controllers/AuthController.php', 'App\\Controllers\\AuthController', ['loginForm', 'login', 'logout', 'registerForm', 'register']],
    ['app/Controllers/AccountController.php', 'App\\Controllers\\AccountController', ['dashboard', 'requests', 'requestDetail', 'garage', 'addCar', 'editCar', 'bonuses', 'reviews', 'addReview', 'settings', 'updateSettings', 'addCarForm', 'editCarForm']],
    ['app/Controllers/BranchController.php', 'App\\Controllers\\BranchController', ['dashboard', 'requests', 'requestEdit', 'updateRequest', 'schedule', 'masters', 'services', 'saveService', 'stock', 'reports', 'settings', 'updateSettings', 'map']],
    ['app/Controllers/MasterController.php', 'App\\Controllers\\MasterController', ['dashboard', 'orderDetail', 'uploadReport', 'updatePrice', 'schedule', 'reviews', 'list', 'profile', 'photo']],
    ['app/Controllers/AdminController.php', 'App\\Controllers\\AdminController', ['dashboard', 'branches', 'users', 'staff', 'settings', 'updateSettings', 'analytics', 'orders']],
    ['app/Controllers/RequestController.php', 'App\\Controllers\\RequestController', ['step1', 'step1Post', 'step2', 'step2Post', 'step3', 'step3Post', 'step4', 'submit']],
    ['app/Controllers/ServiceController.php', 'App\\Controllers\\ServiceController', ['catalog', 'show']],
    ['app/Controllers/ShopController.php', 'App\\Controllers\\ShopController', ['catalog', 'product', 'cart', 'addToCart', 'updateCart', 'checkout', 'order']],
    ['app/Controllers/ChatController.php', 'App\\Controllers\\ChatController', ['send', 'poll']],
    ['app/Controllers/ReviewController.php', 'App\\Controllers\\ReviewController', ['list', 'moderate', 'add']],
    ['app/Controllers/ShareController.php', 'App\\Controllers\\ShareController', ['show', 'generate']],
    ['app/Controllers/PageController.php', 'App\\Controllers\\PageController', ['index']],
    ['app/Controllers/BonusController.php', 'App\\Controllers\\BonusController', ['index', 'referral']],
];

// 4. Модели (файл → класс → методы)
$modelChecks = [
    ['app/Models/User.php', 'App\\Models\\User', ['findByEmail', 'create', 'verifyPassword', 'updateRole']],
    ['app/Models/Car.php', 'App\\Models\\Car', ['getByUser', 'getDefaultPhoto']],
    ['app/Models/Request.php', 'App\\Models\\Request', ['getDetailed', 'getByUser', 'getPendingForBranch', 'updateStatus']],
    ['app/Models/Branch.php', 'App\\Models\\Branch', ['getServices', 'getMasters', 'getNearby']],
    ['app/Models/Service.php', 'App\\Models\\Service', ['getAvailableSlots']],
    ['app/Models/Master.php', 'App\\Models\\Master', ['getWithUser', 'getSchedule', 'updateRating', 'getAllWithDetails']],
    ['app/Models/Review.php', 'App\\Models\\Review', ['getByUser', 'getByMaster', 'getAverageRating']],
    ['app/Models/PhotoReport.php', 'App\\Models\\PhotoReport', ['getByOrder']],
    ['app/Models/Chat.php', 'App\\Models\\Chat', ['getNewMessages', 'markAsRead', 'getByOrder']],
    ['app/Models/Product.php', 'App\\Models\\Product', ['getByBranch']],
    ['app/Models/Bonus.php', 'App\\Models\\Bonus', ['getBalance', 'getHistory', 'addBonus']],
    ['app/Models/ShopOrder.php', 'App\\Models\\ShopOrder', ['getByUser', 'getWithItems', 'getItems', 'getAllWithUsers']],
];

// 5. Хелперы (файл → класс → методы)
$helperChecks = [
    ['app/Helpers/Router.php', 'App\\Helpers\\Router', ['add', 'dispatch']],
    ['app/Helpers/EmailSender.php', 'App\\Helpers\\EmailSender', ['send', 'sendManagerNotification', 'sendClientNotification']],
    ['app/Helpers/UploadHelper.php', 'App\\Helpers\\UploadHelper', ['uploadCarPhoto', 'uploadReportPhoto']],
    ['app/Helpers/ImageGenerator.php', 'App\\Helpers\\ImageGenerator', ['generateShareImage']],
    ['app/Helpers/SecurityHelper.php', 'App\\Helpers\\SecurityHelper', ['generateCsrf', 'verifyCsrf', 'escape', 'sanitize']],
];

// 6. Представления (проверка файлов)
$viewFiles = [
    'app/Views/layouts/header.php', 'app/Views/layouts/footer.php', 'app/Views/layouts/sidebar.php',
    'app/Views/layouts/admin_header.php', 'app/Views/layouts/admin_footer.php',
    'app/Views/public/index.php', 'app/Views/public/services.php', 'app/Views/public/service.php',
    'app/Views/public/masters.php', 'app/Views/public/master.php', 'app/Views/public/branches.php',
    'app/Views/public/shop.php', 'app/Views/public/product.php', 'app/Views/public/cart.php',
    'app/Views/public/checkout.php', 'app/Views/public/booking_step1.php', 'app/Views/public/booking_step2.php',
    'app/Views/public/booking_step3.php', 'app/Views/public/booking_step4.php', 'app/Views/public/booking_success.php',
    'app/Views/public/login.php', 'app/Views/public/register.php',
    'app/Views/account/dashboard.php', 'app/Views/account/requests.php', 'app/Views/account/request.php',
    'app/Views/account/garage.php', 'app/Views/account/car_form.php', 'app/Views/account/bonuses.php',
    'app/Views/account/reviews.php', 'app/Views/account/settings.php', 'app/Views/account/share.php',
    'app/Views/branch/dashboard.php', 'app/Views/branch/requests.php', 'app/Views/branch/request_edit.php',
    'app/Views/branch/schedule.php', 'app/Views/branch/masters.php', 'app/Views/branch/services.php',
    'app/Views/branch/stock.php', 'app/Views/branch/reports.php', 'app/Views/branch/settings.php',
    'app/Views/master/dashboard.php', 'app/Views/master/order.php', 'app/Views/master/schedule.php',
    'app/Views/master/reviews.php',
    'app/Views/admin/dashboard.php', 'app/Views/admin/branches.php', 'app/Views/admin/users.php',
    'app/Views/admin/staff.php', 'app/Views/admin/settings.php', 'app/Views/admin/analytics.php',
    'app/Views/admin/reviews_moderate.php', 'app/Views/admin/orders.php',
];

// 7. Расширения PHP
$extensions = ['pdo', 'pdo_mysql', 'gd', 'json', 'session', 'fileinfo'];

// --- Статистика ---
$totalFiles = count($files) + count($viewFiles);
$okFiles = 0;
foreach (array_merge($files, $viewFiles) as $f) if (file_exists($rootDir.'/'.$f)) $okFiles++;

$totalDirs = count($dirs);
$okDirs = 0;
foreach ($dirs as $d) if (is_dir($rootDir.'/'.$d)) $okDirs++;

$totalChecks = count($controllerChecks) + count($modelChecks) + count($helperChecks);
$okChecks = 0;
foreach (array_merge($controllerChecks, $modelChecks, $helperChecks) as $c) {
    $file = $c[0];
    $class = $c[1];
    $methods = $c[2];
    $full = $rootDir . '/' . $file;
    if (file_exists($full)) {
        try {
            require_once $full;
            if (class_exists($class, false)) {
                $allMethodsExist = true;
                foreach ($methods as $m) {
                    if (!method_exists($class, $m)) $allMethodsExist = false;
                }
                if ($allMethodsExist) $okChecks++;
            }
        } catch (Throwable $e) {}
    }
}

$dbOk = false;
$config = $GLOBALS['config'];
if (isset($config['db'])) {
    try {
        new PDO("mysql:host={$config['db']['host']};dbname={$config['db']['name']}", $config['db']['user'], $config['db']['pass']);
        $dbOk = true;
    } catch (Exception $e) {}
}

// --- Вывод ---
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Диагностика RemZona10 v3.0</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f8f9fa; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
        h1 { color: #E63946; border-bottom: 3px solid #E63946; padding-bottom: 10px; }
        h2 { margin-top: 30px; color: #0c0e12; border-bottom: 2px solid #e9ecef; padding-bottom: 8px; cursor: pointer; }
        h2:hover { background: #f1f3f5; }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        th { text-align: left; padding: 8px 12px; background: #f1f3f5; font-weight: 600; }
        td { padding: 6px 12px; border-bottom: 1px solid #e9ecef; }
        .summary { background: #f1f3f5; padding: 15px; border-radius: 8px; margin-top: 20px; }
        .badge { display: inline-block; padding: 2px 10px; border-radius: 12px; font-size: 13px; font-weight: bold; }
        .badge-ok { background: #d4edda; color: #155724; }
        .badge-fail { background: #f8d7da; color: #721c24; }
        .badge-warn { background: #fff3cd; color: #856404; }
        .green { color: green; }
        .red { color: red; }
        .orange { color: #e67e22; }
        .collapsible { display: none; }
        .collapsible.show { display: table-row-group; }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('h2').forEach(function(header) {
                header.addEventListener('click', function() {
                    var next = this.nextElementSibling;
                    while (next && next.tagName !== 'TABLE') {
                        next = next.nextElementSibling;
                    }
                    if (next) {
                        next.classList.toggle('show');
                    }
                });
            });
        });
    </script>
</head>
<body>
<div class="container">
    <h1>🔍 Диагностика проекта RemZona10 (v3.0)</h1>
    <p>Проверяет файлы, папки, контроллеры, модели, хелперы, конфиги, маршруты, расширения PHP и БД.</p>
    <p><strong>Корневая директория:</strong> <?= htmlspecialchars($rootDir) ?></p>
    <p><strong>Время проверки:</strong> <?= date('d.m.Y H:i:s') ?></p>

    <!-- Папки -->
    <h2>📁 Папки</h2>
    <table><tr><th>Путь</th><th>Статус</th></tr>
        <?php foreach ($dirs as $d) echo checkDir($d); ?>
    </table>

    <!-- Файлы (общие) -->
    <h2>📄 Файлы (общие)</h2>
    <table><tr><th>Файл</th><th>Статус</th></tr>
        <?php foreach ($files as $f) echo checkFile($f); ?>
    </table>

    <!-- Представления -->
    <h2>📄 Файлы представлений (Views)</h2>
    <table><tr><th>Файл</th><th>Статус</th></tr>
        <?php foreach ($viewFiles as $f) echo checkFile($f); ?>
    </table>

    <!-- Контроллеры -->
    <h2>🧩 Контроллеры и методы</h2>
    <table>
        <tr><th>Файл / Класс</th><th>Файл</th><th>Класс</th><th>Методы</th></tr>
        <?php foreach ($controllerChecks as $c) echo checkClassWithFile($c[0], $c[1], $c[2]); ?>
    </table>

    <!-- Модели -->
    <h2>🗃️ Модели и методы</h2>
    <table>
        <tr><th>Файл / Класс</th><th>Файл</th><th>Класс</th><th>Методы</th></tr>
        <?php foreach ($modelChecks as $c) echo checkClassWithFile($c[0], $c[1], $c[2]); ?>
    </table>

    <!-- Хелперы -->
    <h2>🔧 Хелперы и методы</h2>
    <table>
        <tr><th>Файл / Класс</th><th>Файл</th><th>Класс</th><th>Методы</th></tr>
        <?php foreach ($helperChecks as $c) echo checkClassWithFile($c[0], $c[1], $c[2]); ?>
    </table>

    <!-- Конфиг -->
    <h2>⚙️ Конфигурация</h2>
    <table><tr><th>Проверка</th><th>Результат</th></tr>
        <?php echo checkConfig(); ?>
        <?php echo checkEnv(); ?>
    </table>

    <!-- Расширения PHP -->
    <h2>⚙️ Расширения PHP</h2>
    <table><tr><th>Расширение</th><th>Статус</th></tr>
        <?php foreach ($extensions as $ext) echo checkExtension($ext); ?>
    </table>

    <!-- Подключение к БД -->
    <h2>🗄️ Подключение к БД</h2>
    <table><tr><th>Проверка</th><th>Результат</th></tr>
        <?php echo checkDatabase(); ?>
    </table>

    <!-- Маршруты -->
    <h2>🧭 Маршруты</h2>
    <?php if (empty($routes)): ?>
        <p style="color:orange;">⚠️ Маршруты не найдены.</p>
    <?php else: ?>
        <table><tr><th>Метод</th><th>Путь</th><th>Обработчик</th><th>Статус</th></tr>
            <?php foreach ($routes as $route) echo checkRoute($route['method'], $route['path'], $route['handler']); ?>
        </table>
    <?php endif; ?>

    <!-- Сводка -->
    <h2>📊 Сводка</h2>
    <div class="summary">
        <p><span class="badge <?= ($okFiles == $totalFiles) ? 'badge-ok' : 'badge-fail' ?>">✅ Файлы: <?= $okFiles ?> / <?= $totalFiles ?></span></p>
        <p><span class="badge <?= ($okDirs == $totalDirs) ? 'badge-ok' : 'badge-fail' ?>">✅ Каталоги: <?= $okDirs ?> / <?= $totalDirs ?></span></p>
        <p><span class="badge <?= ($okChecks == $totalChecks && $totalChecks > 0) ? 'badge-ok' : 'badge-fail' ?>">✅ Классы и методы (контроллеры+модели+хелперы): <?= $okChecks ?> / <?= $totalChecks ?></span></p>
        <p><span class="badge <?= extension_loaded('pdo') && extension_loaded('pdo_mysql') ? 'badge-ok' : 'badge-fail' ?>">
            <?= extension_loaded('pdo') && extension_loaded('pdo_mysql') ? '✅ PDO MySQL доступен' : '❌ PDO MySQL НЕ доступен' ?>
        </span></p>
        <p><span class="badge <?= $dbOk ? 'badge-ok' : 'badge-fail' ?>"><?= $dbOk ? '✅ Подключение к БД успешно' : '❌ Ошибка подключения к БД' ?></span></p>
        <p><span class="badge <?= !empty($routes) ? 'badge-ok' : 'badge-warn' ?>">🧭 Маршрутов: <?= count($routes) ?></span></p>
        <p><span class="badge <?= isset($GLOBALS['config']['db']) ? 'badge-ok' : 'badge-fail' ?>">
            <?= isset($GLOBALS['config']['db']) ? '✅ config.php содержит секцию db' : '❌ в config.php отсутствует секция db' ?>
        </span></p>
        <p><span class="badge <?= file_exists($rootDir.'/.env') ? 'badge-ok' : 'badge-warn' ?>">
            <?= file_exists($rootDir.'/.env') ? '✅ .env найден' : '⚠️ .env не найден (можно использовать config.php)' ?>
        </span></p>
    </div>
    <p style="margin-top:20px; color:#6c757d;">Кликните на заголовок категории, чтобы свернуть/развернуть таблицу.</p>
</div>
</body>
</html>