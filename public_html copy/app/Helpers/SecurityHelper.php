<?php
namespace App\Helpers;

/**
 * SecurityHelper – вспомогательные методы для защиты
 */
class SecurityHelper
{
    /**
     * Генерация CSRF-токена и сохранение в сессию
     */
    public static function generateCsrf()
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Проверка CSRF-токена
     */
    public static function verifyCsrf($token)
    {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }

    /**
     * Экранирование вывода (защита от XSS)
     */
    public static function escape($text)
    {
        return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    }

    /**
     * Валидация email
     */
    public static function isValidEmail($email)
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Валидация телефонного номера (российский формат)
     */
    public static function isValidPhone($phone)
    {
        return preg_match('/^\+?7\d{10}$/', preg_replace('/[^0-9]/', '', $phone)) === 1;
    }

    /**
     * Очистка входящих данных (базовая)
     */
    public static function sanitize($data)
    {
        if (is_array($data)) {
            return array_map([self::class, 'sanitize'], $data);
        }
        return trim(strip_tags($data));
    }
}