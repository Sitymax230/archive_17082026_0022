<h1>Оформление заказа</h1>
<form method="POST">
    <table>
        <tr><th>Товар</th><th>Кол-во</th><th>Цена</th><th>Сумма</th></tr>
        <?php foreach ($items as $item): ?>
        <tr>
            <td><?= htmlspecialchars($item['product']['name']) ?></td>
            <td><?= $item['quantity'] ?></td>
            <td><?= number_format($item['product']['price'], 2) ?></td>
            <td><?= number_format($item['subtotal'], 2) ?></td>
        </tr>
        <?php endforeach; ?>
        <tr><td colspan="3"><strong>Итого:</strong></td><td><?= number_format($total, 2) ?> руб.</td></tr>
    </table>
    <div class="form-group">
        <label>Способ получения</label>
        <select name="delivery_type">
            <option value="pickup">Самовывоз</option>
            <option value="courier">Доставка</option>
        </select>
    </div>
    <div class="form-group">
        <label>Адрес (для доставки)</label>
        <input type="text" name="address">
    </div>
    <button type="submit" class="btn btn-red">Оформить заказ</button>
</form>