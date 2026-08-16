<?php
namespace App\Middleware;

class BranchMiddleware
{
    /**
     * Проверяет, что пользователь имеет доступ к управлению филиалом
     * (роль manager или admin, и привязан к филиалу).
     */
    public static function check()
    {
        AuthMiddleware::check();
        $user = AuthMiddleware::getUser();
        if (!$user || !in_array($user['role'], ['manager', 'admin']) || !$user['branch_id']) {
            http_response_code(403);
            echo 'Доступ запрещён. Только для менеджеров филиала.';
            exit;
        }
        return $user['branch_id'];
    }
}