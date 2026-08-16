<?php $active_tab = 'reviews'; ?>
<?php include __DIR__ . '/../layouts/sidebar.php'; ?>
<div class="reviews-page space-y-4">
    <h2 class="font-display text-xl font-bold">Мои отзывы</h2>
    <?php if (isset($_GET['order_id'])): ?>
        <div class="card p-5">
            <h3 class="font-display text-lg font-bold">Оставить отзыв</h3>
            <form method="POST" action="/account/review/add" class="space-y-3">
                <input type="hidden" name="order_id" value="<?= $_GET['order_id'] ?>">
                <div class="form-group">
                    <label class="text-sm font-bold text-steel">Оценка</label>
                    <select name="rating" class="field">
                        <option value="5">5 – Отлично</option>
                        <option value="4">4 – Хорошо</option>
                        <option value="3">3 – Нормально</option>
                        <option value="2">2 – Плохо</option>
                        <option value="1">1 – Ужасно</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="text-sm font-bold text-steel">Текст отзыва</label>
                    <textarea name="text" rows="4" class="field" required></textarea>
                </div>
                <button type="submit" class="btn btn-red w-full">Отправить</button>
            </form>
        </div>
    <?php endif; ?>
    <div class="reviews-list space-y-3">
        <?php foreach ($reviews as $r): ?>
            <div class="card review-item p-5">
                <div class="review-header flex items-center justify-between">
                    <span class="font-bold"><?= htmlspecialchars($r['service_name']) ?></span>
                    <span class="stars"><?= str_repeat('⭐', $r['rating']) ?></span>
                </div>
                <p class="mt-2"><?= htmlspecialchars($r['text']) ?></p>
                <span class="status-badge status-<?= $r['status'] ?> mt-2"><?= $r['status'] ?></span>
            </div>
        <?php endforeach; ?>
    </div>
</div>