<?php include __DIR__ . '/../layouts/admin_header.php'; ?>
<div class="admin-content">
    <h1>Мои отзывы</h1>
    <div class="card p-5">
        <div class="flex items-center gap-4">
            <span class="font-display text-4xl font-bold">4.9</span>
            <div><div class="stars">⭐⭐⭐⭐⭐</div><p class="text-sm text-steel">312 отзывов · за месяц 23</p></div>
        </div>
    </div>
    <div class="mt-4 grid gap-3">
        <?php foreach ($reviews as $r): ?>
            <div class="card p-4">
                <div class="flex items-center justify-between"><span class="font-bold"><?= htmlspecialchars($r['client_name']) ?></span><span class="stars"><?= str_repeat('⭐', $r['rating']) ?></span></div>
                <p class="mt-1 text-sm text-steel">«<?= htmlspecialchars($r['text']) ?>»</p>
                <p class="text-xs text-steel mt-2"><?= date('d.m.Y', strtotime($r['created_at'])) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php include __DIR__ . '/../layouts/admin_footer.php'; ?>