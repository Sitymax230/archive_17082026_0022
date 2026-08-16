<h1><?= htmlspecialchars($product['name']) ?></h1>
<div class="product-detail">
    <img src="<?= $product['photo'] ?: '/assets/images/no-image.png' ?>" alt="" style="max-width:400px;border-radius:14px;">
    <div>
        <p><?= htmlspecialchars($product['description']) ?></p>
        <p class="price"><?= number_format($product['price'], 2) ?> ₽</p>
        <p>Наличие: <?= $product['stock'] > 0 ? $product['stock'] . ' шт.' : 'Нет в наличии' ?></p>
        <button class="add-to-cart btn btn-red" data-id="<?= $product['id'] ?>">В корзину</button>
    </div>
</div>
<h3>Похожие товары</h3>
<div class="product-grid">
    <?php foreach ($related as $r): ?>
        <div class="product-card">
            <img src="<?= $r['photo'] ?: '/assets/images/no-image.png' ?>" alt="">
            <h4><a href="/product/<?= $r['id'] ?>"><?= htmlspecialchars($r['name']) ?></a></h4>
            <p><?= number_format($r['price'], 2) ?> ₽</p>
        </div>
    <?php endforeach; ?>
</div>