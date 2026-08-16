<?php
namespace App\Models;

class Service extends Model
{
    protected $table = 'services';

    public function getWithBranch($id)
    {
        $stmt = $this->db->prepare("SELECT s.*, b.name as branch_name, b.address 
                                    FROM services s 
                                    JOIN branches b ON s.branch_id = b.id 
                                    WHERE s.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getAvailableSlots($serviceId, $branchId, $date)
    {
        // Возвращает свободные слоты для услуги в определённую дату (упрощённо)
        // Здесь должна быть сложная логика с учётом длительности и занятости мастеров
        // Для примера возвращаем несколько фиксированных временных интервалов
        $slots = ['09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00'];
        // В реальности нужно вычесть уже занятые слоты из расписания мастеров
        return $slots;
    }
}