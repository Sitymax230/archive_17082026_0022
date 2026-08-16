<?php
namespace App\Controllers;

abstract class Controller
{
    protected $data = [];
    protected $viewPath = '';

    public function __construct()
    {
        // Проверяем авторизацию для защищённых методов (вызывается в каждом контроллере)
        $this->init();
    }

    protected function init() {}

    // Рендеринг шаблона с layout
    protected function render($view, $data = [])
    {
        $this->data = array_merge($this->data, $data);
        // Переменные для шаблона
        extract($this->data);

        // Подключаем header
        include __DIR__ . '/../Views/layouts/header.php';
        // Основной контент
        include __DIR__ . '/../Views/' . $view . '.php';
        // Футер
        include __DIR__ . '/../Views/layouts/footer.php';
    }

    // Рендеринг без layout (для AJAX или админки)
    protected function renderPartial($view, $data = [])
    {
        extract(array_merge($this->data, $data));
        include __DIR__ . '/../Views/' . $view . '.php';
    }

    // Редирект
    protected function redirect($url)
    {
        header('Location: ' . $url);
        exit;
    }

    // JSON ответ
    protected function json($data)
    {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    // Проверка авторизации
    protected function requireAuth()
    {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
            $this->redirect('/login');
        }
    }

    // Получение текущего пользователя
    protected function getCurrentUser()
    {
        if (isset($_SESSION['user_id'])) {
            $userModel = new \App\Models\User();
            return $userModel->find($_SESSION['user_id']);
        }
        return null;
    }

    // CSRF защита
    protected function generateCsrf()
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    protected function verifyCsrf($token)
    {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
}