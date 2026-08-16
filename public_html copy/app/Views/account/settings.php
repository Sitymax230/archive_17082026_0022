<?php $active_tab = 'settings'; ?>
<?php include __DIR__ . '/../layouts/sidebar.php'; ?>
<div class="settings-page">
    <div class="settings-grid grid lg:grid-cols-2 gap-4">
        <div class="card p-5">
            <h3 class="font-display font-bold">Профиль</h3>
            <form method="POST" class="space-y-3 mt-4">
                <div class="form-group">
                    <label class="text-sm font-bold text-steel">Имя</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" class="field">
                </div>
                <div class="form-group">
                    <label class="text-sm font-bold text-steel">Email (логин)</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" class="field">
                </div>
                <div class="form-group">
                    <label class="text-sm font-bold text-steel">Новый пароль</label>
                    <input type="password" name="password" class="field" placeholder="Оставьте пустым, если не менять">
                </div>
                <button type="submit" class="btn btn-dark">Сохранить</button>
            </form>
            <p class="text-xs text-steel mt-4 border-t border-line pt-4">Вход только по email и паролю. SMS-коды не используются.</p>
        </div>

        <div class="card p-5">
            <h3 class="font-display font-bold">Уведомления</h3>
            <?php
            $notifs = json_decode($user['notification_settings'] ?? '{"email":1,"telegram":0,"whatsapp":0}', true);
            $channels = [
                ['email' => 'Email — основной канал', 'sub' => 'статусы заявок, подтверждения, напоминания'],
                ['telegram' => 'Telegram-бот', 'sub' => 'дублирование статусов и чатов'],
                ['whatsapp' => 'WhatsApp', 'sub' => 'уведомления о статусах'],
            ];
            foreach ($channels as $ch):
                $key = array_keys($ch)[0];
                $label = $ch[$key];
                $sub = $ch['sub'] ?? '';
                $checked = $notifs[$key] ?? 0;
            ?>
            <div class="setting-toggle">
                <div>
                    <span class="font-bold"><?= $label ?></span>
                    <span class="text-sm text-steel"><?= $sub ?></span>
                </div>
                <label class="toggle-switch <?= $checked ? 'active' : '' ?>" onclick="this.classList.toggle('active'); document.getElementById('notif_<?= $key ?>').value = this.classList.contains('active') ? 1 : 0">
                    <input type="hidden" name="notify_<?= $key ?>" id="notif_<?= $key ?>" value="<?= $checked ?>">
                    <span class="slider"></span>
                </label>
            </div>
            <?php endforeach; ?>
            <div class="setting-toggle disabled">
                <div><span class="font-bold">SMS <span class="badge-coming">скоро</span></span><span class="text-sm text-steel">включит администратор</span></div>
                <div class="toggle-switch"><span class="slider"></span></div>
            </div>
        </div>
    </div>
</div>