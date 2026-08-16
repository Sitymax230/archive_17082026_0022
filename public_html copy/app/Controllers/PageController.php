<?php
namespace App\Controllers;

use App\Models\Branch;
use App\Models\Service;
use App\Models\Master;

class PageController extends Controller
{
    public function index()
    {
        $branchModel = new Branch();
        $serviceModel = new Service();
        $masterModel = new Master();

        // Определяем выбранный филиал (из сессии или куки)
        $branchId = $_SESSION['selected_branch'] ?? $_COOKIE['selected_branch'] ?? null;
        $branches = $branchModel->all(['is_active' => 1]);

        if (!$branchId && !empty($branches)) {
            // По умолчанию первый активный
            $branchId = $branches[0]['id'];
        }

        // Получаем услуги для выбранного филиала
        $services = [];
        if ($branchId) {
            $services = $branchModel->getServices($branchId);
        }

        // Лучшие мастера (по рейтингу)
        $topMasters = $masterModel->all([], 'rating DESC LIMIT 6');

        // Виджет "Сейчас свободно" (упрощённо)
        $freeSlots = $this->getFreeSlots($branchId);

        $this->render('public/index', [
            'branches' => $branches,
            'selected_branch' => $branchId,
            'services' => $services,
            'topMasters' => $topMasters,
            'freeSlots' => $freeSlots,
            'title' => 'RemZona10 - автосервис с фотоотчётом'
        ]);
    }

    private function getFreeSlots($branchId)
    {
        // Здесь должна быть логика подсчёта свободных подъёмников
        // Для примера возвращаем фиктивные данные
        return [
            'count' => 3,
            'next_available' => 'через 2 часа'
        ];
    }
}