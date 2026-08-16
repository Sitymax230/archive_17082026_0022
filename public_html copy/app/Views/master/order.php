<?php include __DIR__ . '/../layouts/admin_header.php'; ?>
<div class="admin-content">
    <h1>Заказ #<?= $request['id'] ?></h1>
    <div class="card p-5">
        <p><strong>Клиент:</strong> <?= htmlspecialchars($request['client_name']) ?></p>
        <p><strong>Услуга:</strong> <?= htmlspecialchars($request['service_name']) ?></p>
        <p><strong>Авто:</strong> <?= htmlspecialchars($request['brand'] . ' ' . $request['model']) ?></p>
        <p><strong>Время:</strong> <?= date('d.m.Y H:i', strtotime($request['desired_time'])) ?></p>
        <p><strong>Статус:</strong> <span class="status-badge status-<?= $request['status'] ?>"><?= $request['status'] ?></span></p>
    </div>

    <?php if ($order && $order['payment_status'] == 'unpaid'): ?>
        <div class="card admin-form">
            <h3>Указать итоговую стоимость</h3>
            <form method="POST" action="/master/price/update">
                <input type="hidden" name="order_id" value="<?= $request['id'] ?>">
                <div class="form-group"><label>Стоимость работ</label><input type="number" step="0.01" name="final_price_works" class="field" required></div>
                <div class="form-group"><label>Стоимость запчастей</label><input type="number" step="0.01" name="final_price_parts" class="field" required></div>
                <button type="submit" class="btn btn-red">Завершить заказ</button>
            </form>
        </div>
    <?php endif; ?>

    <div class="card p-5">
        <h3>Фотоотчёт</h3>
        <div class="report-grid">
            <?php foreach ($photos as $p): ?>
                <div class="report-item"><img src="/<?= $p['photo_path'] ?>" alt=""><p><strong><?= $p['stage'] ?></strong>: <?= htmlspecialchars($p['comment']) ?></p></div>
            <?php endforeach; ?>
        </div>
        <form method="POST" action="/master/report/upload" enctype="multipart/form-data" class="mt-4">
            <input type="hidden" name="order_id" value="<?= $request['id'] ?>">
            <div class="form-row">
                <div class="form-group"><label>Этап</label><select name="stage" class="field"><option value="reception">Приёмка</option><option value="diagnostic">Диагностика</option><option value="process">Процесс</option><option value="result">Результат</option></select></div>
                <div class="form-group"><label>Фото</label><input type="file" name="photo" accept="image/*" class="field" required></div>
            </div>
            <div class="form-group"><label>Комментарий</label><input type="text" name="comment" class="field"></div>
            <button type="submit" class="btn btn-red">Загрузить фото</button>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../layouts/admin_footer.php'; ?>