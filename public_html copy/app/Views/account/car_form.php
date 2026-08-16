<?php $active_tab = 'garage'; ?>
<?php include __DIR__ . '/../layouts/sidebar.php'; ?>
<div class="car-form-page">
    <h2 class="font-display text-xl font-bold mb-4"><?= isset($car) ? 'Редактировать' : 'Добавить' ?> автомобиль</h2>
    <div class="card p-6 max-w-2xl">
        <form method="POST" action="<?= $action ?>" enctype="multipart/form-data">
            <div class="form-row">
                <div class="form-group">
                    <label class="text-sm font-bold text-steel">Марка</label>
                    <input type="text" name="brand" value="<?= $car['brand'] ?? '' ?>" class="field" required>
                </div>
                <div class="form-group">
                    <label class="text-sm font-bold text-steel">Модель</label>
                    <input type="text" name="model" value="<?= $car['model'] ?? '' ?>" class="field" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="text-sm font-bold text-steel">Год</label>
                    <input type="number" name="year" value="<?= $car['year'] ?? '' ?>" class="field">
                </div>
                <div class="form-group">
                    <label class="text-sm font-bold text-steel">Госномер</label>
                    <input type="text" name="plate" value="<?= $car['plate'] ?? '' ?>" class="field">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="text-sm font-bold text-steel">Пробег (км)</label>
                    <input type="number" name="mileage" value="<?= $car['mileage'] ?? '' ?>" class="field">
                </div>
                <div class="form-group">
                    <label class="text-sm font-bold text-steel">VIN (необязательно)</label>
                    <input type="text" name="vin" value="<?= $car['vin'] ?? '' ?>" class="field">
                </div>
            </div>
            <div class="form-group">
                <label class="text-sm font-bold text-steel">Фото</label>
                <input type="file" name="photo" accept="image/*" class="field">
                <?php if (!empty($car['photo'])): ?>
                    <p class="text-xs text-steel mt-1">Текущее фото: <img src="<?= htmlspecialchars($car['photo']) ?>" alt="" style="max-width:100px; margin-top:4px;"></p>
                <?php endif; ?>
            </div>
            <button type="submit" class="btn btn-red w-full mt-4">Сохранить</button>
        </form>
    </div>
</div>