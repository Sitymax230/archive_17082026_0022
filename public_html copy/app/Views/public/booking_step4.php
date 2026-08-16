<div class="booking-page">
    <div class="container" style="max-width:720px; margin:0 auto; padding:20px;">
        <!-- Индикатор прогресса -->
        <div class="booking-progress" style="display:flex; align-items:center; gap:8px; margin-bottom:32px;">
            <span class="step done" style="display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px; border-radius:50%; background:var(--ok); color:#fff; font-weight:700; font-size:14px;">✓</span>
            <span class="step-line done" style="flex:1; height:3px; background:var(--ok);"></span>
            <span class="step done" style="display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px; border-radius:50%; background:var(--ok); color:#fff; font-weight:700; font-size:14px;">✓</span>
            <span class="step-line done" style="flex:1; height:3px; background:var(--ok);"></span>
            <span class="step done" style="display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px; border-radius:50%; background:var(--ok); color:#fff; font-weight:700; font-size:14px;">✓</span>
            <span class="step-line done" style="flex:1; height:3px; background:var(--ok);"></span>
            <span class="step active" style="display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px; border-radius:50%; background:var(--brand); color:#fff; font-weight:700; font-size:14px;">4</span>
        </div>

        <h1 class="font-display text-2xl font-bold mb-2">Подтверждение записи</h1>
        <p class="text-steel mb-6">Проверьте данные и отправьте заявку.</p>

        <div class="card p-6">
            <div class="summary space-y-2">
                <p><strong>Услуга:</strong> <?= htmlspecialchars($service['name']) ?></p>
                <p><strong>Филиал:</strong> <?= htmlspecialchars($branch['name']) ?> (<?= htmlspecialchars($branch['address']) ?>)</p>
                <p><strong>Дата и время:</strong> <?= date('d.m.Y H:i', strtotime($date . ' ' . $time)) ?></p>
                <?php if ($master): ?>
                    <p><strong>Мастер:</strong> <?= htmlspecialchars($master['full_name']) ?></p>
                <?php endif; ?>
                <p><strong>Автомобиль:</strong> <?= htmlspecialchars($car['brand'] . ' ' . $car['model'] . ' (' . $car['plate'] . ')') ?></p>
                <p><strong>Предварительная стоимость:</strong> от <?= number_format($service['price_from'], 0, ',', ' ') ?> ₽</p>
                <?php if (!empty($comment)): ?>
                    <p><strong>Комментарий:</strong> <?= htmlspecialchars($comment) ?></p>
                <?php endif; ?>
            </div>

            <div class="mt-6 flex gap-3">
                <form method="POST" action="/booking/submit" class="flex-1">
                    <button type="submit" class="btn btn-red w-full">Отправить заявку</button>
                </form>
                <a href="/booking/step3" class="btn btn-outline">Назад</a>
            </div>
        </div>
    </div>
</div>