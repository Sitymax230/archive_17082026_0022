<?php $active_tab = 'requests'; ?>
<?php include __DIR__ . '/../layouts/sidebar.php'; ?>
<div class="request-detail space-y-4">
    <div class="card p-5">
        <div class="flex items-center justify-between">
            <h2 class="font-display text-xl font-bold">Заявка #<?= $request['id'] ?></h2>
            <span class="status-badge status-<?= $request['status'] ?>"><?= $request['status'] ?></span>
        </div>
        <div class="request-meta mt-4 space-y-1">
            <p><strong>Услуга:</strong> <?= htmlspecialchars($request['service_name']) ?></p>
            <p><strong>Филиал:</strong> <?= htmlspecialchars($request['branch_name']) ?> (<?= htmlspecialchars($request['address']) ?>)</p>
            <p><strong>Дата и время:</strong> <?= date('d.m.Y H:i', strtotime($request['desired_time'])) ?></p>
            <p><strong>Мастер:</strong> <?= htmlspecialchars($request['master_name'] ?? 'Не назначен') ?></p>
            <p><strong>Автомобиль:</strong> <?= htmlspecialchars($request['brand'] . ' ' . $request['model'] . ' (' . $request['plate'] . ')') ?></p>
            <?php if ($request['comment']): ?>
                <p><strong>Комментарий:</strong> <?= htmlspecialchars($request['comment']) ?></p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Фотоотчёт -->
    <div class="card p-5">
        <h3 class="font-display text-lg font-bold">Фотоотчёт</h3>
        <?php if (empty($reports)): ?>
            <p class="text-steel mt-2">Мастер добавит фото после начала работ.</p>
        <?php else: ?>
            <div class="report-grid mt-3">
                <?php foreach ($reports as $r): ?>
                    <div class="report-item">
                        <img src="/<?= $r['photo_path'] ?>" alt="Фото этапа <?= $r['stage'] ?>">
                        <p><strong><?= $r['stage'] ?></strong>: <?= htmlspecialchars($r['comment']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Чат -->
    <div class="card p-5" id="chat-container" data-order-id="<?= $request['id'] ?>">
        <h3 class="font-display text-lg font-bold">Чат</h3>
        <div id="chat-messages" class="chat-messages mt-3"></div>
        <form id="chat-form" class="chat-form mt-3">
            <input type="text" id="chat-input" placeholder="Ваше сообщение..." class="field">
            <button type="submit" class="btn btn-red">Отправить</button>
        </form>
    </div>

    <?php if ($request['status'] == 'completed'): ?>
        <div class="actions">
            <a href="/account/share/<?= $request['id'] ?>" class="btn btn-red">Поделиться результатом</a>
            <a href="/account/reviews?order_id=<?= $request['id'] ?>" class="btn btn-outline">Оставить отзыв</a>
        </div>
    <?php endif; ?>
</div>
<script src="/assets/js/chat.js"></script>