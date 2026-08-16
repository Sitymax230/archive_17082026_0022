<?php include __DIR__ . '/../layouts/admin_header.php'; ?>
<div class="admin-content">
    <h1>Услуги филиала</h1>
    <div class="card table-wrap">
        <table class="admin-table">
            <thead><tr><th>Название</th><th>Цена от</th><th>Длительность</th><th>Активна</th><th>Действия</th></tr></thead>
            <tbody>
                <?php foreach ($services as $s): ?>
                    <tr>
                        <td><?= htmlspecialchars($s['name']) ?></td>
                        <td><?= number_format($s['price_from'], 0, ',', ' ') ?> ₽</td>
                        <td><?= $s['duration_minutes'] ?> мин</td>
                        <td><?= $s['is_active'] ? 'Да' : 'Нет' ?></td>
                        <td><a href="/branch/services?edit=<?= $s['id'] ?>" class="btn btn-sm btn-outline">Редактировать</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="card admin-form">
        <h3><?= isset($_GET['edit']) ? 'Редактировать' : 'Добавить' ?> услугу</h3>
        <?php $edit = isset($_GET['edit']) ? array_filter($services, fn($s) => $s['id'] == $_GET['edit']) : []; $edit = reset($edit); ?>
        <form method="POST" action="/branch/service/save"> <!-- <<< ЯВНЫЙ ACTION -->
            <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">
            <div class="form-group"><label>Название</label><input type="text" name="name" class="field" value="<?= $edit['name'] ?? '' ?>" required></div>
            <div class="form-group"><label>Описание</label><textarea name="description" class="field" rows="3"><?= $edit['description'] ?? '' ?></textarea></div>
            <div class="form-group"><label>Цена от</label><input type="number" step="0.01" name="price_from" class="field" value="<?= $edit['price_from'] ?? 0 ?>" required></div>
            <div class="form-group"><label>Длительность (мин)</label><input type="number" name="duration_minutes" class="field" value="<?= $edit['duration_minutes'] ?? 60 ?>" required></div>
            <div class="form-group"><label><input type="checkbox" name="is_active" <?= ($edit['is_active'] ?? 1) ? 'checked' : '' ?>> Активна</label></div>
            <button type="submit" class="btn btn-red">Сохранить</button>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../layouts/admin_footer.php'; ?>