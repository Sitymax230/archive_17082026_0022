<?php
namespace App\Controllers;

use App\Models\Service;
use App\Models\Branch;
use App\Models\Master;
use App\Models\Car;
use App\Models\Request;
use App\Models\User;

class RequestController extends Controller
{
    private $stepData;

    public function __construct()
    {
        parent::__construct();
        // Инициализируем сессионные данные шагов
        if (!isset($_SESSION['booking'])) {
            $_SESSION['booking'] = [];
        }
        $this->stepData = &$_SESSION['booking'];
    }

    // Шаг 1: Выбор услуги и филиала
    public function step1()
    {
        $serviceId = $_GET['service_id'] ?? null;
        $branchId = $_GET['branch_id'] ?? null;

        // Если параметры переданы, сохраняем в сессию
        if ($serviceId && $branchId) {
            $this->stepData['service_id'] = $serviceId;
            $this->stepData['branch_id'] = $branchId;
            $this->redirect('/booking/step2');
        }

        $serviceModel = new Service();
        $branchModel = new Branch();

        $branches = $branchModel->all(['is_active' => 1]);
        $services = [];
        if ($branchId) {
            $services = $branchModel->getServices($branchId);
        } else {
            // Если филиал не выбран, показываем услуги всех филиалов (или пусто)
            $services = $serviceModel->all(['is_active' => 1]);
        }

        $this->render('public/booking_step1', [
            'branches' => $branches,
            'services' => $services,
            'selected_branch' => $branchId,
            'selected_service' => $serviceId,
            'title' => 'Шаг 1: Выбор услуги и филиала'
        ]);
    }

    // Обработка POST для шага 1 (выбор из формы)
    public function step1Post()
    {
        $this->stepData['service_id'] = $_POST['service_id'] ?? null;
        $this->stepData['branch_id'] = $_POST['branch_id'] ?? null;

        if (!$this->stepData['service_id'] || !$this->stepData['branch_id']) {
            $_SESSION['booking_error'] = 'Выберите услугу и филиал';
            $this->redirect('/booking/step1');
        }

        $this->redirect('/booking/step2');
    }

    // Шаг 2: Выбор даты и времени
    public function step2()
    {
        $this->validateStep(1);

        $serviceId = $this->stepData['service_id'];
        $branchId = $this->stepData['branch_id'];

        $serviceModel = new Service();
        $service = $serviceModel->find($serviceId);
        $branchModel = new Branch();
        $branch = $branchModel->find($branchId);

        // Получаем мастеров филиала
        $masterModel = new Master();
        $masters = $masterModel->all(['branch_id' => $branchId, 'is_active' => 1]);

        // Даты для календаря (следующие 14 дней)
        $dates = [];
        for ($i = 0; $i < 14; $i++) {
            $dates[] = date('Y-m-d', strtotime("+$i days"));
        }

        // Выбранная дата (из GET или текущая)
        $selectedDate = $_GET['date'] ?? date('Y-m-d');
        // Получаем слоты для этой даты
        $slots = $serviceModel->getAvailableSlots($serviceId, $branchId, $selectedDate);

        $this->render('public/booking_step2', [
            'service' => $service,
            'branch' => $branch,
            'masters' => $masters,
            'dates' => $dates,
            'selected_date' => $selectedDate,
            'slots' => $slots,
            'title' => 'Шаг 2: Выбор даты и времени'
        ]);
    }

    // Обработка POST для шага 2
    public function step2Post()
    {
        $this->stepData['date'] = $_POST['date'] ?? null;
        $this->stepData['time'] = $_POST['time'] ?? null;
        $this->stepData['master_id'] = $_POST['master_id'] ?? null;

        if (!$this->stepData['date'] || !$this->stepData['time']) {
            $_SESSION['booking_error'] = 'Выберите дату и время';
            $this->redirect('/booking/step2');
        }

        $this->redirect('/booking/step3');
    }

    // Шаг 3: Авторизация/регистрация и выбор авто
    public function step3()
    {
        $this->validateStep(2);

        $user = $this->getCurrentUser();
        $carModel = new Car();
        $cars = [];
        if ($user) {
            $cars = $carModel->getByUser($user['id']);
        }

        $this->render('public/booking_step3', [
            'user' => $user,
            'cars' => $cars,
            'csrf' => $this->generateCsrf(),
            'title' => 'Шаг 3: Авторизация и автомобиль'
        ]);
    }

