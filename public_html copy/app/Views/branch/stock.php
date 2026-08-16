<?php include __DIR__ . '/../layouts/admin_header.php'; ?>
<div class="admin-content">
    <h1>Склад</h1>
    <div class="card table-wrap">
        <table class="admin-table">
            <thead><tr><th>Название</th><th>Цена</th><th>Остаток</th><th>Активен</th><th>Действия</th></tr></thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                    <tr>
                        <td><?= htmlspecialchars($p['name']) ?></td>
                        <td><?= number_format($p['price'], 2) ?> ₽</td>
                        <td><input type="number" class="stock-quantity field" data-id="<?= $p['id'] ?>" value="<?= $p['stock'] ?>" style="width:70px;"></td>
                        <td><?= $p['is_active'] ? 'Да' : 'Нет' ?></td>
                        <td><a href="/branch/stock?edit=<?= $p['id'] ?>" class="btn btn-sm btn-outline">Редактировать</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="card admin-form">
        <h3><?= isset($_GET['edit']) ? 'Редактировать' : 'Добавить' ?> товар</h3>
        <?php $edit = isset($_GET['edit']) ? array_filter($products, fn($p) => $p['id'] == $_GET['edit']) : []; $edit = reset($edit); ?>
        <form method="POST">
            <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">
            <div class="form-group"><label>Название</label><input type="text" name="name" class="field" value="<?= $edit['name'] ?? '' ?>" required></div>
            <div class="form-group"><label>Описание</label><textarea name="description" class="field" rows="3"><?= $edit['description'] ?? '' ?></textarea></div>
            <div class="form-group"><label>Цена</label><input type="number" step="0.01" name="price" class="field" value="<?= $edit['price'] ?? 0 ?>" required></div>
            <div class="form-group"><label>Остаток</label><input type="number" name="stock" class="field" value="<?= $edit['stock'] ?? 0 ?>" required></div>
            <div class="form-group"><label><input type="checkbox" name="is_active" <?= ($edit['is_active'] ?? 1) ? 'checked' : '' ?>> Активен</label></div>
            <button type="submit" class="btn btn-red">Сохранить</button>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../layouts/admin_footer.php'; ?>