<?php include __DIR__ . '/../layouts/admin_header.php'; ?>
<div class="admin-content">
    <h1>Заказы клиентов</h1>
    <div class="card table-wrap">
        <table class="admin-table">
            <thead><tr><th>ID</th><th>Клиент</th><th>Email</th><th>Сумма</th><th>Статус</th><th>Дата</th><th>Действия</th></tr></thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr><td colspan="7" class="text-center text-steel py-4">Заказов пока нет.</td></tr>
                <?php else: ?>
                    <?php foreach ($orders as $o): ?>
                        <tr>
                            <td>#<?= $o['id'] ?></td>
                            <td><?= htmlspecialchars($o['client_name'] ?? 'Гость') ?></td>
                            <td><?= htmlspecialchars($o['client_email'] ?? '—') ?></td>
                            <td><?= number_format($o['total'] ?? 0, 2) ?> ₽</td>
                            <td><span class="status-badge status-<?= $o['status'] ?? 'new' ?>"><?= $o['status'] ?? 'Новый' ?></span></td>
                            <td><?= date('d.m.Y H:i', strtotime($o['created_at'])) ?></td>
                            <td><a href="/admin/order/<?= $o['id'] ?>" class="btn btn-sm btn-dark">Детали</a></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../layouts/admin_footer.php'; ?>