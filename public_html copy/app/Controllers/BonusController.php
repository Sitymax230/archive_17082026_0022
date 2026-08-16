<?php
namespace App\Controllers;

use App\Models\Bonus;
use App\Models\Referral;

class BonusController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireAuth();
    }

    // Страница бонусов (уже в AccountController, но выделим отдельно)
    public function index()
    {
        $userId = $_SESSION['user_id'];
        $bonusModel = new Bonus();
        $balance = $bonusModel->getBalance($userId);
        $history = $bonusModel->getHistory($userId);

        $refModel = new Referral();
        $referrals = $refModel->getByReferrer($userId);
        $refLink = $GLOBALS['config']['site']['url'] . '?ref=' . $userId;

        $this->render('account/bonuses', [
            'balance' => $balance,
            'history' => $history,
            'referrals' => $referrals,
            'ref_link' => $refLink,
            'title' => 'Бонусы и рефералы'
        ]);
    }

    // Обработка реферальной ссылки (при переходе)
    public function referral()
    {
        $ref = $_GET['ref'] ?? 0;
        if ($ref && !isset($_SESSION['user_id'])) {
            // Сохраняем реферала в сессию для последующей регистрации
            $_SESSION['referrer_id'] = $ref;
        }
        $this->redirect('/');
    }

    // При регистрации нового пользователя (в AuthController) нужно проверить реферала
    // Дополним метод register в AuthController:
    // после создания пользователя:
    // if (isset($_SESSION['referrer_id'])) {
    //     $refModel = new Referral();
    //     $refModel->create($_SESSION['referrer_id'], $userId);
    //     unset($_SESSION['referrer_id']);
    //     // Начисляем бонус рефереру (например, 200 баллов)
    //     $bonusModel = new Bonus();
    //     $bonusModel->addBonus($_SESSION['referrer_id'], 200, 'Бонус за приглашённого друга');
    // }
}