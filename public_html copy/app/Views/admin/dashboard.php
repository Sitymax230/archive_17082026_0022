<?php include __DIR__ . '/../layouts/admin_header.php'; ?>
<div class="admin-content">
    <h1>Дашборд сети</h1>
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number"><?= $branches_count ?></div>
            <div class="stat-label">Филиалов</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $users_count ?></div>
            <div class="stat-label">Клиентов</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $staff_count ?></div>
            <div class="stat-label">Сотрудников</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">4.8</div>
            <div class="stat-label">Средний рейтинг</div>
        </div>
    </div>
    <div class="grid lg:grid-cols-2 gap-4">
        <div class="card p-5">
            <h3 class="font-display font-bold">Заявки за день</h3>
            <p class="text-2xl font-bold">47</p>
            <p class="text-sm text-ok">+12% к вчера</p>
        </div>
        <div class="card p-5">
            <h3 class="font-display font-bold">Выручка недели</h3>
            <p class="text-2xl font-bold">642 800 ₽</p>
            <p class="text-sm text-ok">+8%</p>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../layouts/admin_footer.php'; ?>