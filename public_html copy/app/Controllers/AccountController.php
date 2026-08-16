<?php
namespace App\Controllers;

use App\Models\Car;
use App\Models\Request;
use App\Models\Bonus;
use App\Models\Review;
use App\Models\User;

class AccountController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireAuth();
    }

    public function dashboard()
{
    $userId = $_SESSION['user_id'];
    $user = $this->getCurrentUser();

    // --- Получаем автомобили пользователя ---
    $carModel = new Car();
    $cars = $carModel->getByUser($userId);

    // --- Получаем записи и определяем ближайшую активную ---
    $requestModel = new Request();
    $requests = $requestModel->getByUser($userId);
    $upcoming = null;
    if ($requests) {
        foreach ($requests as $r) {
            if (!in_array($r['status'], ['canceled', 'completed', 'paid'])) {
                $upcoming = $r;
                break;
            }
        }
    }

    // --- Бонусный баланс ---
    $bonusModel = new Bonus();
    $balance = $bonusModel->getBalance($userId);

    // --- Передаём все необходимые переменные в шаблон ---
    $this->render('account/dashboard', [
        'user' => $user,
        'upcoming' => $upcoming,
        'balance' => $balance,
        'cars' => $cars,            // <-- добавлено
        'requests' => $requests,    // <-- добавлено
        'title' => 'Личный кабинет'
    ]);
}

    public function requests()
    {
        $userId = $_SESSION['user_id'];
        $requestModel = new Request();
        $requests = $requestModel->getByUser($userId);

        $this->render('account/requests', [
            'requests' => $requests,
            'title' => 'Мои записи'
        ]);
    }

    public function requestDetail($id)
    {
        $userId = $_SESSION['user_id'];
        $requestModel = new Request();
        $request = $requestModel->getDetailed($id);

        if (!$request || $request['user_id'] != $userId) {
            http_response_code(403);
            echo 'Доступ запрещён';
            exit;
        }

        // Получаем фотоотчёт (из таблицы photo_reports)
        $reportModel = new \App\Models\PhotoReport();
        $reports = $reportModel->getByOrder($request['id']);

        $this->render('account/request', [
            'request' => $request,
            'reports' => $reports,
            'title' => 'Детали записи'
        ]);
    }

    public function garage()
    {
        $userId = $_SESSION['user_id'];
        $carModel = new Car();
        $cars = $carModel->getByUser($userId);

        $this->render('account/garage', [
            'cars' => $cars,
            'default_photo' => $carModel->getDefaultPhoto(),
            'title' => 'Мой гараж'
        ]);
    }
/**
 * Отображение формы добавления автомобиля
 */
public function addCarForm()
{
    $userId = $_SESSION['user_id'];
    // Можно передать список марок для выбора, если нужно
    $this->render('account/car_form', [
        'title' => 'Добавить автомобиль',
        'car' => null, // для новой машины
        'action' => '/account/garage/add',
    ]);
}

/**
 * Отображение формы редактирования автомобиля
 */
