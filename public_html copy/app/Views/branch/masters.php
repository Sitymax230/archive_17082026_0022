<?php include __DIR__ . '/../layouts/admin_header.php'; ?>
<div class="admin-content">
    <h1>Мастера филиала</h1>

    <?php if (isset($_SESSION['branch_success'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_SESSION['branch_success']) ?></div>
        <?php unset($_SESSION['branch_success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['branch_error'])): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['branch_error']) ?></div>
        <?php unset($_SESSION['branch_error']); ?>
    <?php endif; ?>

    <div class="card table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Имя</th>
                    <th>Специализация</th>
                    <th>Стаж</th>
                    <th>Рейтинг</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($masters)): ?>
                    <tr>
                        <td colspan="5" class="text-center text-steel py-4">Нет мастеров в этом филиале.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($masters as $m): ?>
                        <tr>
                            <td><?= htmlspecialchars($m['full_name'] ?? '') ?></td>
                            <td><?= htmlspecialchars($m['specialization'] ?? '') ?></td>
                            <td><?= $m['experience'] ?? 0 ?> лет</td>
                            <td>⭐ <?= number_format($m['rating'] ?? 0, 1) ?></td>
                            <td>
                                <button class="btn btn-sm btn-outline btn-delete-master" data-id="<?= $m['id'] ?>">Удалить</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="card admin-form">
        <h3>Добавить мастера</h3>
        <form method="POST" action="/branch/masters">
            <div class="form-group">
                <label>Пользователь с ролью «мастер» (не привязанный к филиалу)</label>
                <select name="user_id" class="field" required>
                    <option value="">— выберите —</option>
                    <?php foreach ($available_users as $u): ?>
                        <option value="<?= $u['id'] ?>">
                            <?= htmlspecialchars($u['name'] . ' (' . $u['email'] . ')') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (empty($available_users)): ?>
                    <p class="text-sm text-warn mt-1">⚠️ Нет доступных пользователей с ролью «мастер». Сначала создайте пользователя с ролью master.</p>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label>Специализация</label>
                <input type="text" name="specialization" class="field" placeholder="например: Двигатель, ходовая, электрика">
            </div>
            <div class="form-group">
                <label>Стаж (лет)</label>
                <input type="number" name="experience" class="field" min="0" value="0">
            </div>
            <button type="submit" class="btn btn-red">Добавить мастера</button>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../layouts/admin_footer.php'; ?>