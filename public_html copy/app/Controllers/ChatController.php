<?php
namespace App\Controllers;

use App\Models\Chat;
use App\Models\Request;

class ChatController extends Controller
{
    public function send()
    {
        // Проверка авторизации
        $this->requireAuth();
        $userId = $_SESSION['user_id'];
        $orderId = $_POST['order_id'] ?? 0;
        $message = trim($_POST['message'] ?? '');
        if (!$message || !$orderId) {
            $this->json(['error' => 'Недостаточно данных']);
        }

        // Проверяем, что пользователь имеет доступ к этому заказу
        $requestModel = new Request();
        $request = $requestModel->find($orderId);
        if (!$request) {
            $this->json(['error' => 'Заказ не найден']);
        }

        // Определяем роль отправителя
        $user = $this->getCurrentUser();
        $role = 'client';
        if (in_array($user['role'], ['manager', 'admin']) && $request['branch_id'] == $user['branch_id']) {
            $role = 'manager';
        } elseif ($user['role'] == 'master' && $request['master_id'] == $user['id']) {
            $role = 'master';
        } elseif ($request['user_id'] != $userId) {
            $this->json(['error' => 'Доступ запрещён']);
        }

        $chatModel = new Chat();
        $chatModel->insert([
            'order_id' => $orderId,
            'user_id' => $userId,
            'sender_role' => $role,
            'message' => $message,
            'is_read' => 0
        ]);

        // Отправляем уведомление получателю (упрощённо)
        $this->notifyParticipants($orderId, $message, $role);

        $this->json(['success' => true]);
    }

    // Поллинг новых сообщений
    public function poll($orderId)
    {
        $this->requireAuth();
        $userId = $_SESSION['user_id'];
        $lastId = $_GET['last_id'] ?? 0;

        // Проверка доступа (как выше)
        $requestModel = new Request();
        $request = $requestModel->find($orderId);
        if (!$request || ($request['user_id'] != $userId && !$this->isStaff($orderId))) {
            $this->json(['error' => 'Доступ запрещён']);
        }

        $chatModel = new Chat();
        $messages = $chatModel->getNewMessages($orderId, $lastId);

        // Отмечаем сообщения как прочитанные (для текущего пользователя)
        if ($messages) {
            $chatModel->markAsRead($orderId, $userId);
        }

        $this->json(['messages' => $messages]);
    }

    private function isStaff($orderId)
    {
        // Проверяем, является ли текущий пользователь сотрудником, привязанным к заказу
        $user = $this->getCurrentUser();
        if (in_array($user['role'], ['manager', 'admin'])) {
            // Проверяем, что филиал совпадает
            $requestModel = new Request();
            $request = $requestModel->find($orderId);
            return $request && $request['branch_id'] == $user['branch_id'];
        }
        if ($user['role'] == 'master') {
            $masterModel = new \App\Models\Master();
            $master = $masterModel->all(['user_id' => $user['id'], 'is_active' => 1]);
            if ($master) {
                $requestModel = new Request();
                $request = $requestModel->find($orderId);
                return $request && $request['master_id'] == $master[0]['id'];
            }
        }
        return false;
    }

    private function notifyParticipants($orderId, $message, $senderRole)
    {
        // Упрощённо: отправка email получателям (клиент, менеджер, мастер)
        // Реализация через EmailSender
    }
}