#!/usr/bin/env php
<?php
// cron/send_mileage_reminders.php
require_once __DIR__ . '/../config/autoload.php';

use App\Models\Car;
use App\Models\User;
use App\Helpers\EmailSender;

$carModel = new Car();
// Получаем все автомобили, у которых пробег близок к регламенту (например, каждые 15000 км)
// В реальности нужно хранить последнее ТО, но для примера будем проверять остаток до 15000
$cars = $carModel->all();
$emailSender = new EmailSender();

foreach ($cars as $car) {
    $mileage = $car['mileage'];
    $reminderInterval = 15000; // км
    $nextService = ceil($mileage / $reminderInterval) * $reminderInterval;
    $diff = $nextService - $mileage;
    if ($diff > 0 && $diff <= 3000) {
        // Отправляем напоминание владельцу
        $userModel = new User();
        $user = $userModel->find($car['user_id']);
        if ($user) {
            $subject = 'Напоминание о ТО для ' . $car['brand'] . ' ' . $car['model'];
            $body = "Пробег вашего автомобиля составляет {$mileage} км. Рекомендуем пройти ТО через " . round($diff / 1000, 1) . " тыс. км.";
            $emailSender->send($user['email'], $subject, $body);
        }
    }
}