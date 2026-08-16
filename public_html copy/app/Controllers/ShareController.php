<?php
namespace App\Controllers;

use App\Models\Order;
use App\Models\PhotoReport;
use App\Helpers\ImageGenerator;

class ShareController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireAuth();
    }

    // Страница предпросмотра шеринга
    public function show($orderId)
    {
        $userId = $_SESSION['user_id'];
        $orderModel = new Order();
        $order = $orderModel->getByRequest($orderId); // request_id = order_id
        if (!$order) {
            http_response_code(404);
            echo 'Заказ не найден';
            exit;
        }
        // Проверяем, что заказ принадлежит пользователю
        $requestModel = new \App\Models\Request();
        $request = $requestModel->find($orderId);
        if (!$request || $request['user_id'] != $userId) {
            http_response_code(403);
            echo 'Доступ запрещён';
            exit;
        }

        // Получаем фото из отчёта (последнее)
        $photoModel = new PhotoReport();
        $photos = $photoModel->getByOrder($orderId);
        $latestPhoto = !empty($photos) ? end($photos) : null;

        // Если есть фото, генерируем изображение для шеринга
        $shareImage = null;
        if ($latestPhoto && !empty($latestPhoto['photo_path'])) {
            $generator = new ImageGenerator();
            $fullPath = __DIR__ . '/../../public/' . $latestPhoto['photo_path'];
            $logoPath = __DIR__ . '/../../public/assets/images/logo.png';
            $defaultText = 'Вот как ремонтировали мою ласточку #RemZona10';
            $shareImage = $generator->generateShareImage($fullPath, $defaultText, $logoPath);
        }

        $this->render('account/share', [
            'share_image' => $shareImage,
            'order_id' => $orderId,
            'title' => 'Поделиться результатом'
        ]);
    }

    // Генерация с кастомным текстом (AJAX)
    public function generate()
    {
        $orderId = $_POST['order_id'] ?? 0;
        $text = $_POST['text'] ?? 'Вот как ремонтировали мою ласточку #RemZona10';
        // Аналогично проверяем доступ
        // Генерируем и возвращаем URL изображения
    }
}