<?php include __DIR__ . '/../layouts/admin_header.php'; ?>
<div class="admin-content">
    <h1>Отчёты филиала</h1>
    <div class="stats-grid">
        <div class="stat-card"><div class="stat-number"><?= number_format($total_revenue, 0, ',', ' ') ?> ₽</div><div class="stat-label">Общая выручка (оплаченные)</div></div>
        <div class="stat-card"><div class="stat-number"><?= $completed_count ?></div><div class="stat-label">Выполненных заказов</div></div>
    </div>
    <div class="card p-5"><p class="text-steel">Детальная аналитика по дням, услугам и мастерам будет доступна в следующей версии.</p></div>
</div>
<?php include __DIR__ . '/../layouts/admin_footer.php'; ?>