<h1>Оформление заказа</h1>
<?php if (isset($_SESSION['checkout_error'])): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['checkout_error']) ?></div>
    <?php unset($_SESSION['checkout_error']); ?>
<?php endif; ?>
<form method="POST">
    <table class="cart-table">
        <thead><tr><th>Товар</th><th>Кол-во</th><th>Цена</th><th>Сумма</th></tr></thead>
        <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['product']['name']) ?></td>
                    <td><?= $item['quantity'] ?></td>
                    <td><?= number_format($item['product']['price'], 2) ?></td>
                    <td><?= number_format($item['subtotal'], 2) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr><td colspan="3"><strong>Итого:</strong></td><td><?= number_format($total, 2) ?> ₽</td></tr>
        </tfoot>
    </table>
    <div class="form-group">
        <label>Способ получения</label>
        <select name="delivery_type" class="field">
            <option value="pickup">Самовывоз</option>
            <option value="courier">Доставка</option>
        </select>
    </div>
    <div class="form-group">
        <label>Адрес (для доставки)</label>
        <input type="text" name="address" class="field" placeholder="Улица, дом, квартира">
    </div>
    <button type="submit" class="btn btn-red">Оформить заказ</button>
</form>