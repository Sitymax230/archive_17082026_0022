<h1>Наши мастера</h1>
<div class="masters-grid">
    <?php foreach ($masters as $m): ?>
        <div class="master-card" onclick="location.href='/master/<?= $m['id'] ?>'">
            <div class="master-photo">
                <img src="<?= $m['photo'] ?: '/assets/images/default-avatar.png' ?>" alt="">
                <span class="master-rating">★ <?= number_format($m['rating'], 1) ?></span>
            </div>
            <h3><?= htmlspecialchars($m['full_name']) ?></h3>
            <p class="master-spec"><?= htmlspecialchars($m['specialization']) ?></p>
            <p class="master-meta">стаж <?= $m['experience'] ?> лет</p>
            <button class="btn btn-dark btn-sm" onclick="event.stopPropagation(); location.href='/booking/step1?master_id=<?= $m['id'] ?>&branch_id=<?= $m['branch_id'] ?>'">Записаться</button>
        </div>
    <?php endforeach; ?>
</div>