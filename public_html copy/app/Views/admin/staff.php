<?php include __DIR__ . '/../layouts/admin_header.php'; ?>
<div class="admin-content">
    <h1>Сотрудники</h1>
    <?php if (isset($_SESSION['admin_success'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_SESSION['admin_success']) ?></div>
        <?php unset($_SESSION['admin_success']); ?>
    <?php endif; ?>
    <div class="card table-wrap">
        <table class="admin-table">
            <thead><tr><th>Имя</th><th>Email</th><th>Роль</th><th>Филиал</th><th>Действия</th></tr></thead>
            <tbody>
                <?php if (empty($staff)): ?>
                    <tr><td colspan="5" class="text-center text-steel py-4">Сотрудников пока нет.</td></tr>
                <?php else: ?>
                    <?php foreach ($staff as $s): ?>
                        <tr>
                            <td><?= htmlspecialchars($s['name']) ?></td>
                            <td><?= htmlspecialchars($s['email']) ?></td>
                            <td><?= $s['role'] ?></td>
                            <td><?= $s['branch_id'] ?? '—' ?></td>
                            <td>
                                <form method="POST" action="/admin/staff" style="display:inline-flex;gap:0.5rem;flex-wrap:wrap;">
                                    <input type="hidden" name="user_id" value="<?= $s['id'] ?>">
                                    <select name="role" class="field" style="width:auto;padding:0.2rem 0.5rem;">
                                        <?php foreach (['client'=>'Клиент','manager'=>'Менеджер','master'=>'Мастер','admin'=>'Админ'] as $val => $label): ?>
                                            <option value="<?= $val ?>" <?= ($s['role'] == $val) ? 'selected' : '' ?>><?= $label ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <select name="branch_id" class="field" style="width:auto;padding:0.2rem 0.5rem;">
                                        <option value="">—</option>
                                        <?php foreach ($branches as $b): ?>
                                            <option value="<?= $b['id'] ?>" <?= ($s['branch_id'] == $b['id']) ? 'selected' : '' ?>><?= htmlspecialchars($b['name']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-dark">Обновить</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../layouts/admin_footer.php'; ?>