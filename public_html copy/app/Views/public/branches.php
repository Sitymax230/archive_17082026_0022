<h1>Филиалы</h1>
<div id="map" style="height:300px;background:#e9ecef;border-radius:14px;display:flex;align-items:center;justify-content:center;margin-bottom:1.5rem;">Карта (здесь будет интерактивная карта)</div>
<div class="branch-list">
    <?php foreach ($branches as $b): ?>
        <div class="branch-item">
            <h3><?= htmlspecialchars($b['name']) ?></h3>
            <p><?= htmlspecialchars($b['address']) ?></p>
            <div class="branch-meta">
                <span>⭐ <?= number_format($b['rating'], 1) ?></span>
                <span>🕒 <?= htmlspecialchars($b['working_hours'] ?? '09:00–21:00') ?></span>
                <span>📞 <?= htmlspecialchars($b['phone']) ?></span>
            </div>
            <a href="/booking/step1?branch_id=<?= $b['id'] ?>" class="btn btn-red btn-sm">Записаться сюда</a>
        </div>
    <?php endforeach; ?>
</div>