<?php include __DIR__ . '/../layouts/admin_header.php'; ?>
<div class="admin-content">
    <h1>Настройки филиала</h1>
    <div class="grid lg:grid-cols-2 gap-4">
        <div class="card p-5">
            <h3 class="font-display font-bold">Основная информация</h3>
            <form method="POST" class="space-y-3 mt-4">
                <div class="form-group"><label>Название</label><input type="text" name="name" class="field" value="<?= htmlspecialchars($branch['name'] ?? '') ?>"></div>
                <div class="form-group"><label>Адрес</label><input type="text" name="address" class="field" value="<?= htmlspecialchars($branch['address'] ?? '') ?>"></div>
                <div class="form-row"><div class="form-group"><label>Телефон</label><input type="text" name="phone" class="field" value="<?= htmlspecialchars($branch['phone'] ?? '') ?>"></div>
                <div class="form-group"><label>Часы работы</label><input type="text" name="working_hours" class="field" value="<?= htmlspecialchars($branch['working_hours'] ?? '') ?>"></div></div>
                <button type="submit" class="btn btn-red">Сохранить</button>
            </form>
        </div>
        <div class="card p-5">
            <h3 class="font-display font-bold">Каналы уведомлений сотрудников</h3>
            <div class="divide-y divide-line mt-4">
                <div class="setting-toggle"><div><span class="font-bold">Email менеджерам</span><span class="text-sm text-steel">новые заявки, SLA-напоминания</span></div><label class="toggle-switch active"><span class="slider"></span></label></div>
                <div class="setting-toggle"><div><span class="font-bold">Telegram менеджерам</span><span class="text-sm text-steel">мгновенные пуши о заявках</span></div><label class="toggle-switch active"><span class="slider"></span></label></div>
                <div class="setting-toggle"><div><span class="font-bold">WhatsApp</span><span class="text-sm text-steel">резервный канал</span></div><label class="toggle-switch"><span class="slider"></span></label></div>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../layouts/admin_footer.php'; ?>