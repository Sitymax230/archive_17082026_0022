<?php include __DIR__ . '/../layouts/admin_header.php'; ?>
<div class="admin-content">
    <h1>Филиалы</h1>
    <div class="card table-wrap">
        <table class="admin-table">
            <thead><tr><th>Название</th><th>Адрес</th><th>Телефон</th><th>Активен</th><th>Действия</th></tr></thead>
            <tbody>
                <?php foreach ($branches as $b): ?>
                    <tr>
                        <td><?= htmlspecialchars($b['name']) ?></td>
                        <td><?= htmlspecialchars($b['address']) ?></td>
                        <td><?= htmlspecialchars($b['phone']) ?></td>
                        <td><?= $b['is_active'] ? 'Да' : 'Нет' ?></td>
                        <td><a href="/admin/branches?edit=<?= $b['id'] ?>" class="btn btn-sm btn-outline">Редактировать</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="card admin-form">
        <h3><?= isset($_GET['edit']) ? 'Редактировать' : 'Добавить' ?> филиал</h3>
        <?php $edit = isset($_GET['edit']) ? array_filter($branches, fn($b) => $b['id'] == $_GET['edit']) : []; $edit = reset($edit); ?>
        <form method="POST">
            <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">
            <div class="form-row">
                <div class="form-group"><label>Название</label><input type="text" name="name" class="field" value="<?= $edit['name'] ?? '' ?>" required></div>
                <div class="form-group"><label>Адрес</label><input type="text" name="address" class="field" value="<?= $edit['address'] ?? '' ?>" required></div>
            </div>
            <div class="form-group"><label>Телефон</label><input type="text" name="phone" class="field" value="<?= $edit['phone'] ?? '' ?>"></div>
            <div class="form-group"><label>Часы работы</label><input type="text" name="working_hours" class="field" value="<?= $edit['working_hours'] ?? '' ?>"></div>
            <div class="form-row">
                <div class="form-group"><label>Широта</label><input type="text" name="lat" class="field" value="<?= $edit['lat'] ?? '' ?>"></div>
                <div class="form-group"><label>Долгота</label><input type="text" name="lng" class="field" value="<?= $edit['lng'] ?? '' ?>"></div>
            </div>
            <div class="form-group"><label><input type="checkbox" name="is_active" <?= ($edit['is_active'] ?? 1) ? 'checked' : '' ?>> Активен</label></div>
            <button type="submit" class="btn btn-red">Сохранить</button>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../layouts/admin_footer.php'; ?>