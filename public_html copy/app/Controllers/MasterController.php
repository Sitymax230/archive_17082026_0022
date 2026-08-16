<?php
namespace App\Controllers;

use App\Models\Request;
use App\Models\Order;
use App\Models\PhotoReport;
use App\Models\Master;
use App\Models\Review;
use App\Models\UploadHelper;

class MasterController extends Controller
{
    private $masterId;
    private $masterData;

    public function __construct()
    {
        parent::__construct();
        // Не требуем авторизацию для публичных методов list и profile
        // они обрабатываются отдельно
    }

    // --- ПУБЛИЧНЫЕ МЕТОДЫ ---
    public function list()
    {
        $masterModel = new Master();
        $sql = "SELECT m.*, u.name as full_name, b.name as branch_name
                FROM masters m
                JOIN users u ON m.user_id = u.id
                JOIN branches b ON m.branch_id = b.id
                WHERE m.is_active = 1
                ORDER BY m.rating DESC";
        $stmt = $masterModel->db->prepare($sql);
        $stmt->execute();
        $masters = $stmt->fetchAll();

        $this->render('public/masters', [
            'masters' => $masters,
            'title' => 'Наши мастера'
        ]);
    }

    public function profile($id)
    {
        $masterModel = new Master();
        $master = $masterModel->getWithUser($id);
        if (!$master) {
            http_response_code(404);
            echo 'Мастер не найден';
            exit;
        }
        $reviewModel = new Review();
        $reviews = $reviewModel->getByMaster($id);
        $this->render('public/master', [
            'master' => $master,
            'reviews' => $reviews,
            'title' => $master['full_name'] ?? 'Мастер'
        ]);
    }

    // --- МЕТОДЫ ДЛЯ АВТОРИЗОВАННЫХ МАСТЕРОВ ---
    private function requireMaster()
    {
        $this->requireAuth();
        $user = $this->getCurrentUser();
        if ($user['role'] !== 'master') {
            http_response_code(403);
            echo 'Доступ запрещён. Только для мастеров.';
            exit;
        }
        if (empty($this->masterId)) {
            $masterModel = new Master();
            $masters = $masterModel->all(['user_id' => $user['id'], 'is_active' => 1]);
            if (empty($masters)) {
                http_response_code(403);
                echo 'Мастер не найден. Обратитесь к администратору.';
                exit;
            }
            $this->masterData = $masters[0];
            $this->masterId = $this->masterData['id'];
        }
    }

    public function dashboard()
    {
        $this->requireMaster();
        $requestModel = new Request();
        $orders = $requestModel->all(['master_id' => $this->masterId], 'desired_time ASC');
        $this->render('master/dashboard', [
            'orders' => $orders,
            'master' => $this->masterData,
            'title' => 'Мои заказы'
        ]);
    }

    public function orderDetail($id)
    {
        $this->requireMaster();
        $requestModel = new Request();
        $request = $requestModel->getDetailed($id);
        if (!$request || $request['master_id'] != $this->masterId) {
            http_response_code(404);
            echo 'Заказ не найден или не назначен вам';
            exit;
        }
        $orderModel = new Order();
        $order = $orderModel->find($id);
        $photoModel = new PhotoReport();
        $photos = $photoModel->getByOrder($id);

        $this->render('master/order', [
            'request' => $request,
            'order' => $order,
            'photos' => $photos,
            'title' => 'Заказ #' . $id
        ]);
    }

    public function uploadReport()
    {
        $this->requireMaster();
        $orderId = $_POST['order_id'] ?? 0;
        $stage = $_POST['stage'] ?? 'process';
        $comment = $_POST['comment'] ?? '';

        $requestModel = new Request();
        $request = $requestModel->find($orderId);
        if (!$request || $request['master_id'] != $this->masterId) {
            die('Доступ запрещён');
        }

        $upload = new UploadHelper();
        $photoPath = '';
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $photoPath = $upload->uploadReportPhoto($_FILES['photo'], $orderId);
        }

        $photoModel = new PhotoReport();
        $photoModel->insert([
            'order_id' => $orderId,
            'stage' => $stage,
            'photo_path' => $photoPath,
            'comment' => $comment,
            'created_by' => $_SESSION['user_id']
        ]);

        $_SESSION['master_success'] = 'Фото добавлено';
        $this->redirect('/master/order/' . $orderId);
    }

    public function updatePrice()
    {
        $this->requireMaster();
        $orderId = $_POST['order_id'] ?? 0;
        $worksPrice = $_POST['final_price_works'] ?? 0;
        $partsPrice = $_POST['final_price_parts'] ?? 0;

        $requestModel = new Request();
        $request = $requestModel->find($orderId);
        if (!$request || $request['master_id'] != $this->masterId) {
            die('Доступ запрещён');
        }

        $orderModel = new Order();
        $orderModel->update($orderId, [
            'final_price_works' => $worksPrice,
            'final_price_parts' => $partsPrice,
            'completed_at' => date('Y-m-d H:i:s')
        ]);
        $requestModel->update($orderId, ['status' => 'completed']);

        $_SESSION['master_success'] = 'Стоимость обновлена, заказ завершён';
        $this->redirect('/master/order/' . $orderId);
    }

    public function schedule()
    {
        $this->requireMaster();
        $this->render('master/schedule', [
            'title' => 'Мой график'
        ]);
    }

    public function reviews()
    {
        $this->requireMaster();
        $reviewModel = new Review();
        $reviews = $reviewModel->getByMaster($this->masterId);
        $this->render('master/reviews', [
            'reviews' => $reviews,
            'title' => 'Мои отзывы'
        ]);
    }

    public function photo()
    {
        $this->requireMaster();
        // Редирект на список заказов, так как фотоотчёт обычно внутри order
        $this->redirect('/master');
    }
}