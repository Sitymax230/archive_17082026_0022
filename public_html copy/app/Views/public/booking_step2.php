<div class="booking-page">
    <div class="container" style="max-width:720px; margin:0 auto; padding:20px;">
        <!-- Индикатор прогресса -->
        <div class="booking-progress" style="display:flex; align-items:center; gap:8px; margin-bottom:32px;">
            <span class="step done" style="display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px; border-radius:50%; background:var(--ok); color:#fff; font-weight:700; font-size:14px;">✓</span>
            <span class="step-line done" style="flex:1; height:3px; background:var(--ok);"></span>
            <span class="step active" style="display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px; border-radius:50%; background:var(--brand); color:#fff; font-weight:700; font-size:14px;">2</span>
            <span class="step-line" style="flex:1; height:3px; background:var(--line);"></span>
            <span class="step" style="display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px; border-radius:50%; background:var(--line); color:var(--steel); font-weight:700; font-size:14px;">3</span>
            <span class="step-line" style="flex:1; height:3px; background:var(--line);"></span>
            <span class="step" style="display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px; border-radius:50%; background:var(--line); color:var(--steel); font-weight:700; font-size:14px;">4</span>
        </div>

        <h1 class="font-display text-2xl font-bold mb-2">Выберите дату и время</h1>
        <p class="text-steel mb-6">Свободные слоты обновляются в реальном времени.</p>

        <form method="POST" action="/booking/step2" class="card p-6">
            <input type="hidden" name="service_id" value="<?= $service['id'] ?>">
            <input type="hidden" name="branch_id" value="<?= $branch['id'] ?>">

            <div class="form-group">
                <label class="text-sm font-bold text-steel">Дата</label>
                <div class="calendar-grid">
                    <?php foreach ($dates as $d): ?>
                        <div class="calendar-day <?= ($d == $selected_date) ? 'selected' : '' ?>"
                             data-date="<?= $d ?>"
                             onclick="this.classList.toggle('selected'); document.getElementById('selected-date').value=this.dataset.date;">
                            <?= date('d.m', strtotime($d)) ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                <input type="hidden" name="date" id="selected-date" value="<?= $selected_date ?>">
            </div>

            <div class="form-group">
                <label class="text-sm font-bold text-steel">Время</label>
                <div class="slot-list" id="slot-container">
                    <?php foreach ($slots as $slot): ?>
                        <button type="button" class="slot-btn" data-time="<?= $slot ?>"
                                onclick="this.classList.toggle('selected'); document.getElementById('selected-time').value=this.dataset.time;">
                            <?= $slot ?>
                        </button>
                    <?php endforeach; ?>
                </div>
                <input type="hidden" name="time" id="selected-time" required>
            </div>

            <div class="form-group">
                <label class="text-sm font-bold text-steel">Мастер (опционально)</label>
                <select name="master_id" class="field">
                    <option value="">Любой</option>
                    <?php foreach ($masters as $m): ?>
                        <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['full_name']) ?> (⭐ <?= number_format($m['rating'], 1) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-red w-full mt-4">Далее →</button>
        </form>
    </div>
</div>