<div class="booking-page">
    <div class="container" style="max-width:720px; margin:0 auto; padding:20px;">
        <!-- Индикатор прогресса -->
        <div class="booking-progress" style="display:flex; align-items:center; gap:8px; margin-bottom:32px;">
            <span class="step active" style="display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px; border-radius:50%; background:var(--brand); color:#fff; font-weight:700; font-size:14px;">1</span>
            <span class="step-line" style="flex:1; height:3px; background:var(--brand);"></span>
            <span class="step" style="display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px; border-radius:50%; background:var(--line); color:var(--steel); font-weight:700; font-size:14px;">2</span>
            <span class="step-line" style="flex:1; height:3px; background:var(--line);"></span>
            <span class="step" style="display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px; border-radius:50%; background:var(--line); color:var(--steel); font-weight:700; font-size:14px;">3</span>
            <span class="step-line" style="flex:1; height:3px; background:var(--line);"></span>
            <span class="step" style="display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px; border-radius:50%; background:var(--line); color:var(--steel); font-weight:700; font-size:14px;">4</span>
        </div>

        <h1 class="font-display text-2xl font-bold mb-2">Выберите услугу и филиал</h1>
        <p class="text-steel mb-6">Запись занимает не больше минуты.</p>

        <?php if (isset($_SESSION['booking_error'])): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['booking_error']) ?></div>
            <?php unset($_SESSION['booking_error']); ?>
        <?php endif; ?>

        <form method="POST" action="/booking/step1" class="card p-6">
            <div class="form-group">
                <label class="text-sm font-bold text-steel">Филиал</label>
                <select name="branch_id" class="field" required>
                    <?php foreach ($branches as $b): ?>
                        <option value="<?= $b['id'] ?>" <?= ($selected_branch == $b['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($b['name']) ?> – <?= htmlspecialchars($b['address']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="text-sm font-bold text-steel">Услуга</label>
                <select name="service_id" class="field" required>
                    <?php foreach ($services as $s): ?>
                        <option value="<?= $s['id'] ?>" <?= ($selected_service == $s['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($s['name']) ?> (от <?= number_format($s['price_from'], 0, ',', ' ') ?> ₽)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-red w-full mt-4">Далее →</button>
        </form>
    </div>
</div>