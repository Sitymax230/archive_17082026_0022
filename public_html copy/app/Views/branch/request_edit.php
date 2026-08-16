<?php include __DIR__ . '/../layouts/admin_header.php'; ?>
<div class="admin-content">
    <h1>Редактирование заявки #<?= $request['id'] ?></h1>
    <div class="card admin-form">
        <form method="POST">
            <div class="form-group"><label>Клиент</label><input type="text" value="<?= htmlspecialchars($request['client_name']) ?>" disabled class="field"></div>
            <div class="form-group"><label>Услуга</label><input type="text" value="<?= htmlspecialchars($request['service_name']) ?>" disabled class="field"></div>
            <div class="form-group"><label>Желаемое время</label><input type="datetime-local" name="desired_time" class="field" value="<?= date('Y-m-d\TH:i', strtotime($request['desired_time'])) ?>"></div>
            <div class="form-group"><label>Назначить мастера</label><select name="master_id" class="field"><option value="">Не назначен</option>
                <?php foreach ($masters as $m): ?>
                    <option value="<?= $m['id'] ?>" <?= ($request['master_id'] == $m['id']) ? 'selected' : '' ?>><?= htmlspecialchars($m['full_name']) ?></option>
                <?php endforeach; ?>
            </select></div>
            <div class="form-group"><label>Статус</label><select name="status" class="field">
                <?php foreach (['new'=>'Новая','pending'=>'На подтверждении','confirmed'=>'Подтверждена','in_progress'=>'В работе','completed'=>'Готово','paid'=>'Оплачена','canceled'=>'Отменена'] as $val => $label): ?>
                    <option value="<?= $val ?>" <?= ($request['status'] == $val) ? 'selected' : '' ?>><?= $label ?></option>
                <?php endforeach; ?>
            </select></div>
            <button type="submit" class="btn btn-red">Сохранить</button>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../layouts/admin_footer.php'; ?>