    // Обработка POST для шага 3
    public function step3Post()
    {
        $this->validateStep(2);

        $user = $this->getCurrentUser();

        // Если пользователь не авторизован, пробуем зарегистрировать
        if (!$user) {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $name = $_POST['name'] ?? '';
            $phone = $_POST['phone'] ?? '';

            // Регистрация
            $userModel = new User();
            if ($userModel->findByEmail($email)) {
                $_SESSION['booking_error'] = 'Пользователь с таким email уже существует. Войдите.';
                $this->redirect('/booking/step3');
            }
            $userId = $userModel->create([
                'email' => $email,
                'password' => $password,
                'name' => $name,
                'phone' => $phone,
                'role' => 'client'
            ]);
            if (!$userId) {
                $_SESSION['booking_error'] = 'Ошибка регистрации';
                $this->redirect('/booking/step3');
            }
            // Авторизуем
            $_SESSION['user_id'] = $userId;
            $_SESSION['user_name'] = $name;
            $_SESSION['user_role'] = 'client';
            $user = $userModel->find($userId);
        }

        // Теперь пользователь есть, обрабатываем автомобиль
        $carId = $_POST['car_id'] ?? null;
        if (!$carId) {
            // Добавляем новый автомобиль
            $carData = [
                'user_id' => $user['id'],
                'brand' => $_POST['brand'] ?? '',
                'model' => $_POST['model'] ?? '',
                'year' => $_POST['year'] ?? null,
                'vin' => $_POST['vin'] ?? '',
                'plate' => $_POST['plate'] ?? '',
                'mileage' => $_POST['mileage'] ?? null,
                'photo' => null // заглушка будет подставлена при выводе
            ];
            $carModel = new Car();
            $carId = $carModel->insert($carData);
            if (!$carId) {
                $_SESSION['booking_error'] = 'Ошибка добавления автомобиля';
                $this->redirect('/booking/step3');
            }
        }

        $this->stepData['car_id'] = $carId;
        $this->stepData['comment'] = $_POST['comment'] ?? '';

        $this->redirect('/booking/step4');
    }

    // Шаг 4: Подтверждение
    public function step4()
    {
        $this->validateStep(3);

        $serviceId = $this->stepData['service_id'];
        $branchId = $this->stepData['branch_id'];
        $masterId = $this->stepData['master_id'] ?? null;
        $carId = $this->stepData['car_id'];
        $date = $this->stepData['date'];
        $time = $this->stepData['time'];
        $comment = $this->stepData['comment'] ?? '';

        $serviceModel = new Service();
        $service = $serviceModel->find($serviceId);
        $branchModel = new Branch();
        $branch = $branchModel->find($branchId);
        $masterModel = new Master();
        $master = $masterId ? $masterModel->find($masterId) : null;
        $carModel = new Car();
        $car = $carModel->find($carId);

        $this->render('public/booking_step4', [
            'service' => $service,
            'branch' => $branch,
            'master' => $master,
            'car' => $car,
            'date' => $date,
            'time' => $time,
            'comment' => $comment,
            'title' => 'Шаг 4: Подтверждение записи'
        ]);
    }

    // Отправка заявки
    public function submit()
{
    $this->validateStep(3);

    $userId = $_SESSION['user_id'] ?? null;
    if (!$userId) {
        $this->redirect('/login');
    }

    // Проверяем, что мастер существует, если он выбран
    $masterId = $this->stepData['master_id'] ?? null;
    if ($masterId) {
        $masterModel = new \App\Models\Master();
        $master = $masterModel->find($masterId);
        if (!$master) {
            $masterId = null; // сбрасываем, если мастер не найден
        }
    } else {
        $masterId = null; // если не выбран мастер – явно NULL
    }

    // Также проверяем, что car_id существует
    $carId = $this->stepData['car_id'] ?? null;
    if (!$carId) {
        $_SESSION['booking_error'] = 'Не выбран автомобиль';
        $this->redirect('/booking/step3');
    }

    $requestModel = new Request();
    $requestId = $requestModel->insert([
        'user_id' => $userId,
        'branch_id' => $this->stepData['branch_id'],
        'service_id' => $this->stepData['service_id'],
        'master_id' => $masterId,  // теперь либо ID, либо NULL
        'car_id' => $carId,
        'desired_time' => $this->stepData['date'] . ' ' . $this->stepData['time'] . ':00',
        'status' => 'new',
        'comment' => $this->stepData['comment'] ?? ''
    ]);

    if (!$requestId) {
        $_SESSION['booking_error'] = 'Ошибка отправки заявки';
        $this->redirect('/booking/step4');
    }

    // Очищаем сессию записи
    unset($_SESSION['booking']);

    // Отправляем уведомление менеджеру
    $this->notifyManager($requestId);

    // Показываем страницу успеха
    $this->render('public/booking_success', [
        'request_id' => $requestId,
        'title' => 'Заявка отправлена!'
    ]);
}

    private function validateStep($step)
    {
        // Проверяем, что предыдущие шаги заполнены
        $required = ['service_id', 'branch_id'];
        if ($step >= 2) {
            $required = array_merge($required, ['date', 'time']);
        }
        if ($step >= 3) {
            $required = array_merge($required, ['car_id']);
        }
        foreach ($required as $key) {
            if (empty($this->stepData[$key])) {
                $_SESSION['booking_error'] = 'Пожалуйста, заполните все предыдущие шаги';
                $this->redirect('/booking/step1');
            }
        }
    }

    private function notifyManager($requestId)
    {
        // Здесь отправка email менеджеру филиала
        // Реализация через EmailSender
        $emailSender = new \App\Helpers\EmailSender();
        $emailSender->sendManagerNotification($requestId);
    }
}