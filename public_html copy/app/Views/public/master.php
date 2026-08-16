<h1><?= htmlspecialchars($master['full_name']) ?></h1>
<img src="<?= $master['photo'] ?: '/assets/images/default-avatar.png' ?>" alt="Фото мастера">
<p>Специализация: <?= htmlspecialchars($master['specialization']) ?></p>
<p>Стаж: <?= $master['experience'] ?> лет</p>
<p>Рейтинг: ⭐ <?= number_format($master['rating'], 1) ?></p>
<p>Филиал: <?= htmlspecialchars($master['branch_name']) ?></p>
<h3>Отзывы о мастере</h3>
<?php foreach ($reviews as $r): ?>
    <div class="review-item">
        <strong><?= htmlspecialchars($r['client_name']) ?></strong>
        <span>⭐ <?= $r['rating'] ?></span>
        <p><?= htmlspecialchars($r['text']) ?></p>
    </div>
<?php endforeach; ?>
<a href="/booking/step1?master_id=<?= $master['id'] ?>&branch_id=<?= $master['branch_id'] ?>" class="btn btn-red">Записаться к этому мастеру</a>