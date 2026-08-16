<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Админ-панель RemZona10' ?></title>
    <link rel="stylesheet" href="/assets/css/admin.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<div class="admin-wrapper">
    <aside class="admin-sidebar">
        <div class="logo"><img src="/assets/images/logo-white.svg" alt="RemZona10"></div>
        <ul>
            <?php if ($_SESSION['user_role'] === 'admin'): ?>
            <?php var_dump($_SESSION['user_role']); ?>
                <li><a href="/admin" class="<?= (basename($_SERVER['REQUEST_URI']) == 'admin') ? 'active' : '' ?>">📊 Дашборд сети</a></li>
                <li><a href="/admin/branches">🏢 Филиалы</a></li>
                <li><a href="/admin/users">👤 Пользователи</a></li>
                <li><a href="/admin/staff">👥 Сотрудники</a></li>
                <li><a href="/admin/settings">⚙️ Настройки</a></li>
                <li><a href="/admin/analytics">📈 Аналитика</a></li>
                <li><a href="/admin/reviews">⭐ Модерация отзывов</a></li>
                <li><a href="/admin/orders">📦 Заказы клиентов</a></li>
                <li><a href="/branch">← Панель филиала</a></li>
            <?php elseif ($_SESSION['user_role'] === 'manager'): ?>
                <li><a href="/branch" class="<?= (basename($_SERVER['REQUEST_URI']) == 'branch') ? 'active' : '' ?>">📊 Дашборд</a></li>
                <li><a href="/branch/requests">📩 Заявки</a></li>
                <li><a href="/branch/schedule">📅 Расписание</a></li>
                <li><a href="/branch/masters">🔧 Мастера</a></li>
                <li><a href="/branch/services">🛠️ Услуги</a></li>
                <li><a href="/branch/stock">📦 Склад</a></li>
                <li><a href="/branch/reports">📊 Отчёты</a></li>
                <li><a href="/branch/settings">⚙️ Настройки филиала</a></li>
            <?php elseif ($_SESSION['user_role'] === 'master'): ?>
                <li><a href="/master" class="<?= (basename($_SERVER['REQUEST_URI']) == 'master') ? 'active' : '' ?>">📋 Мои заказы</a></li>
                <li><a href="/master/schedule">📅 График</a></li>
                <li><a href="/master/reviews">⭐ Отзывы</a></li>
                <li><a href="/master/photo">📸 Фотоотчёт</a></li>
            <?php endif; ?>
        </ul>
        <div class="logout">
            <a href="/logout">🚪 Выйти</a>
            <?php if (in_array($_SESSION['user_role'], ['admin', 'manager'])): ?>
                <a href="/account" style="display:block; margin-top:8px;">← Личный кабинет</a>
            <?php endif; ?>
        </div>
    </aside>
    <main class="admin-content">