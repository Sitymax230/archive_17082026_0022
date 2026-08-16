<?php include __DIR__ . '/../layouts/admin_header.php'; ?>
<div class="admin-content">
    <h1>Мой график</h1>
    <div class="card p-5">
        <p>Здесь будет отображаться ваше расписание на неделю.</p>
        <ul class="mt-3">
            <?php if (!empty($orders)): ?>
                <?php foreach ($orders as $o): ?>
                    <li><?= date('d.m.Y H:i', strtotime($o['desired_time'])) ?> – <?= htmlspecialchars($o['service_name']) ?> (<?= htmlspecialchars($o['client_name'] ?? '') ?>)</li>
                <?php endforeach; ?>
            <?php else: ?>
                <li class="text-steel">Нет запланированных заказов.</li>
            <?php endif; ?>
        </ul>
    </div>
</div>
<?php include __DIR__ . '/../layouts/admin_footer.php'; ?>