public function editCarForm($id)
{
    $userId = $_SESSION['user_id'];
    $carModel = new Car();
    $car = $carModel->find($id);
    // Проверка, что авто принадлежит пользователю
    if (!$car || $car['user_id'] != $userId) {
        http_response_code(404);
        echo 'Автомобиль не найден';
        exit;
    }
    $this->render('account/car_form', [
        'title' => 'Редактировать автомобиль',
        'car' => $car,
        'action' => '/account/garage/edit/' . $id,
    ]);
}
    public function addCar()
    {
        $userId = $_SESSION['user_id'];
        $carData = [
            'user_id' => $userId,
            'brand' => $_POST['brand'] ?? '',
            'model' => $_POST['model'] ?? '',
            'year' => $_POST['year'] ?? null,
            'vin' => $_POST['vin'] ?? '',
            'plate' => $_POST['plate'] ?? '',
            'mileage' => $_POST['mileage'] ?? null,
            'photo' => null
        ];

        // Обработка загрузки фото
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $upload = new \App\Helpers\UploadHelper();
            $photoPath = $upload->uploadCarPhoto($_FILES['photo'], $userId);
            if ($photoPath) {
                $carData['photo'] = $photoPath;
            }
        }

        $carModel = new Car();
        $carModel->insert($carData);

        $this->redirect('/account/garage');
    }

    public function editCar($id)
    {
        $userId = $_SESSION['user_id'];
        $carModel = new Car();
        $car = $carModel->find($id);
        if (!$car || $car['user_id'] != $userId) {
            http_response_code(403);
            exit;
        }

        $carData = [
            'brand' => $_POST['brand'] ?? $car['brand'],
            'model' => $_POST['model'] ?? $car['model'],
            'year' => $_POST['year'] ?? $car['year'],
            'vin' => $_POST['vin'] ?? $car['vin'],
            'plate' => $_POST['plate'] ?? $car['plate'],
            'mileage' => $_POST['mileage'] ?? $car['mileage'],
        ];

        // Обработка фото
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $upload = new \App\Helpers\UploadHelper();
            $photoPath = $upload->uploadCarPhoto($_FILES['photo'], $userId);
            if ($photoPath) {
                $carData['photo'] = $photoPath;
            }
        }

        $carModel->update($id, $carData);
        $this->redirect('/account/garage');
    }

    public function bonuses()
    {
        $userId = $_SESSION['user_id'];
        $bonusModel = new Bonus();
        $balance = $bonusModel->getBalance($userId);
        $history = $bonusModel->getHistory($userId);

        // Реферальная ссылка
        $refLink = $GLOBALS['config']['site']['url'] . '?ref=' . $userId;

        $this->render('account/bonuses', [
            'balance' => $balance,
            'history' => $history,
            'ref_link' => $refLink,
            'title' => 'Бонусы и скидки'
        ]);
    }

    public function reviews()
    {
        $userId = $_SESSION['user_id'];
        $reviewModel = new Review();
        $reviews = $reviewModel->getByUser($userId);

        // Для нового отзыва показываем завершённые заказы без отзыва
        $requestModel = new Request();
        $completedOrders = $requestModel->getByUser($userId, 'completed');

        $this->render('account/reviews', [
            'reviews' => $reviews,
            'completed_orders' => $completedOrders,
            'title' => 'Мои отзывы'
        ]);
    }

    public function addReview()
    {
        $userId = $_SESSION['user_id'];
        $orderId = $_POST['order_id'] ?? 0;
        $rating = $_POST['rating'] ?? 0;
        $text = $_POST['text'] ?? '';

        // Проверяем, что заказ завершён и принадлежит пользователю
        $requestModel = new Request();
        $request = $requestModel->find($orderId);
        if (!$request || $request['user_id'] != $userId || $request['status'] != 'completed') {
            die('Некорректный заказ');
        }

        $reviewModel = new Review();
        $reviewModel->insert([
            'order_id' => $orderId,
            'user_id' => $userId,
            'branch_id' => $request['branch_id'],
            'service_id' => $request['service_id'],
            'master_id' => $request['master_id'],
            'rating' => $rating,
            'text' => $text,
            'status' => 'pending'
        ]);

        // Начисляем бонус за отзыв
        $bonusModel = new Bonus();
        $bonusModel->addBonus($userId, 50, 'Бонус за отзыв');

        $this->redirect('/account/reviews');
    }

    public function settings()
    {
        $userId = $_SESSION['user_id'];
        $userModel = new User();
        $user = $userModel->find($userId);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->updateSettings($userId);
        }

        $this->render('account/settings', [
            'user' => $user,
            'csrf' => $this->generateCsrf(),
            'title' => 'Настройки'
        ]);
    }

    private function updateSettings($userId)
    {
        $name = $_POST['name'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $notifications = json_encode([
            'email' => isset($_POST['notify_email']) ? 1 : 0,
            'telegram' => isset($_POST['notify_telegram']) ? 1 : 0,
            'whatsapp' => isset($_POST['notify_whatsapp']) ? 1 : 0,
        ]);

        $userModel = new User();
        $userModel->update($userId, [
            'name' => $name,
            'phone' => $phone,
            'notification_settings' => $notifications
        ]);

        if (!empty($_POST['password'])) {
            $userModel->update($userId, [
                'password_hash' => password_hash($_POST['password'], PASSWORD_DEFAULT)
            ]);
        }

        $_SESSION['user_name'] = $name;
        $_SESSION['success_message'] = 'Настройки обновлены';
        $this->redirect('/account/settings');
    }
}