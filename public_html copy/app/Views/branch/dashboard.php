<?php include __DIR__ . '/../layouts/admin_header.php'; ?>
<div class="admin-content">
    <h1>Панель филиала</h1>
    <div class="stats-grid">
        <div class="stat-card"><div class="stat-number"><?= $new_requests ?></div><div class="stat-label">Новые заявки</div></div>
        <div class="stat-card"><div class="stat-number"><?= $total_requests ?></div><div class="stat-label">Всего заявок</div></div>
        <div class="stat-card"><div class="stat-number"><?= $masters_count ?></div><div class="stat-label">Мастеров</div></div>
        <div class="stat-card"><div class="stat-number">78%</div><div class="stat-label">Загрузка</div></div>
    </div>
    <div class="flex gap-3">
        <a href="/branch/requests" class="btn btn-red">Обработать заявки</a>
        <a href="/branch/schedule" class="btn btn-outline">Расписание</a>
    </div>
</div>
<?php include __DIR__ . '/../layouts/admin_footer.php'; ?>