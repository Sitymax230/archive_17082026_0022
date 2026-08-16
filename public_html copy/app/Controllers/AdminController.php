<?php
namespace App\Controllers;

use App\Models\Branch;
use App\Models\User;
use App\Models\ShopOrder;
use App\Models\Review;
use App\Models\Bonus;
use App\Models\Database;

class AdminController extends Controller
{
    private $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = Database::getInstance();
        $this->requireAuth();
        $user = $this->getCurrentUser();
        if ($user['role'] !== 'admin') {
            http_response_code(403);
            echo 'Доступ запрещён. Только для администраторов сети.';
            exit;
        }
    }

    public function dashboard()
    {
        $branchModel = new Branch();
        $userModel = new User();
        $branches = $branchModel->all(['is_active' => 1]);
        $users = $userModel->all();
        $staff = $userModel->all(['role' => ['manager', 'master', 'warehouse']]);

        $this->render('admin/dashboard', [
            'branches_count' => count($branches),
            'users_count' => count($users),
            'staff_count' => count($staff),
            'title' => 'Дашборд сети'
        ]);
    }

    public function branches()
    {
        $branchModel = new Branch();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => $_POST['name'] ?? '',
                'address' => $_POST['address'] ?? '',
                'phone' => $_POST['phone'] ?? '',
                'working_hours' => $_POST['working_hours'] ?? '',
                'lat' => $_POST['lat'] ?? null,
                'lng' => $_POST['lng'] ?? null,
                'is_active' => isset($_POST['is_active']) ? 1 : 0
            ];
            if (isset($_POST['id']) && $_POST['id']) {
                $branchModel->update($_POST['id'], $data);
            } else {
                $branchModel->insert($data);
            }
            $_SESSION['admin_success'] = 'Филиал сохранён';
            $this->redirect('/admin/branches');
        }

        $branches = $branchModel->all();
        $this->render('admin/branches', [
            'branches' => $branches,
            'title' => 'Филиалы'
        ]);
    }

    public function users()
    {
        $userModel = new User();
        $users = $userModel->all();
        $this->render('admin/users', [
            'users' => $users,
            'title' => 'Пользователи'
        ]);
    }

    public function staff()
    {
        $userModel = new User();
        $branchModel = new Branch();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = $_POST['user_id'] ?? 0;
            $role = $_POST['role'] ?? 'client';
            $branchId = $_POST['branch_id'] ?? null;
            $userModel->update($userId, ['role' => $role, 'branch_id' => $branchId]);
            $_SESSION['admin_success'] = 'Сотрудник обновлён';
            $this->redirect('/admin/staff');
        }
        $staff = $userModel->all(['role' => ['manager', 'master', 'warehouse', 'admin']]);
        $branches = $branchModel->all();
        $this->render('admin/staff', [
            'staff' => $staff,
            'branches' => $branches,
            'title' => 'Сотрудники'
        ]);
    }

    public function settings()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            return $this->updateSettings();
        }
        $this->render('admin/settings', [
            'title' => 'Настройки сети'
        ]);
    }

    public function updateSettings()
    {
        // Логика сохранения настроек
        $_SESSION['admin_success'] = 'Настройки сохранены';
        $this->redirect('/admin/settings');
    }

    public function analytics()
    {
        $this->render('admin/analytics', [
            'title' => 'Аналитика'
        ]);
    }

    public function orders()
    {
        $shopOrderModel = new ShopOrder();
        $orders = $shopOrderModel->getAllWithUsers();
        $this->render('admin/orders', [
            'orders' => $orders,
            'title' => 'Заказы клиентов'
        ]);
    }
}