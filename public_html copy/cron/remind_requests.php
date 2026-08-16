#!/usr/bin/env php
<?php
// cron/remind_requests.php
require_once __DIR__ . '/../config/autoload.php';

use App\Models\Request;
use App\Models\Branch;
use App\Helpers\EmailSender;

$requestModel = new Request();
// Ищем заявки со статусом 'new' старше 30 минут
$timeLimit = date('Y-m-d H:i:s', strtotime('-30 minutes'));
$stmt = $requestModel->db->prepare("SELECT r.*, b.manager_email 
                                    FROM requests r 
                                    JOIN branches b ON r.branch_id = b.id 
                                    WHERE r.status = 'new' AND r.created_at < ?");
$stmt->execute([$timeLimit]);
$oldRequests = $stmt->fetchAll();

$emailSender = new EmailSender();
foreach ($oldRequests as $req) {
    // Отправляем напоминание менеджеру
    $subject = 'Напоминание: необработанная заявка #' . $req['id'];
    $body = "Заявка #{$req['id']} ожидает обработки более 30 минут. Пожалуйста, обработайте её.";
    $emailSender->send($req['manager_email'], $subject, $body);
}

// Можно также отправить уведомление в Telegram, если настроено