<?php
namespace App\Models;

class Master extends Model
{
    protected $table = 'masters';

    public function getWithUser($id)
    {
        $stmt = $this->db->prepare("SELECT m.*, u.name, u.phone, u.email 
                                    FROM masters m 
                                    JOIN users u ON m.user_id = u.id 
                                    WHERE m.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getSchedule($masterId, $date)
    {
        // Получить занятые слоты для мастера в указанную дату
        $stmt = $this->db->prepare("SELECT desired_time FROM requests 
                                    WHERE master_id = ? AND DATE(desired_time) = ? 
                                    AND status NOT IN ('canceled')");
        $stmt->execute([$masterId, $date]);
        return $stmt->fetchAll(\PDO::FETCH_COLUMN);
    }

    public function updateRating($masterId)
    {
        $stmt = $this->db->prepare("UPDATE masters SET rating = (
                                        SELECT AVG(rating) FROM reviews WHERE master_id = ? AND status = 'approved'
                                    ) WHERE id = ?");
        $stmt->execute([$masterId, $masterId]);
    }
}