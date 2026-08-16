<?php
namespace App\Models;

class PhotoReport extends Model
{
    protected $table = 'photo_reports';

    public function getByOrder($orderId)
    {
        $stmt = $this->db->prepare("SELECT * FROM photo_reports WHERE order_id = ? ORDER BY stage, created_at");
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }
}