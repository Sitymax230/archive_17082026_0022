<?php
namespace App\Controllers;

use App\Models\Service;
use App\Models\Branch;
use App\Models\Master;

class ServiceController extends Controller
{
    public function catalog()
    {
        $branchId = $_GET['branch'] ?? $_SESSION['selected_branch'] ?? null;
        $serviceModel = new Service();
        $branchModel = new Branch();

        $services = [];
        if ($branchId) {
            $services = $serviceModel->all(['branch_id' => $branchId, 'is_active' => 1]);
        } else {
            $services = $serviceModel->all(['is_active' => 1]);
        }

        $branches = $branchModel->all(['is_active' => 1]);

        $this->render('public/services', [
            'services' => $services,
            'branches' => $branches,
            'selected_branch' => $branchId,
            'title' => 'Услуги автосервиса'
        ]);
    }

    public function show($id)
    {
        $serviceModel = new Service();
        $service = $serviceModel->getWithBranch($id);
        if (!$service) {
            http_response_code(404);
            echo 'Услуга не найдена';
            exit;
        }

        // Получаем мастеров этого филиала, которые могут выполнять услугу
        $masterModel = new Master();
        $masters = $masterModel->all(['branch_id' => $service['branch_id'], 'is_active' => 1]);

        // Получаем доступные слоты (для примера сегодня)
        $date = $_GET['date'] ?? date('Y-m-d');
        $slots = $serviceModel->getAvailableSlots($id, $service['branch_id'], $date);

        $this->render('public/service', [
            'service' => $service,
            'masters' => $masters,
            'slots' => $slots,
            'selected_date' => $date,
            'title' => $service['name']
        ]);
    }
}