<h1>Все услуги</h1>
<div class="filter-bar">
    <label>Филиал:</label>
    <select onchange="location.href='?branch='+this.value" class="field">
        <option value="">Все</option>
        <?php foreach ($branches as $b): ?>
            <option value="<?= $b['id'] ?>" <?= ($selected_branch == $b['id']) ? 'selected' : '' ?>><?= htmlspecialchars($b['name']) ?></option>
        <?php endforeach; ?>
    </select>
</div>
<div class="services-grid">
    <?php foreach ($services as $s): ?>
        <div class="service-card" onclick="location.href='/service/<?= $s['id'] ?>'">
            <div class="service-icon">🔧</div>
            <h3><?= htmlspecialchars($s['name']) ?></h3>
            <p><?= htmlspecialchars($s['description'] ?? '') ?></p>
            <div class="service-meta">
                <span class="price">от <?= number_format($s['price_from'], 0, ',', ' ') ?> ₽</span>
                <span class="duration">⏱ <?= $s['duration_minutes'] ?> мин</span>
            </div>
        </div>
    <?php endforeach; ?>
</div>