<?php
namespace App\Middleware;

class AuthMiddleware
{
    /**
     * Проверяет, авторизован ли пользователь.
     * Если нет – редирект на /login.
     */
    public static function check()
    {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
            header('Location: /login');
            exit;
        }
    }

    /**
     * Проверяет, авторизован ли пользователь, и возвращает его данные.
     */
    public static function getUser()
    {
        if (isset($_SESSION['user_id'])) {
            $userModel = new \App\Models\User();
            return $userModel->find($_SESSION['user_id']);
        }
        return null;
    }
}