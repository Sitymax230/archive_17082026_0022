<?php $active_tab = 'garage'; ?>
<?php include __DIR__ . '/../layouts/sidebar.php'; ?>
<div class="garage-page">
    <div class="flex items-center justify-between mb-4">
        <h2 class="font-display text-xl font-bold">Мой гараж</h2>
        <a href="/account/garage/add" class="btn btn-dark">+ Добавить автомобиль</a>
    </div>
    <?php if (empty($cars)): ?>
        <div class="card empty-state p-8"><p class="text-steel">У вас пока нет автомобилей.</p><a href="/account/garage/add" class="btn btn-red mt-4">Добавить авто</a></div>
    <?php else: ?>
        <div class="cars-grid">
            <?php foreach ($cars as $c): ?>
                <div class="car-card">
                    <div class="car-image">
                        <?php if ($c['photo']): ?>
                            <img src="<?= htmlspecialchars($c['photo']) ?>" alt="Фото авто">
                        <?php else: ?>
                            <svg class="car-silhouette" viewBox="0 0 120 80"><rect x="10" y="30" width="100" height="30" rx="6"/><rect x="30" y="15" width="60" height="20" rx="4"/><circle cx="30" cy="60" r="8"/><circle cx="90" cy="60" r="8"/></svg>
                            <span class="photo-placeholder">фото не загружено</span>
                        <?php endif; ?>
                        <span class="plate-badge"><?= htmlspecialchars($c['plate']) ?></span>
                    </div>
                    <div class="car-details">
                        <div class="car-header">
                            <h3 class="font-display font-bold"><?= htmlspecialchars($c['brand']) ?> <?= htmlspecialchars($c['model']) ?> <span class="text-steel font-normal">’<?= substr($c['year'], -2) ?></span></h3>
                            <a href="/account/garage/edit/<?= $c['id'] ?>" class="btn-edit">✎</a>
                        </div>
                        <p class="text-sm text-steel">VIN: <?= htmlspecialchars($c['vin'] ?? 'не указан') ?> · <?= number_format($c['mileage'], 0, ' ', ' ') ?> км</p>
                        <div class="reminders">
                            <div class="reminder">
                                <span class="text-sm">Замена масла</span>
                                <span class="text-sm"><?= $c['mileage'] % 10000 > 0 ? 'через ' . (10000 - ($c['mileage'] % 10000)) . ' км' : 'пора' ?></span>
                                <div class="bar"><div style="width: <?= min(100, round((10000 - ($c['mileage'] % 10000)) / 10000 * 100)) ?>%"></div></div>
                            </div>
                            <div class="reminder">
                                <span class="text-sm">Тормозные колодки</span>
                                <span class="text-sm"><?= $c['mileage'] % 30000 > 0 ? 'через ' . (30000 - ($c['mileage'] % 30000)) . ' км' : 'пора' ?></span>
                                <div class="bar"><div style="width: <?= min(100, round((30000 - ($c['mileage'] % 30000)) / 30000 * 100)) ?>%"></div></div>
                            </div>
                        </div>
                        <a href="/booking/step1?car_id=<?= $c['id'] ?>" class="btn btn-red btn-block mt-4">Нужен ремонт? Записаться в 1 клик</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>