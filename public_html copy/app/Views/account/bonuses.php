<?php $active_tab = 'bonuses'; ?>
<?php include __DIR__ . '/../layouts/sidebar.php'; ?>
<div class="bonuses-page space-y-4">
    <div class="bonus-balance card p-6">
        <p class="text-sm text-steel">Бонусный баланс</p>
        <p class="balance text-3xl font-bold mt-1"><?= $balance ?> <span class="text-base font-normal text-steel">баллов ≈ <?= number_format($balance, 0, ',', ' ') ?> ₽</span></p>
        <?php
        $level = 'Новичок';
        $progress = min(100, round($balance / 500 * 100));
        if ($balance >= 1500) { $level = 'Железный друг'; $progress = 100; }
        elseif ($balance >= 500) { $level = 'Постоянный клиент'; $progress = min(100, round(($balance - 500) / 1000 * 100)); }
        ?>
        <div class="level-info mt-3">
            <span>Уровень: <strong><?= $level ?></strong></span>
            <span><?= $balance < 1500 ? 'До следующего: '.(1500 - $balance).' баллов' : '' ?></span>
        </div>
        <div class="level-bar"><div style="width: <?= $progress ?>%"></div></div>
        <p class="text-sm text-steel mt-3">Баллами можно оплатить до 20% услуг и товаров в любом филиале.</p>
    </div>

    <div class="card p-5">
        <h3 class="font-display font-bold">Реферальная программа «Приведи друга»</h3>
        <p class="text-sm text-steel mt-1">Друг получает <strong class="text-brand">1000 ₽</strong> на первый визит, вы — <strong class="text-brand">1000 ₽</strong> после его визита.</p>
        <div class="ref-link mt-3">
            <input type="text" readonly value="<?= htmlspecialchars($ref_link) ?>" class="field" onclick="this.select(); document.execCommand('copy')">
            <button class="btn btn-red" onclick="navigator.clipboard.writeText('<?= htmlspecialchars($ref_link) ?>')">Копировать</button>
        </div>
    </div>

    <div class="card p-5">
        <h3 class="font-display font-bold">Бейджи и ачивки</h3>
        <div class="badges-grid">
            <div class="badge earned"><span>🏆</span> Первый визит</div>
            <div class="badge locked"><span>🔧</span> 5 ТО подряд</div>
            <div class="badge earned"><span>🚗</span> 10 000 км с нами</div>
            <div class="badge locked"><span>👥</span> Привёл 3 друзей</div>
        </div>
    </div>

    <div class="card p-5">
        <h3 class="font-display font-bold">История начислений</h3>
        <?php foreach ($history as $h): ?>
            <div class="history-item">
                <div>
                    <span class="font-bold"><?= htmlspecialchars($h['description']) ?></span>
                    <span class="text-sm text-steel"><?= date('d.m.Y', strtotime($h['created_at'])) ?></span>
                </div>
                <span class="text-ok font-bold">+<?= $h['amount'] ?></span>
            </div>
        <?php endforeach; ?>
    </div>
</div>