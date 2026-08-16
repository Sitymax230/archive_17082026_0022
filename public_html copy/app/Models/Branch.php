<?php
namespace App\Models;

class Branch extends Model
{
    protected $table = 'branches';

    public function getNearby($lat, $lng, $radius = 10) // радиус в км
    {
        $sql = "SELECT *, 
                (6371 * acos(cos(radians(?)) * cos(radians(lat)) * cos(radians(lng) - radians(?)) + sin(radians(?)) * sin(radians(lat)))) AS distance
                FROM {$this->table}
                WHERE is_active = 1
                HAVING distance < ?
                ORDER BY distance";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$lat, $lng, $lat, $radius]);
        return $stmt->fetchAll();
    }

    public function getServices($branchId)
    {
        $stmt = $this->db->prepare("SELECT * FROM services WHERE branch_id = ? AND is_active = 1");
        $stmt->execute([$branchId]);
        return $stmt->fetchAll();
    }

    public function getMasters($branchId)
    {
        $stmt = $this->db->prepare("SELECT m.*, u.name as full_name FROM masters m 
                                    JOIN users u ON m.user_id = u.id 
                                    WHERE m.branch_id = ? AND m.is_active = 1");
        $stmt->execute([$branchId]);
        return $stmt->fetchAll();
    }
}