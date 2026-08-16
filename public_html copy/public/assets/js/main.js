/**
 * main.js – общие скрипты для сайта RemZona10
 * Использует jQuery (подключается перед этим файлом)
 */

$(document).ready(function() {

    // ---------- 1. Выбор филиала (сохраняем в сессию через AJAX) ----------
    $('.branch-selector').change(function() {
        var branchId = $(this).val();
        $.post('/api/set-branch', { branch_id: branchId }, function(res) {
            if (res.success) {
                location.reload(); // или обновить контент динамически
            }
        });
    });

    // ---------- 2. Календарь и слоты (используется на шаге 2 записи) ----------
    // При клике на дату загружаем слоты
    $('.calendar-day:not(.disabled)').click(function() {
        var date = $(this).data('date');
        var serviceId = $('#service-id').val();
        var branchId = $('#branch-id').val();
        if (!date || !serviceId || !branchId) return;

        // Подсветка выбранной даты
        $('.calendar-day').removeClass('selected');
        $(this).addClass('selected');

        // AJAX запрос на получение слотов
        $.get('/api/slots', { service_id: serviceId, branch_id: branchId, date: date }, function(data) {
            var container = $('#slot-container');
            container.empty();
            if (data.slots && data.slots.length) {
                data.slots.forEach(function(time) {
                    var btn = $('<button class="slot-btn" data-time="'+time+'">'+time+'</button>');
                    btn.click(function() {
                        $('.slot-btn').removeClass('selected');
                        $(this).addClass('selected');
                        $('#selected-time').val(time);
                        $('#selected-date').val(date);
                    });
                    container.append(btn);
                });
            } else {
                container.html('<p>Нет свободных слотов на эту дату</p>');
            }
        });
    });

    // ---------- 3. Валидация форм (регистрация, заявка) ----------
    $('form.validate').submit(function(e) {
        var valid = true;
        $(this).find('input[required], select[required], textarea[required]').each(function() {
            if (!$(this).val().trim()) {
                $(this).addClass('is-invalid');
                valid = false;
            } else {
                $(this).removeClass('is-invalid');
            }
        });
        if (!valid) {
            e.preventDefault();
            alert('Пожалуйста, заполните все обязательные поля.');
        }
    });

    // Убираем класс ошибки при вводе
    $('input, select, textarea').on('input change', function() {
        $(this).removeClass('is-invalid');
    });

    // ---------- 4. Добавление в корзину (магазин) ----------
    $(document).on('click', '.add-to-cart', function() {
        var productId = $(this).data('id');
        var quantity = $(this).data('qty') || 1;
        $.post('/cart/add', { product_id: productId, quantity: quantity }, function(res) {
            if (res.success) {
                $('#cart-count').text(res.cart_count);
                // можно показать уведомление
                alert('Товар добавлен в корзину');
            } else {
                alert('Ошибка: ' + (res.error || 'неизвестная ошибка'));
            }
        });
    });

    // ---------- 5. Обновление корзины (удаление/изменение кол-ва) ----------
    $(document).on('click', '.cart-remove', function() {
        var productId = $(this).data('id');
        $.post('/cart/update', { product_id: productId, quantity: 0 }, function(res) {
            if (res.success) location.reload();
        });
    });
    $(document).on('change', '.cart-qty', function() {
        var productId = $(this).data('id');
        var qty = parseInt($(this).val()) || 0;
        $.post('/cart/update', { product_id: productId, quantity: qty }, function(res) {
            if (res.success) location.reload();
        });
    });

    // ---------- 6. Шаги записи – переход между шагами (для удобства) ----------
    // (уже реализовано через ссылки, дополнительно можно добавить индикатор шагов)

    // ---------- 7. Подтверждение отмены заявки (в личном кабинете) ----------
    $(document).on('click', '.cancel-request', function(e) {
        if (!confirm('Вы уверены, что хотите отменить запись?')) {
            e.preventDefault();
        }
    });

    // ---------- 8. Инициализация виджета "Сейчас свободно" (обновление каждые 30 сек) ----------
    function updateFreeSlots() {
        var branchId = $('#branch-id-hidden').val();
        if (!branchId) return;
        $.get('/api/free-slots', { branch_id: branchId }, function(data) {
            if (data.free) {
                $('#free-slots-count').text(data.free);
                $('#free-slots-text').text(data.message || 'Сейчас свободно');
            }
        });
    }
    // обновляем раз в 30 секунд (если виджет есть на странице)
    if ($('#free-slots-count').length) {
        updateFreeSlots();
        setInterval(updateFreeSlots, 30000);
    }

});