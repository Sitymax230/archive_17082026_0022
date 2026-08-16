<h1>Корзина</h1>
<?php if (empty($items)): ?>
    <div class="card empty-state"><p>Корзина пуста.</p><a href="/shop" class="btn btn-red">Перейти в магазин</a></div>
<?php else: ?>
    <table class="cart-table">
        <thead><tr><th>Товар</th><th>Цена</th><th>Кол-во</th><th>Сумма</th><th></th></tr></thead>
        <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['product']['name']) ?></td>
                    <td><?= number_format($item['product']['price'], 2) ?> ₽</td>
                    <td><input type="number" class="cart-qty field" data-id="<?= $item['product']['id'] ?>" value="<?= $item['quantity'] ?>" min="1" style="width:70px;"></td>
                    <td><?= number_format($item['subtotal'], 2) ?> ₽</td>
                    <td><button class="cart-remove btn btn-outline btn-sm" data-id="<?= $item['product']['id'] ?>">✕</button></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr><td colspan="3"><strong>Итого:</strong></td><td><strong><?= number_format($total, 2) ?> ₽</strong></td><td></td></tr>
        </tfoot>
    </table>
    <a href="/checkout" class="btn btn-red">Оформить заказ</a>
<?php endif; ?>