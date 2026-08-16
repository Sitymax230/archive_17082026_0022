<?php $active_tab = ''; ?>
<?php include __DIR__ . '/../layouts/sidebar.php'; ?>
<div class="share-page">
    <h2 class="font-display text-xl font-bold mb-4">Поделиться результатом</h2>
    <div class="share-preview card p-5">
        <img id="share-photo" data-src="<?= $share_image ?>" src="<?= $share_image ?>" alt="Фото для шеринга" class="w-full rounded-xl">
        <div class="mt-3">
            <label class="text-sm font-bold text-steel">Подпись:</label>
            <input type="text" id="share-text" value="Вот как ремонтировали мою ласточку #RemZona10" class="field">
        </div>
        <canvas id="share-canvas" style="display:none;"></canvas>
        <div class="share-actions mt-4">
            <button id="download-share" class="btn btn-secondary">Скачать</button>
            <button id="share-vk" class="btn btn-outline">VK</button>
            <button id="share-telegram" class="btn btn-outline">Telegram</button>
            <button id="share-whatsapp" class="btn btn-outline">WhatsApp</button>
        </div>
    </div>
</div>
<script src="/assets/js/share.js"></script>