<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'RemZona10 – автосервис с фотоотчётом' ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="icon" href="/assets/images/favicon.ico">
</head>
<body>
<header>
    <div class="container">
        <div class="logo">
            <a href="/"><img src="/assets/images/logo.svg" alt="RemZona10"></a>
        </div>
        <div class="header-phone">
            <a href="tel:+78001234567">+7 (800) 123-45-67</a>
        </div>
        <div class="header-actions">
            <!-- Выбор филиала (для всех) -->
            <select class="branch-selector" id="branch-selector">
                <?php if (isset($branches) && is_array($branches)): ?>
                    <?php foreach ($branches as $b): ?>
                        <option value="<?= $b['id'] ?>" <?= (isset($selected_branch) && $selected_branch == $b['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($b['name']) ?>
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>

            <?php if (isset($_SESSION['user_id'])): ?>
                <!-- Авторизован -->
                <span class="user-name"><?= htmlspecialchars($_SESSION['user_name'] ?? '') ?></span>
                <a href="/account">Личный кабинет</a>

                <!-- Кнопки для сотрудников -->
                <?php if (in_array($_SESSION['user_role'] ?? '', ['admin', 'manager', 'master'])): ?>
                    <?php if ($_SESSION['user_role'] === 'admin'): ?>
                        <a href="/admin" class="btn btn-sm btn-red">Админ-панель сети</a>
                    <?php elseif ($_SESSION['user_role'] === 'manager'): ?>
                        <a href="/branch" class="btn btn-sm btn-red">Панель филиала</a>
                    <?php elseif ($_SESSION['user_role'] === 'master'): ?>
                        <a href="/master" class="btn btn-sm btn-red">Мои заказы</a>
                    <?php endif; ?>
                <?php endif; ?>

                <a href="/logout">Выйти</a>
            <?php else: ?>
                <!-- Не авторизован -->
                <a href="/login">Вход</a>
                <a href="/register">Регистрация</a>
            <?php endif; ?>

            <a href="/cart" class="cart-link">Корзина <span id="cart-count"><?= array_sum($_SESSION['cart'] ?? []) ?></span></a>
            <a href="/booking/step1" class="btn btn-red btn-sm btn-pulse">Записаться</a>
        </div>
    </div>
</header>
<main>
    <div class="container">
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success_message']) ?></div>
            <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>
        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['error_message']) ?></div>
            <?php unset($_SESSION['error_message']); ?>
        <?php endif; ?>