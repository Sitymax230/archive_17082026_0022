<?php
namespace App\Controllers;

use App\Models\Review;
use App\Models\Request;

class ReviewController extends Controller
{
    // Публичный список отзывов (главная, страница филиала)
    public function list()
    {
        $branchId = $_GET['branch'] ?? null;
        $masterId = $_GET['master'] ?? null;
        $reviewModel = new Review();

        $conditions = ['status' => 'approved'];
        if ($branchId) $conditions['branch_id'] = $branchId;
        if ($masterId) $conditions['master_id'] = $masterId;
        $reviews = $reviewModel->all($conditions, 'created_at DESC LIMIT 20');

        $this->render('public/reviews', [
            'reviews' => $reviews,
            'title' => 'Отзывы'
        ]);
    }

    // Админ-панель модерации (для администратора сети или управляющего филиалом)
    public function moderate()
    {
        $this->requireAuth();
        $user = $this->getCurrentUser();
        if (!in_array($user['role'], ['admin', 'manager'])) {
            http_response_code(403);
            exit;
        }

        $reviewModel = new Review();
        if ($user['role'] === 'admin') {
            $pending = $reviewModel->all(['status' => 'pending']);
        } else {
            // Менеджер видит только отзывы по своему филиалу
            $pending = $reviewModel->all(['status' => 'pending', 'branch_id' => $user['branch_id']]);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $reviewId = $_POST['review_id'] ?? 0;
            $action = $_POST['action'] ?? '';
            if ($action === 'approve') {
                $reviewModel->update($reviewId, ['status' => 'approved']);
                // Начисляем бонус клиенту (если ещё не начислен)
                $review = $reviewModel->find($reviewId);
                if ($review && $review['status'] !== 'approved') {
                    $bonusModel = new \App\Models\Bonus();
                    $bonusModel->addBonus($review['user_id'], 50, 'Бонус за отзыв');
                }
            } elseif ($action === 'reject') {
                $reviewModel->update($reviewId, ['status' => 'rejected']);
            }
            $_SESSION['review_success'] = 'Отзыв обработан';
            $this->redirect('/admin/reviews');
        }

        $this->render('admin/reviews_moderate', [
            'pending' => $pending,
            'title' => 'Модерация отзывов'
        ]);
    }

    // Оставить отзыв (через ЛК)
    public function add()
    {
        // Уже реализовано в AccountController::addReview
    }
}