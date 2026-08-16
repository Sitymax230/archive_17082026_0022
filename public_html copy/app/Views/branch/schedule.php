<?php include __DIR__ . '/../layouts/admin_header.php'; ?>
<div class="admin-content">
    <h1>Расписание мастеров</h1>
    <div class="card table-wrap">
        <table class="admin-table">
            <thead><tr><th>Мастер</th><?php foreach ($weekDates as $d): ?><th><?= date('d.m', strtotime($d)) ?></th><?php endforeach; ?></tr></thead>
            <tbody>
                <?php foreach ($masters as $m): ?>
                    <tr><td><strong><?= htmlspecialchars($m['full_name']) ?></strong></td>
                        <?php foreach ($weekDates as $d): ?>
                            <td><?php $slots = $schedule[$m['id']][$d] ?? []; if (!empty($slots)): ?><span class="text-warn">занято: <?= implode(', ', $slots) ?></span><?php else: ?><span class="text-ok">свободен</span><?php endif; ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../layouts/admin_footer.php'; ?>