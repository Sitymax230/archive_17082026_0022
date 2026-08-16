<?php
namespace App\Helpers;

class EmailSender
{
    private $config;

    public function __construct()
    {
        $this->config = $GLOBALS['config']['email'] ?? [];
    }

    /**
     * Отправка email через встроенную функцию mail()
     */
    public function send($to, $subject, $htmlBody, $textBody = '')
    {
        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        $headers .= "From: " . ($this->config['user'] ?? 'no-reply@remzona10.ru') . "\r\n";
        $headers .= "Reply-To: " . ($this->config['user'] ?? 'no-reply@remzona10.ru') . "\r\n";

        // Если текстовая версия не передана, генерируем из HTML
        if (empty($textBody)) {
            $textBody = strip_tags($htmlBody);
        }

        return mail($to, $subject, $htmlBody, $headers);
    }

    /**
     * Уведомление менеджера о новой заявке
     */
    public function sendManagerNotification($requestId)
    {
        // Получаем данные заявки (можно загрузить из БД)
        $subject = 'Новая заявка #' . $requestId;
        $body = "Поступила новая заявка на ремонт.\n";
        $body .= "ID заявки: #$requestId\n";
        $body .= "Зайдите в админ-панель для обработки.\n";
        $body .= "Ссылка: https://remzona10.ru/branch/requests";

        // Отправляем менеджеру (email можно взять из настроек филиала)
        $managerEmail = $this->config['manager_email'] ?? 'manager@remzona10.ru';
        return $this->send($managerEmail, $subject, nl2br($body), $body);
    }

    /**
     * Уведомление клиента о статусе заявки
     */
    public function sendClientNotification($to, $event, $requestData)
    {
        $subject = '';
        $body = '';
        switch ($event) {
            case 'confirmed':
                $subject = 'Заявка подтверждена';
                $body = "Ваша заявка #{$requestData['id']} подтверждена.\n";
                $body .= "Мастер: {$requestData['master_name']}\n";
                $body .= "Время: {$requestData['desired_time']}\n";
                $body .= "Адрес: {$requestData['address']}";
                break;
            case 'completed':
                $subject = 'Ремонт завершён';
                $body = "Ремонт по заявке #{$requestData['id']} завершён.\n";
                $body .= "Итоговая стоимость: ...";
                break;
            case 'photo_uploaded':
                $subject = 'Новый фотоотчёт';
                $body = "Мастер загрузил новые фото по вашей заявке #{$requestData['id']}.\n";
                $body .= "Смотрите в личном кабинете.";
                break;
            default:
                return;
        }
        return $this->send($to, $subject, nl2br($body), $body);
    }
}