<?php include __DIR__ . '/../layouts/admin_header.php'; ?>
<div class="admin-content">
    <h1>Модерация отзывов</h1>
    <?php if (empty($pending)): ?>
        <div class="card empty-state p-8"><p class="text-steel">Нет отзывов, ожидающих модерации.</p></div>
    <?php else: ?>
        <div class="card table-wrap">
            <table class="admin-table">
                <thead><tr><th>ID</th><th>Клиент</th><th>Услуга</th><th>Оценка</th><th>Текст</th><th>Дата</th><th>Действия</th></tr></thead>
                <tbody>
                    <?php foreach ($pending as $r): ?>
                        <tr>
                            <td>#<?= $r['id'] ?></td>
                            <td><?= htmlspecialchars($r['user_name'] ?? 'Клиент') ?></td>
                            <td><?= htmlspecialchars($r['service_name'] ?? '—') ?></td>
                            <td><span class="stars"><?= str_repeat('⭐', $r['rating']) ?></span></td>
                            <td><?= htmlspecialchars(mb_substr($r['text'] ?? '', 0, 60)) ?>…</td>
                            <td><?= date('d.m.Y', strtotime($r['created_at'])) ?></td>
                            <td>
                                <form method="POST" style="display:inline-flex;gap:0.3rem;">
                                    <input type="hidden" name="review_id" value="<?= $r['id'] ?>">
                                    <button type="submit" name="action" value="approve" class="btn btn-sm btn-ok">Одобрить</button>
                                    <button type="submit" name="action" value="reject" class="btn btn-sm btn-outline">Отклонить</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/../layouts/admin_footer.php'; ?>