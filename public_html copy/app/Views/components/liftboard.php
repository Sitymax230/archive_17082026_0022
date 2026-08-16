<?php
$selectedBranchId = $selected_branch ?? ($branches[0]['id'] ?? null);
$currentBranch = null;
foreach ($branches as $b) {
    if ($b['id'] == $selectedBranchId) {
        $currentBranch = $b;
        break;
    }
}
if (!$currentBranch) $currentBranch = $branches[0] ?? null;
if (!$currentBranch) return;
?>
<div class="liftboard">
    <div class="liftboard-header">
        <div>
            <span class="liftboard-live">LIVE · <?= htmlspecialchars(mb_substr($currentBranch['name'], 0, 10)) ?></span>
            <p>Табло подъёмников</p>
        </div>
        <span class="liftboard-online"><span class="dot-online"></span> онлайн</span>
    </div>
    <div class="liftboard-tabs">
        <?php foreach ($branches as $b): ?>
            <button class="liftboard-tab <?= ($selectedBranchId == $b['id']) ? 'active' : '' ?>" onclick="selectBranch(<?= $b['id'] ?>)"><?= htmlspecialchars(mb_substr($b['name'], 0, 8)) ?></button>
        <?php endforeach; ?>
    </div>
    <div class="liftboard-list" id="liftboard-list">
        <?php
        $liftsTotal = $currentBranch['lifts_total'] ?? 5;
        $liftsFree = $currentBranch['lifts_free'] ?? 1;
        for ($i = 1; $i <= min($liftsTotal, 5); $i++):
            $free = $i <= $liftsFree;
        ?>
            <div class="liftboard-item <?= $free ? 'free' : 'busy' ?>">
                <span class="lift-icon">🔧</span>
                <div>
                    <p>ПОДЪЁМНИК <?= $i ?></p>
                    <p><?= $free ? 'свободен' : 'занят · ' . ['Kia Rio','Toyota Camry','VW Polo','Hyundai Creta','Skoda Octavia'][($i + time()/2) % 5] ?></p>
                </div>
                <?= $free ? '<span class="lift-status open">OPEN</span>' : '<span class="lift-status wait">≈ 40 мин</span>' ?>
            </div>
        <?php endfor; ?>
    </div>
    <div class="liftboard-footer">
        <p>Ближайшая запись: <strong><?= htmlspecialchars($currentBranch['next_slot'] ?? 'сегодня 14:00') ?></strong></p>
        <button class="btn btn-red btn-sm" onclick="openBooking({branchId: <?= $currentBranch['id'] ?>})">Показать слоты</button>
    </div>
</div>