/**
 * chat.js – встроенный чат для заявок
 * Использует поллинг (опрос сервера каждые 5 секунд)
 */

$(document).ready(function() {
    var container = $('#chat-container');
    if (!container.length) return;

    var orderId = container.data('order-id');
    var lastId = 0;
    var $messages = $('#chat-messages');
    var $input = $('#chat-input');
    var $form = $('#chat-form');

    // Функция загрузки новых сообщений
    function loadMessages() {
        $.get('/chat/poll/' + orderId, { last_id: lastId }, function(response) {
            if (response.messages && response.messages.length) {
                response.messages.forEach(function(msg) {
                    var html = '<div class="chat-message">' +
                        '<strong>' + escapeHtml(msg.sender_name) + ':</strong> ' +
                        escapeHtml(msg.message) +
                        '<span class="chat-time">' + msg.created_at + '</span>' +
                        '</div>';
                    $messages.append(html);
                    lastId = msg.id;
                });
                // Прокрутка вниз
                $messages.scrollTop($messages[0].scrollHeight);
            }
        }).fail(function() {
            // Если ошибка, просто ничего не делаем
        });
    }

    // Отправка сообщения
    $form.submit(function(e) {
        e.preventDefault();
        var message = $input.val().trim();
        if (!message) return;

        $.post('/chat/send', {
            order_id: orderId,
            message: message
        }, function(response) {
            if (response.success) {
                $input.val('');
                loadMessages(); // сразу подгружаем новые (включая своё)
            } else {
                alert('Ошибка отправки: ' + (response.error || 'неизвестно'));
            }
        });
    });

    // Загружаем историю при загрузке (последние 50 сообщений)
    loadMessages();

    // Запускаем поллинг каждые 5 секунд
    setInterval(loadMessages, 5000);

    // Вспомогательная функция экранирования
    function escapeHtml(text) {
        return $('<div>').text(text).html();
    }
});