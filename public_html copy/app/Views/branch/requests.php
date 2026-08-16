<?php include __DIR__ . '/../layouts/admin_header.php'; ?>
<div class="admin-content">
    <h1>Очередь заявок</h1>
    <h3 class="font-display text-lg font-bold mt-4">Новые</h3>
    <div class="card table-wrap">
        <table class="admin-table">
            <thead><tr><th>ID</th><th>Клиент</th><th>Услуга</th><th>Время</th><th>Действия</th></tr></thead>
            <tbody>
                <?php foreach ($pending as $r): ?>
                    <tr>
                        <td>#<?= $r['id'] ?></td>
                        <td><?= htmlspecialchars($r['client_name']) ?></td>
                        <td><?= htmlspecialchars($r['service_name']) ?></td>
                        <td><?= date('d.m.Y H:i', strtotime($r['desired_time'])) ?></td>
                        <td><a href="/branch/request/<?= $r['id'] ?>" class="btn btn-sm btn-dark">Обработать</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <h3 class="font-display text-lg font-bold mt-4">Все заявки</h3>
    <div class="card table-wrap">
        <table class="admin-table">
            <thead><tr><th>ID</th><th>Клиент</th><th>Услуга</th><th>Время</th><th>Статус</th><th>Действия</th></tr></thead>
            <tbody>
                <?php foreach ($all as $r): ?>
                    <tr>
                        <td>#<?= $r['id'] ?></td>
                        <td><?= htmlspecialchars($r['client_name'] ?? '') ?></td>
                        <td><?= htmlspecialchars($r['service_name']) ?></td>
                        <td><?= date('d.m.Y H:i', strtotime($r['desired_time'])) ?></td>
                        <td><span class="status-badge status-<?= $r['status'] ?>"><?= $r['status'] ?></span></td>
                        <td><a href="/branch/request/<?= $r['id'] ?>">Редактировать</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../layouts/admin_footer.php'; ?>