<h1><?= htmlspecialchars($service['name']) ?></h1>
<div class="service-detail">
    <p><?= htmlspecialchars($service['description'] ?? '') ?></p>
    <p><strong>Цена:</strong> от <?= number_format($service['price_from'], 0, ',', ' ') ?> ₽</p>
    <p><strong>Длительность:</strong> <?= $service['duration_minutes'] ?> минут</p>
    <p><strong>Филиал:</strong> <?= htmlspecialchars($service['branch_name']) ?> (<?= htmlspecialchars($service['address']) ?>)</p>

    <h3>Выберите мастера</h3>
    <form method="GET" action="/booking/step1">
        <input type="hidden" name="service_id" value="<?= $service['id'] ?>">
        <input type="hidden" name="branch_id" value="<?= $service['branch_id'] ?>">
        <div class="masters-select">
            <?php foreach ($masters as $m): ?>
                <label class="master-option">
                    <input type="radio" name="master_id" value="<?= $m['id'] ?>">
                    <img src="<?= $m['photo'] ?: '/assets/images/default-avatar.png' ?>" alt="">
                    <span><?= htmlspecialchars($m['full_name']) ?> (⭐ <?= number_format($m['rating'], 1) ?>)</span>
                </label>
            <?php endforeach; ?>
        </div>
        <h3>Выберите дату и время</h3>
        <input type="date" name="date" value="<?= $selected_date ?>" min="<?= date('Y-m-d') ?>" class="field">
        <div class="slot-list">
            <?php foreach ($slots as $slot): ?>
                <button type="button" class="slot-btn" data-time="<?= $slot ?>" onclick="document.getElementById('selected-time').value=this.dataset.time; this.classList.toggle('selected')">
                    <?= $slot ?>
                </button>
            <?php endforeach; ?>
        </div>
        <input type="hidden" name="time" id="selected-time">
        <button type="submit" class="btn btn-red">Записаться</button>
    </form>
</div>