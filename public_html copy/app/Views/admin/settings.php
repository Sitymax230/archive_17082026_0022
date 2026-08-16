<?php include __DIR__ . '/../layouts/admin_header.php'; ?>
<div class="admin-content">
    <h1>Настройки сети</h1>
    <div class="card admin-form">
        <h3>Уведомления</h3>
        <form method="POST">
            <div class="form-group">
                <label><strong>Email</strong> <span class="text-steel">(основной канал)</span></label>
                <label><input type="checkbox" checked> Включён</label>
            </div>
            <div class="form-group">
                <label><strong>SMS</strong> <span class="text-steel">(шлюз не подключён)</span></label>
                <label><input type="checkbox" disabled> Выключен</label>
            </div>
            <div class="form-group">
                <label><strong>Telegram-бот</strong></label>
                <label><input type="checkbox" checked> Включён</label>
            </div>
            <h3>Оплата</h3>
            <div class="form-group">
                <label><input type="checkbox" name="pay_online"> Включить онлайн-оплату</label>
            </div>
            <button type="submit" class="btn btn-red">Сохранить</button>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../layouts/admin_footer.php'; ?>