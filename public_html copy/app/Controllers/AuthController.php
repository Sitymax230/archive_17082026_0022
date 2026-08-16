<?php
namespace App\Controllers;

use App\Models\User;

class AuthController extends Controller
{
    public function loginForm()
    {
        $this->render('public/login', [
            'csrf' => $this->generateCsrf(),
            'title' => 'Вход в личный кабинет'
        ]);
    }

    public function login()
    {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $csrf = $_POST['csrf'] ?? '';

        if (!$this->verifyCsrf($csrf)) {
            die('CSRF token invalid');
        }

        $userModel = new User();
        $user = $userModel->verifyPassword($email, $password);

        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['branch_id'] = $user['branch_id']; // для сотрудников

            // Редирект после входа
            $redirect = $_SESSION['redirect_after_login'] ?? '/account';
            unset($_SESSION['redirect_after_login']);
            $this->redirect($redirect);
        } else {
            $_SESSION['login_error'] = 'Неверный email или пароль';
            $this->redirect('/login');
        }
    }

    public function logout()
    {
        session_destroy();
        $this->redirect('/');
    }

    public function registerForm()
    {
        $this->render('public/register', [
            'csrf' => $this->generateCsrf(),
            'title' => 'Регистрация'
        ]);
    }

    public function register()
    {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $name = $_POST['name'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $csrf = $_POST['csrf'] ?? '';

        if (!$this->verifyCsrf($csrf)) {
            die('CSRF token invalid');
        }

        $userModel = new User();
        // Проверка существования
        if ($userModel->findByEmail($email)) {
            $_SESSION['register_error'] = 'Пользователь с таким email уже существует';
            $this->redirect('/register');
        }

        $userId = $userModel->create([
            'email' => $email,
            'password' => $password,
            'name' => $name,
            'phone' => $phone,
            'role' => 'client'
        ]);

        if ($userId) {
            // Автоматический вход
            $_SESSION['user_id'] = $userId;
            $_SESSION['user_name'] = $name;
            $_SESSION['user_role'] = 'client';
            $this->redirect('/account');
        } else {
            $_SESSION['register_error'] = 'Ошибка регистрации';
            $this->redirect('/register');
        }
    }
}