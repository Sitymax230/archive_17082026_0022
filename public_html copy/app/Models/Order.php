<?php
namespace App\Models;

class Order extends Model
{
    protected $table = 'orders';

    public function getByRequest($requestId)
    {
        $stmt = $this->db->prepare("SELECT * FROM orders WHERE request_id = ?");
        $stmt->execute([$requestId]);
        return $stmt->fetch();
    }
}