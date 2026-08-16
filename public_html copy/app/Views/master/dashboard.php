<?php include __DIR__ . '/../layouts/admin_header.php'; ?>
<div class="admin-content">
    <h1>Мои заказы</h1>
    <div class="card table-wrap">
        <table class="admin-table">
            <thead><tr><th>ID</th><th>Клиент</th><th>Услуга</th><th>Время</th><th>Статус</th><th>Действия</th></tr></thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr><td colspan="6" class="text-center text-steel py-4">Назначенных заказов пока нет.</td></tr>
                <?php else: ?>
                    <?php foreach ($orders as $o): ?>
                        <tr>
                            <td>#<?= $o['id'] ?></td>
                            <td><?= htmlspecialchars($o['client_name'] ?? '') ?></td>
                            <td><?= htmlspecialchars($o['service_name']) ?></td>
                            <td><?= date('d.m.Y H:i', strtotime($o['desired_time'])) ?></td>
                            <td><span class="status-badge status-<?= $o['status'] ?>"><?= $o['status'] ?></span></td>
                            <td><a href="/master/order/<?= $o['id'] ?>" class="btn btn-sm btn-dark">Открыть</a></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../layouts/admin_footer.php'; ?>