<h1>Магазин автозапчастей</h1>
<div class="filter-bar">
    <label>Филиал:</label>
    <select onchange="location.href='?branch='+this.value" class="field">
        <option value="">Все</option>
        <?php foreach ($branches as $b): ?>
            <option value="<?= $b['id'] ?>" <?= ($selected_branch == $b['id']) ? 'selected' : '' ?>><?= htmlspecialchars($b['name']) ?></option>
        <?php endforeach; ?>
    </select>
</div>
<div class="product-grid">
    <?php foreach ($products as $p): ?>
        <div class="product-card">
            <img src="<?= $p['photo'] ?: '/assets/images/no-image.png' ?>" alt="<?= htmlspecialchars($p['name']) ?>">
            <h3><a href="/product/<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?></a></h3>
            <p class="price"><?= number_format($p['price'], 2) ?> ₽</p>
            <p class="text-steel">Наличие: <?= $p['stock'] > 0 ? $p['stock'] . ' шт.' : 'Нет в наличии' ?></p>
            <button class="add-to-cart btn btn-outline" data-id="<?= $p['id'] ?>">В корзину</button>
        </div>
    <?php endforeach; ?>
</div>
<script>
$(document).on('click', '.add-to-cart', function() {
    var id = $(this).data('id');
    $.post('/cart/add', { product_id: id }, function(res) {
        if (res.success) $('#cart-count').text(res.cart_count);
    });
});
</script>