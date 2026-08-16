/**
 * admin.js – скрипты для админ-панелей (филиал, мастер, глобал)
 * Используется jQuery
 */

$(document).ready(function() {

    // ---------- 1. Управление заявками (назначение мастера, изменение статуса) ----------
    // При выборе мастера в форме редактирования заявки – автоматическое обновление
    $('#request-master-select').change(function() {
        var masterId = $(this).val();
        // можно подгрузить расписание мастера (опционально)
        if (masterId) {
            $.get('/api/master-schedule', { master_id: masterId, date: $('#request-date').val() }, function(data) {
                // показать занятые слоты (для информации)
                if (data.slots) {
                    $('#master-schedule-info').html('Занято: ' + data.slots.join(', '));
                }
            });
        }
    });

    // Подтверждение/отклонение заявки (кнопки)
    $('.btn-confirm-request').click(function(e) {
        if (!confirm('Подтвердить заявку?')) {
            e.preventDefault();
        }
    });
    $('.btn-reject-request').click(function(e) {
        if (!confirm('Отклонить заявку?')) {
            e.preventDefault();
        }
    });

    // ---------- 2. Управление услугами (удаление с подтверждением) ----------
    $('.btn-delete-service').click(function(e) {
        if (!confirm('Удалить услугу? Это действие необратимо.')) {
            e.preventDefault();
        }
    });

    // ---------- 3. Управление мастерами (удаление) ----------
    $('.btn-delete-master').click(function(e) {
        if (!confirm('Удалить мастера?')) {
            e.preventDefault();
        }
    });

    // ---------- 4. Склад – изменение количества (быстрое обновление) ----------
    $(document).on('change', '.stock-quantity', function() {
        var productId = $(this).data('id');
        var newStock = $(this).val();
        if (newStock < 0) newStock = 0;
        $.post('/api/update-stock', { product_id: productId, stock: newStock }, function(res) {
            if (res.success) {
                $(this).css('border-color', '#28a745');
                setTimeout(function() { $(this).css('border-color', ''); }, 1000);
            } else {
                alert('Ошибка обновления');
            }
        });
    });

    // ---------- 5. Фильтр заявок (по статусу, дате) ----------
    $('#filter-status, #filter-date').change(function() {
        // можно отправить форму или перезагрузить страницу с параметрами
        // простой способ – обновить URL с параметрами
        var status = $('#filter-status').val();
        var date = $('#filter-date').val();
        var url = window.location.pathname + '?status=' + status + '&date=' + date;
        window.location.href = url;
    });

    // ---------- 6. Загрузка фотоотчёта (мастер) – предпросмотр ----------
    $('#report-photo-input').change(function() {
        var file = this.files[0];
        if (file) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#photo-preview').attr('src', e.target.result).show();
            };
            reader.readAsDataURL(file);
        }
    });

    // ---------- 7. Глобальная админка – включение/отключение онлайн-оплаты ----------
    $('#toggle-online-payment').change(function() {
        var enabled = $(this).is(':checked') ? 1 : 0;
        $.post('/api/setting', { key: 'pay_online', value: enabled }, function(res) {
            if (res.success) {
                alert('Настройка сохранена');
            } else {
                alert('Ошибка');
            }
        });
    });

});