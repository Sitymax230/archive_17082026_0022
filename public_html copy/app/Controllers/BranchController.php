<?php
namespace App\Controllers;

use App\Models\Branch;
use App\Models\Request;
use App\Models\Master;
use App\Models\Service;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\Bonus;
use App\Models\Database;

class BranchController extends Controller
{
    private $branchId;
    private $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = Database::getInstance();
        $this->requireAuth();
        $user = $this->getCurrentUser();

        if (!in_array($user['role'], ['manager', 'admin'])) {
            http_response_code(403);
            echo 'Доступ запрещён. Только для менеджеров и администраторов.';
            exit;
        }

        if ($user['role'] === 'admin') {
            $branchModel = new Branch();
            $first = $branchModel->all(['is_active' => 1], 'id ASC LIMIT 1');
            $this->branchId = !empty($first) ? $first[0]['id'] : null;
        } else {
            if (empty($user['branch_id'])) {
                http_response_code(403);
                echo 'Ваш аккаунт не привязан к филиалу.';
                exit;
            }
            $this->branchId = $user['branch_id'];
        }
    }

    // --- ПУБЛИЧНЫЙ МЕТОД ---
    public function map()
    {
        $branchModel = new Branch();
        $branches = $branchModel->all(['is_active' => 1]);
        $this->render('public/branches', [
            'branches' => $branches,
            'title' => 'Филиалы'
        ]);
    }

    // --- ЗАЩИЩЁННЫЕ МЕТОДЫ ---
    public function dashboard()
    {
        $requestModel = new Request();
        $masterModel = new Master();
        $newRequests = count($requestModel->getPendingForBranch($this->branchId));
        $totalRequests = count($requestModel->all(['branch_id' => $this->branchId]));
        $mastersCount = count($masterModel->all(['branch_id' => $this->branchId, 'is_active' => 1]));

        $this->render('branch/dashboard', [
            'new_requests' => $newRequests,
            'total_requests' => $totalRequests,
            'masters_count' => $mastersCount,
            'title' => 'Панель филиала'
        ]);
    }

    public function requests()
    {
        $requestModel = new Request();
        $pending = $requestModel->getPendingForBranch($this->branchId);
        $all = $requestModel->all(['branch_id' => $this->branchId], 'created_at DESC');
        $this->render('branch/requests', [
            'pending' => $pending,
            'all' => $all,
            'title' => 'Заявки'
        ]);
    }

    public function requestEdit($id)
    {
        $requestModel = new Request();
        $request = $requestModel->getDetailed($id);
        if (!$request || $request['branch_id'] != $this->branchId) {
            http_response_code(404);
            echo 'Заявка не найдена';
            exit;
        }
        $masterModel = new Master();
        $masters = $masterModel->all(['branch_id' => $this->branchId, 'is_active' => 1]);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            return $this->updateRequest($id);
        }

        $this->render('branch/request_edit', [
            'request' => $request,
            'masters' => $masters,
            'title' => 'Редактирование заявки #' . $id
        ]);
    }

    public function updateRequest($id = null)
    {
        if ($id === null) {
            $id = $_POST['id'] ?? 0;
        }
        $requestModel = new Request();
        $request = $requestModel->getDetailed($id);
        if (!$request || $request['branch_id'] != $this->branchId) {
            http_response_code(404);
            echo 'Заявка не найдена';
            exit;
        }

        $status = $_POST['status'] ?? 'new';
        $masterId = $_POST['master_id'] ?? null;
        $newTime = $_POST['desired_time'] ?? $request['desired_time'];
        $data = ['status' => $status];
        if ($masterId) $data['master_id'] = $masterId;
        if ($newTime) $data['desired_time'] = $newTime;
        $requestModel->update($id, $data);

        if ($status === 'confirmed') {
            $orderModel = new Order();
            $orderModel->insert(['request_id' => $id, 'final_price_works' => 0, 'final_price_parts' => 0, 'payment_status' => 'unpaid']);
        }
        $_SESSION['branch_success'] = 'Заявка обновлена';
        $this->redirect('/branch/requests');
    }

    public function schedule()
    {
        $masterModel = new Master();
        $masters = $masterModel->all(['branch_id' => $this->branchId, 'is_active' => 1]);
        $weekDates = [];
        for ($i = 0; $i < 7; $i++) {
            $weekDates[] = date('Y-m-d', strtotime("+$i days"));
        }
        $schedule = [];
        foreach ($masters as $master) {
            $schedule[$master['id']] = [];
            foreach ($weekDates as $date) {
                $slots = $masterModel->getSchedule($master['id'], $date);
                $schedule[$master['id']][$date] = $slots;
            }
        }
        $this->render('branch/schedule', [
            'masters' => $masters,
            'weekDates' => $weekDates,
            'schedule' => $schedule,
            'title' => 'Расписание'
        ]);
    }

    public function masters()
    {
        $masterModel = new Master();
        $userModel = new User();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = $_POST['user_id'] ?? 0;
            $specialization = $_POST['specialization'] ?? '';
            $experience = (int)($_POST['experience'] ?? 0);

            if ($userId) {
                $user = $userModel->find($userId);
                if ($user && $user['role'] === 'master') {
                    // Проверяем, что ещё не добавлен в этот филиал
                    $existing = $masterModel->all(['user_id' => $userId, 'branch_id' => $this->branchId]);
                    if (empty($existing)) {
                        $masterModel->insert([
                            'user_id' => $userId,
                            'branch_id' => $this->branchId,
                            'specialization' => $specialization,
                            'experience' => $experience,
                            'is_active' => 1,
                            'rating' => 0,
                        ]);
                        // Привязываем пользователя к филиалу
                        $userModel->update($userId, ['branch_id' => $this->branchId]);
                        $_SESSION['branch_success'] = 'Мастер успешно добавлен!';
                    } else {
                        $_SESSION['branch_error'] = 'Этот пользователь уже является мастером в данном филиале.';
                    }
                } else {
                    $_SESSION['branch_error'] = 'Выбранный пользователь не имеет роль «мастер».';
                }
            } else {
                $_SESSION['branch_error'] = 'Выберите пользователя.';
            }
            $this->redirect('/branch/masters');
        }

        // Получаем мастеров с именами
        $sql = "SELECT m.*, u.name as full_name
                FROM masters m
                JOIN users u ON m.user_id = u.id
                WHERE m.branch_id = ? AND m.is_active = 1
                ORDER BY m.rating DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$this->branchId]);
        $masters = $stmt->fetchAll();

        // Пользователи с ролью master, не привязанные к филиалу
        $sql = "SELECT * FROM users WHERE role = 'master' AND branch_id IS NULL";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $availableUsers = $stmt->fetchAll();

        $this->render('branch/masters', [
            'masters' => $masters,
            'available_users' => $availableUsers,
            'title' => 'Мастера'
        ]);
    }

    public function services()
    {
        $serviceModel = new Service();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Обработка через отдельный метод
            return $this->saveService();
        }
        $services = $serviceModel->all(['branch_id' => $this->branchId]);
        $this->render('branch/services', [
            'services' => $services,
            'title' => 'Услуги'
        ]);
    }

    public function saveService()
    {
        $serviceModel = new Service();
        $data = [
            'branch_id' => $this->branchId,
            'name' => $_POST['name'] ?? '',
            'description' => $_POST['description'] ?? '',
            'price_from' => $_POST['price_from'] ?? 0,
            'duration_minutes' => $_POST['duration_minutes'] ?? 60,
            'is_active' => isset($_POST['is_active']) ? 1 : 0
        ];
        if (isset($_POST['id']) && $_POST['id']) {
            $serviceModel->update($_POST['id'], $data);
        } else {
            $serviceModel->insert($data);
        }
        $_SESSION['branch_success'] = 'Услуга сохранена';
        $this->redirect('/branch/services');
    }

    public function stock()
    {
        $productModel = new Product();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'branch_id' => $this->branchId,
                'name' => $_POST['name'] ?? '',
                'description' => $_POST['description'] ?? '',
                'price' => $_POST['price'] ?? 0,
                'stock' => $_POST['stock'] ?? 0,
                'is_active' => isset($_POST['is_active']) ? 1 : 0
            ];
            if (isset($_POST['id']) && $_POST['id']) {
                $productModel->update($_POST['id'], $data);
            } else {
                $productModel->insert($data);
            }
            $_SESSION['branch_success'] = 'Товар сохранён';
            $this->redirect('/branch/stock');
        }
        $products = $productModel->all(['branch_id' => $this->branchId]);
        $this->render('branch/stock', [
            'products' => $products,
            'title' => 'Склад'
        ]);
    }

    public function reports()
    {
        $orderModel = new Order();
        $requests = $this->getCompletedRequests();
        $totalRevenue = 0;
        foreach ($requests as $r) {
            $order = $orderModel->find($r['id']);
            if ($order && $order['payment_status'] == 'paid') {
                $totalRevenue += $order['final_price_works'] + $order['final_price_parts'];
            }
        }
        $this->render('branch/reports', [
            'total_revenue' => $totalRevenue,
            'completed_count' => count($requests),
            'title' => 'Отчёты'
        ]);
    }

    public function settings()
    {
        $branchModel = new Branch();
        $branch = $branchModel->find($this->branchId);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            return $this->updateSettings();
        }
        $this->render('branch/settings', [
            'branch' => $branch,
            'title' => 'Настройки филиала'
        ]);
    }

    public function updateSettings()
    {
        $branchModel = new Branch();
        $branch = $branchModel->find($this->branchId);
        $data = [
            'name' => $_POST['name'] ?? $branch['name'],
            'address' => $_POST['address'] ?? $branch['address'],
            'phone' => $_POST['phone'] ?? $branch['phone'],
            'working_hours' => $_POST['working_hours'] ?? $branch['working_hours'],
        ];
        $branchModel->update($this->branchId, $data);
        $_SESSION['branch_success'] = 'Настройки обновлены';
        $this->redirect('/branch/settings');
    }

    private function getCompletedRequests()
    {
        $requestModel = new Request();
        return $requestModel->all(['branch_id' => $this->branchId, 'status' => 'completed']);
    }
}