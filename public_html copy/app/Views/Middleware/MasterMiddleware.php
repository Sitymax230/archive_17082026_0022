<?php
namespace App\Middleware;

class MasterMiddleware
{
    /**
     * Проверяет, что пользователь является мастером (роль master, привязан к филиалу).
     * Возвращает ID мастера.
     */
    public static function check()
    {
        AuthMiddleware::check();
        $user = AuthMiddleware::getUser();
        if (!$user || $user['role'] !== 'master' || !$user['branch_id']) {
            http_response_code(403);
            echo 'Доступ запрещён. Только для мастеров.';
            exit;
        }
        // Находим запись мастера
        $masterModel = new \App\Models\Master();
        $masters = $masterModel->all(['user_id' => $user['id'], 'is_active' => 1]);
        if (empty($masters)) {
            http_response_code(403);
            echo 'Мастер не найден.';
            exit;
        }
        return $masters[0]['id'];
    }
}