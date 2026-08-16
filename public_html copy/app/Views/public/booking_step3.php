<div class="booking-page">
    <div class="container" style="max-width:720px; margin:0 auto; padding:20px;">
        <!-- Индикатор прогресса -->
        <div class="booking-progress" style="display:flex; align-items:center; gap:8px; margin-bottom:32px;">
            <span class="step done" style="display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px; border-radius:50%; background:var(--ok); color:#fff; font-weight:700; font-size:14px;">✓</span>
            <span class="step-line done" style="flex:1; height:3px; background:var(--ok);"></span>
            <span class="step done" style="display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px; border-radius:50%; background:var(--ok); color:#fff; font-weight:700; font-size:14px;">✓</span>
            <span class="step-line done" style="flex:1; height:3px; background:var(--ok);"></span>
            <span class="step active" style="display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px; border-radius:50%; background:var(--brand); color:#fff; font-weight:700; font-size:14px;">3</span>
            <span class="step-line" style="flex:1; height:3px; background:var(--line);"></span>
            <span class="step" style="display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px; border-radius:50%; background:var(--line); color:var(--steel); font-weight:700; font-size:14px;">4</span>
        </div>

        <h1 class="font-display text-2xl font-bold mb-2">Авторизация и автомобиль</h1>
        <p class="text-steel mb-6">Войдите или зарегистрируйтесь за 20 секунд.</p>

        <div class="card p-6">
            <?php if ($user): ?>
                <div class="flex items-center gap-3 mb-4">
                    <span class="text-green">✅</span>
                    <span>Вы вошли как <strong><?= htmlspecialchars($user['name']) ?></strong></span>
                </div>
            <?php else: ?>
                <h3 class="font-display text-lg font-bold mb-3">Вход или регистрация</h3>
                <form method="POST" action="/booking/step3" class="space-y-3">
                    <div class="form-group">
                        <label class="text-sm font-bold text-steel">Email</label>
                        <input type="email" name="email" class="field" required>
                    </div>
                    <div class="form-group">
                        <label class="text-sm font-bold text-steel">Пароль (придумайте, если новый)</label>
                        <input type="password" name="password" class="field" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="text-sm font-bold text-steel">Имя</label>
                            <input type="text" name="name" class="field">
                        </div>
                        <div class="form-group">
                            <label class="text-sm font-bold text-steel">Телефон</label>
                            <input type="tel" name="phone" class="field">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-red w-full">Продолжить</button>
                </form>
            <?php endif; ?>

            <hr class="my-6 border-line">

            <h3 class="font-display text-lg font-bold mb-3">Выберите или добавьте автомобиль</h3>

            <?php if (!empty($cars)): ?>
                <form method="POST" action="/booking/step3" class="space-y-3">
                    <div class="form-group">
                        <label class="text-sm font-bold text-steel">Ваш автомобиль</label>
                        <select name="car_id" class="field">
                            <?php foreach ($cars as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['brand'] . ' ' . $c['model'] . ' (' . $c['plate'] . ')') ?></option>
                            <?php endforeach; ?>
                            <option value="">Добавить новый</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-red w-full">Продолжить</button>
                </form>
            <?php endif; ?>

            <details class="mt-4">
                <summary class="text-sm font-bold text-brand cursor-pointer">➕ Добавить новый автомобиль</summary>
                <form method="POST" action="/booking/step3" enctype="multipart/form-data" class="mt-3 space-y-3">
                    <input type="hidden" name="add_car" value="1">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="text-sm font-bold text-steel">Марка</label>
                            <input type="text" name="brand" class="field" required>
                        </div>
                        <div class="form-group">
                            <label class="text-sm font-bold text-steel">Модель</label>
                            <input type="text" name="model" class="field" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="text-sm font-bold text-steel">Год</label>
                            <input type="number" name="year" class="field">
                        </div>
                        <div class="form-group">
                            <label class="text-sm font-bold text-steel">Госномер</label>
                            <input type="text" name="plate" class="field">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="text-sm font-bold text-steel">Пробег (км)</label>
                        <input type="number" name="mileage" class="field">
                    </div>
                    <div class="form-group">
                        <label class="text-sm font-bold text-steel">Фото (необязательно)</label>
                        <input type="file" name="photo" accept="image/*" class="field">
                    </div>
                    <div class="form-group">
                        <label class="text-sm font-bold text-steel">Комментарий к проблеме</label>
                        <textarea name="comment" class="field" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-red w-full">Добавить и продолжить</button>
                </form>
            </details>
        </div>
    </div>
</div>