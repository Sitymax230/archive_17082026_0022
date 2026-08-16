<?php $active_tab = 'dashboard'; ?>
<?php include __DIR__ . '/../layouts/sidebar.php'; ?>
<div class="dashboard-grid">
    <!-- Левая колонка -->
    <div>
        <?php if ($upcoming): ?>
            <div class="card upcoming-card p-5">
                <div class="flex items-center justify-between border-b border-line pb-3 mb-4">
                    <span class="font-display font-bold text-sm">Ближайшая запись</span>
                    <span class="status-badge status-<?= $upcoming['status'] ?>"><?= $upcoming['status'] ?></span>
                </div>
                <div class="flex flex-wrap items-center gap-4">
                    <span class="service-icon-small">🔧</span>
                    <div class="flex-1">
                        <h3 class="font-display text-base font-bold"><?= htmlspecialchars($upcoming['service_name']) ?></h3>
                        <p class="text-sm text-steel"><?= date('d.m.Y H:i', strtotime($upcoming['desired_time'])) ?> · <?= htmlspecialchars($upcoming['branch_name']) ?></p>
                        <p class="text-sm text-steel">Мастер: <?= htmlspecialchars($upcoming['master_name'] ?? 'Будет назначен') ?></p>
                    </div>
                    <div class="actions">
                        <a href="/account/request/<?= $upcoming['id'] ?>" class="btn btn-dark btn-sm">Детали и чат</a>
                        <a href="/account/requests" class="btn btn-outline btn-sm">Все записи</a>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="card empty-state p-8">
                <p class="text-steel">Активных записей нет</p>
                <a href="/booking/step1" class="btn btn-red mt-4">Записаться</a>
            </div>
        <?php endif; ?>

        <div class="quick-actions">
            <a href="/account/garage" class="card card-hover p-5 flex items-center justify-between">
                <div>
                    <p class="font-display font-bold text-sm">Мой гараж</p>
                    <p class="text-sm text-steel"><?= count($cars) ?> авто</p>
                </div>
                <svg class="icon-chevron" viewBox="0 0 24 24"><path d="M9 18l6-6-6-6"/></svg>
            </a>
            <a href="/account/bonuses" class="card card-hover p-5 flex items-center justify-between relative overflow-hidden">
                <div class="absolute inset-0 bg-brand/5"></div>
                <div class="relative">
                    <p class="font-display font-bold text-sm">Бонусы</p>
                    <p class="font-display text-2xl font-bold"><?= $balance ?> <span class="text-sm font-normal text-steel">баллов</span></p>
                </div>
                <svg class="icon-chevron" viewBox="0 0 24 24"><path d="M9 18l6-6-6-6"/></svg>
            </a>
        </div>
    </div>

    <!-- Правая колонка -->
    <div class="space-y-4">
        <div class="card p-5">
            <p class="font-display font-bold text-sm">Быстрые действия</p>
            <div class="mt-3 space-y-2">
                <a href="/booking/step1" class="flex items-center gap-3 rounded-xl border border-line px-4 py-3 hover:border-brand hover:text-brand transition">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                    Записаться на сервис
                </a>
                <a href="/account/garage" class="flex items-center gap-3 rounded-xl border border-line px-4 py-3 hover:border-brand hover:text-brand transition">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 18L19 18M5 6L19 6M5 12L19 12"/></svg>
                    Обновить пробег
                </a>
                <a href="/account/bonuses" class="flex items-center gap-3 rounded-xl border border-line px-4 py-3 hover:border-brand hover:text-brand transition">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    Копировать реферальную ссылку
                </a>
            </div>
        </div>
        <div class="card p-5">
            <div class="flex items-center gap-2 border-b border-line pb-3 mb-3">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M22 7L12 13 2 7"/></svg>
                <span class="font-display font-bold text-sm">Последние уведомления</span>
            </div>
            <?php foreach (array_slice($requests, 0, 3) as $r): ?>
                <div class="notification-item">
                    <span class="font-bold text-sm">#<?= $r['id'] ?>: <?= htmlspecialchars($r['service_name']) ?></span>
                    <span class="text-steel text-xs">статус: <?= $r['status'] ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>