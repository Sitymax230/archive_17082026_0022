<?php $active_tab = 'requests'; ?>
<?php include __DIR__ . '/../layouts/sidebar.php'; ?>
<div class="requests-list">
    <div class="flex items-center justify-between mb-4">
        <h2 class="font-display text-xl font-bold">Мои записи</h2>
        <span class="text-sm text-steel"><?= count($requests) ?> записей</span>
    </div>
    <?php if (empty($requests)): ?>
        <div class="card empty-state p-8"><p class="text-steel">У вас пока нет записей.</p><a href="/booking/step1" class="btn btn-red mt-4">Записаться</a></div>
    <?php else: ?>
        <?php foreach ($requests as $r): ?>
            <a href="/account/request/<?= $r['id'] ?>" class="card card-hover request-item p-4">
                <span class="service-icon-small">🔧</span>
                <div class="flex-1 min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-display font-bold"><?= htmlspecialchars($r['service_name']) ?></span>
                        <span class="status-badge status-<?= $r['status'] ?>"><?= $r['status'] ?></span>
                    </div>
                    <p class="text-sm text-steel"><?= date('d.m.Y H:i', strtotime($r['desired_time'])) ?> · <?= htmlspecialchars($r['branch_name']) ?></p>
                </div>
                <div class="text-right">
                    <span class="font-bold">от <?= number_format($r['price_from'] ?? 0, 0, ',', ' ') ?> ₽</span>
                </div>
                <svg class="icon-chevron" viewBox="0 0 24 24"><path d="M9 18l6-6-6-6"/></svg>
            </a>
        <?php endforeach; ?>
    <?php endif; ?>
</div>