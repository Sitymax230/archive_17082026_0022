<h1>Заказ #<?= $request['id'] ?></h1>
<p>Клиент: <?= htmlspecialchars($request['client_name']) ?></p>
<p>Услуга: <?= htmlspecialchars($request['service_name']) ?></p>
<p>Авто: <?= $request['brand'] . ' ' . $request['model'] ?></p>

<?php if ($order && $order['payment_status'] == 'unpaid'): ?>
    <form method="POST" action="/master/price/update">
        <input type="hidden" name="order_id" value="<?= $request['id'] ?>">
        <label>Стоимость работ:</label>
        <input type="number" name="final_price_works" step="0.01">
        <label>Стоимость запчастей:</label>
        <input type="number" name="final_price_parts" step="0.01">
        <button type="submit" class="btn btn-red">Завершить заказ</button>
    </form>
<?php endif; ?>

<h3>Фотоотчёт</h3>
<form method="POST" action="/master/report/upload" enctype="multipart/form-data">
    <input type="hidden" name="order_id" value="<?= $request['id'] ?>">
    <select name="stage">
        <option value="reception">Приёмка</option>
        <option value="diagnostic">Диагностика</option>
        <option value="process">Процесс</option>
        <option value="result">Результат</option>
    </select>
    <input type="file" name="photo" accept="image/*" required>
    <input type="text" name="comment" placeholder="Комментарий">
    <button type="submit">Загрузить фото</button>
</form>