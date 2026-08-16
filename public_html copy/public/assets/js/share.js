/**
 * share.js – клиентская генерация изображения для шеринга
 * Использует Canvas API (без сервера)
 */

$(document).ready(function() {

    // ---------- 1. Предпросмотр и генерация изображения ----------
    var canvas = document.getElementById('share-canvas');
    if (!canvas) return;
    var ctx = canvas.getContext('2d');

    // Загружаем исходное фото (из фотоотчёта)
    var photoSrc = $('#share-photo').data('src');
    var logoSrc = '/assets/images/logo.png';
    var defaultText = $('#share-text').val() || 'Вот как ремонтировали мою ласточку #RemZona10';

    var img = new Image();
    img.crossOrigin = 'anonymous';
    img.onload = function() {
        // Устанавливаем размер canvas
        canvas.width = img.width;
        canvas.height = img.height;
        ctx.drawImage(img, 0, 0);

        // Накладываем полупрозрачную полосу снизу
        ctx.fillStyle = 'rgba(0,0,0,0.6)';
        ctx.fillRect(0, canvas.height - 80, canvas.width, 80);

        // Текст (белый)
        ctx.font = 'bold 24px Arial, sans-serif';
        ctx.fillStyle = '#ffffff';
        ctx.textAlign = 'left';
        ctx.textBaseline = 'bottom';
        ctx.fillText(defaultText, 20, canvas.height - 20);

        // Логотип (справа внизу)
        var logo = new Image();
        logo.crossOrigin = 'anonymous';
        logo.onload = function() {
            var logoW = 120;
            var logoH = 60;
            var ratio = logo.width / logo.height;
            if (ratio > 1) {
                logoH = logoW / ratio;
            } else {
                logoW = logoH * ratio;
            }
            ctx.drawImage(logo, canvas.width - logoW - 20, canvas.height - logoH - 10, logoW, logoH);
            // После загрузки логотипа можно отобразить результат
            $('#share-preview').show();
        };
        logo.src = logoSrc;
    };
    img.src = photoSrc;

    // ---------- 2. Обновление текста и перерисовка ----------
    $('#share-text').on('input', function() {
        var newText = $(this).val() || 'Вот как ремонтировали мою ласточку #RemZona10';
        // Перерисовываем всё заново (проще перезагрузить изображение)
        // В реальном проекте лучше перерисовать только текст, но для простоты пересоздадим
        img.src = photoSrc; // триггер перезагрузки
        // (можно улучшить, перерисовав только текст поверх существующего canvas)
    });

    // ---------- 3. Скачивание изображения ----------
    $('#download-share').click(function() {
        var link = document.createElement('a');
        link.download = 'remzona10_share.jpg';
        link.href = canvas.toDataURL('image/jpeg', 0.9);
        link.click();
    });

    // ---------- 4. Публикация в соцсети (открыть окно) ----------
    $('#share-vk').click(function() {
        var url = encodeURIComponent(window.location.href);
        var text = encodeURIComponent(defaultText);
        window.open('https://vk.com/share.php?url=' + url + '&title=' + text, '_blank');
    });
    $('#share-telegram').click(function() {
        var url = encodeURIComponent(window.location.href);
        var text = encodeURIComponent(defaultText);
        window.open('https://t.me/share/url?url=' + url + '&text=' + text, '_blank');
    });
    $('#share-whatsapp').click(function() {
        var url = encodeURIComponent(window.location.href);
        var text = encodeURIComponent(defaultText + ' ' + window.location.href);
        window.open('https://api.whatsapp.com/send?text=' + text, '_blank');
    });

});